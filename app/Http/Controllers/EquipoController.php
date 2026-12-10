<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\TipoMantenimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;


class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $equipos = Equipo::with(['cliente', 'mantenimientos', 'imagenes'])
            ->when($request->nombre, fn($q, $v) => $q->where('nombre_equipo', 'ILIKE', "%$v%"))
            ->when($request->marca, fn($q, $v) => $q->where('marca', 'ILIKE', "%$v%"))
            ->when($request->fecha_recibido, fn($q, $v) => $q->whereDate('fecha_recibido', $v))
            ->orderByDesc('fecha_recibido')
            ->paginate(10)
            ->withQueryString();

        $tipos = TipoMantenimiento::orderBy('nombre')->get();

        return view('equipos.index', compact('equipos', 'tipos'));
    }

    public function exportarPdf(Request $request)
    {
        $request->validate([
            'desde'  => 'nullable|date',
            'marca'  => 'nullable|string|max:100',
            'tipo_mantenimiento_id' => 'nullable|exists:tipos_mantenimiento,id',
        ]);
    
        $equipos = Equipo::with('mantenimientos')
            ->when($request->desde, fn($q, $v) => $q->whereDate('fecha_recibido', '>=', $v))
            ->when($request->marca, fn($q, $v) => $q->where('marca', 'ILIKE', "%$v%"))
            ->when($request->tipo_mantenimiento_id, fn($q, $v) =>
                $q->whereHas('mantenimientos', fn($m) => $m->where('tipos_mantenimiento.id', $v)))
            ->orderBy('fecha_recibido')
            ->get();
    
        $tipoFiltro = $request->tipo_mantenimiento_id
            ? TipoMantenimiento::find($request->tipo_mantenimiento_id)
            : null;
    
        $pdf = Pdf::loadView('equipos.pdf', [
            'equipos'    => $equipos,
            'desde'      => $request->desde,
            'marca'      => $request->marca,
            'tipoFiltro' => $tipoFiltro,
        ]);
    
        return $pdf->download('reporte-equipos-' . now()->format('Y-m-d') . '.pdf');
    }

    public function create()
    {
        $tipos = TipoMantenimiento::orderBy('nombre')->get();
        return view('equipos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        // Se descartan los mantenimientos que no se marcaron
        $request->merge([
            'mantenimientos' => collect($request->input('mantenimientos', []))
                ->filter(fn($m) => isset($m['tipo_id']))
                ->values()
                ->all(),
        ]);

        $data = $request->validate([
            'cliente_nombre'    => 'required|string|max:255',
            'cliente_telefono'  => 'required|string|max:20',
            'cliente_direccion' => 'nullable|string|max:255',
            'nombre_equipo'     => 'required|string|max:255',
            'tipo_equipo'       => 'required|string|max:100',
            'marca'             => 'required|string|max:100',
            'accesorios_entregados' => 'nullable|string',
            'fecha_recibido'    => 'required|date',
            'fecha_entregado'   => 'nullable|date|after_or_equal:fecha_recibido',
            'mantenimientos'    => 'required|array|min:1',
            'mantenimientos.*.tipo_id'     => 'required|exists:tipos_mantenimiento,id',
            'mantenimientos.*.descripcion' => 'required|string',
            'imagenes'   => 'nullable|array|max:3',
            'imagenes.*' => 'image|max:2048',
        ]);

        DB::transaction(function () use ($data, $request) {
            $cliente = Cliente::create([
                'nombre'    => $data['cliente_nombre'],
                'telefono'  => $data['cliente_telefono'],
                'direccion' => $data['cliente_direccion'] ?? null,
            ]);

            $equipo = $cliente->equipos()->create($data);

            foreach ($data['mantenimientos'] as $m) {
                $equipo->mantenimientos()->attach($m['tipo_id'], ['descripcion' => $m['descripcion']]);
            }

            foreach ($request->file('imagenes', []) as $img) {
                $equipo->imagenes()->create(['ruta' => $img->store('equipos', 'public')]);
            }
        });

        return redirect()->route('equipos.index')->with('ok', 'Equipo registrado correctamente');
    }

    public function edit(Equipo $equipo)
    {
        $equipo->load(['cliente', 'mantenimientos', 'imagenes']);
        $tipos = TipoMantenimiento::orderBy('nombre')->get();

        // Mantenimientos actuales indexados por tipo, para marcar los checkbox
        $actuales = $equipo->mantenimientos->keyBy('id');

        return view('equipos.edit', compact('equipo', 'tipos', 'actuales'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $request->merge([
            'mantenimientos' => collect($request->input('mantenimientos', []))
                ->filter(fn($m) => isset($m['tipo_id']))
                ->values()
                ->all(),
        ]);

        $data = $request->validate([
            'cliente_nombre'    => 'required|string|max:255',
            'cliente_telefono'  => 'required|string|max:20',
            'cliente_direccion' => 'nullable|string|max:255',
            'nombre_equipo'     => 'required|string|max:255',
            'tipo_equipo'       => 'required|string|max:100',
            'marca'             => 'required|string|max:100',
            'accesorios_entregados' => 'nullable|string',
            'fecha_recibido'    => 'required|date',
            'fecha_entregado'   => 'nullable|date|after_or_equal:fecha_recibido',
            'mantenimientos'    => 'required|array|min:1',
            'mantenimientos.*.tipo_id'     => 'required|exists:tipos_mantenimiento,id',
            'mantenimientos.*.descripcion' => 'required|string',
            'imagenes'   => 'nullable|array',
            'imagenes.*' => 'image|max:2048',
            'quitar_imagenes'   => 'nullable|array',
            'quitar_imagenes.*' => 'integer',
        ]);

        // Máximo 3 imágenes entre las que se conservan y las nuevas
        $quitar = $data['quitar_imagenes'] ?? [];
        $restantes = $equipo->imagenes()->whereNotIn('id', $quitar)->count();
        $nuevas = count($request->file('imagenes', []));

        if ($restantes + $nuevas > 3) {
            return back()->withErrors(['imagenes' => 'Máximo 3 imágenes por equipo.'])->withInput();
        }

        DB::transaction(function () use ($data, $request, $equipo, $quitar) {
            $equipo->cliente->update([
                'nombre'    => $data['cliente_nombre'],
                'telefono'  => $data['cliente_telefono'],
                'direccion' => $data['cliente_direccion'] ?? null,
            ]);

            $equipo->update($data);

            // sync reemplaza los mantenimientos por los marcados
            $sync = [];
            foreach ($data['mantenimientos'] as $m) {
                $sync[$m['tipo_id']] = ['descripcion' => $m['descripcion']];
            }
            $equipo->mantenimientos()->sync($sync);

            // Quitar imágenes marcadas (también se borra el archivo)
            foreach ($equipo->imagenes()->whereIn('id', $quitar)->get() as $img) {
                Storage::disk('public')->delete($img->ruta);
                $img->delete();
            }

            foreach ($request->file('imagenes', []) as $img) {
                $equipo->imagenes()->create(['ruta' => $img->store('equipos', 'public')]);
            }
        });

        return redirect()->route('equipos.index')->with('ok', 'Equipo actualizado correctamente');
    }

    public function solicitarEliminacion(Equipo $equipo)
    {
        $equipo->update(['eliminacion_solicitada' => true]);

        return back()->with('ok', 'Se solicitó la eliminación del equipo #' . $equipo->id);
    }

    public function cancelarSolicitud(Equipo $equipo)
    {
        abort_unless(auth()->user()->is_admin, 403, 'Solo el administrador puede cancelar la solicitud.');

        $equipo->update(['eliminacion_solicitada' => false]);

        return back()->with('ok', 'Solicitud de eliminación cancelada');
    }

    public function destroy(Equipo $equipo)
    {
        abort_unless(auth()->user()->is_admin, 403, 'Solo el administrador puede eliminar equipos.');
        abort_unless($equipo->eliminacion_solicitada, 403, 'Primero debe solicitarse la eliminación.');

        $equipo->delete(); // soft delete: solo llena deleted_at

        return redirect()->route('equipos.index')->with('ok', 'Equipo eliminado correctamente');
    }
}