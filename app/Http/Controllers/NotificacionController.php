<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    // Mostrar las notificaciones del usuario
    public function index()
    {
        $usuario = auth()->user();

        if ($usuario->is_admin) {
            $notificaciones = Notificacion::latest()->get();
        } else {
            $notificaciones = Notificacion::where('user_id', $usuario->id)
                ->latest()
                ->get();
        }

        return view('vochito.notificaciones', compact('notificaciones'));
    }

    // Registrar una notificación
    public function store(Request $request)
    {
        $datos = $request->validate([
            'orden_compra' => ['required', 'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'],
            'titulo' => 'required|string|max:255',
            'mensaje' => 'required|string|min:5',
            'tipo' => 'required|in:Entrega,Cambio de estatus,Incidencia',
        ]);

        $datos['user_id'] = auth()->id();

        Notificacion::create($datos);

        return redirect()->route('vochito.notificaciones')
            ->with('success', 'Notificación registrada correctamente.');
    }

    // Actualizar una notificación
    public function update(Request $request, $id)
    {
        $notificacion = $this->buscarNotificacion($id);

        $datos = $request->validate([
            'orden_compra' => ['required', 'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'],
            'titulo' => 'required|string|max:255',
            'mensaje' => 'required|string|min:5',
            'tipo' => 'required|in:Entrega,Cambio de estatus,Incidencia',
            'leida' => 'required|boolean',
        ]);

        $notificacion->update($datos);

        return redirect()->route('vochito.notificaciones')
            ->with('success', 'Notificación actualizada correctamente.');
    }

    // Eliminar una notificación
    public function destroy($id)
    {
        $notificacion = $this->buscarNotificacion($id);
        $notificacion->delete();

        return redirect()->route('vochito.notificaciones')
            ->with('success', 'Notificación eliminada correctamente.');
    }

    // Buscar una notificación según el usuario
    private function buscarNotificacion($id)
    {
        $usuario = auth()->user();

        if ($usuario->is_admin) {
            return Notificacion::findOrFail($id);
        }

        return Notificacion::where('user_id', $usuario->id)
            ->findOrFail($id);
    }
}
