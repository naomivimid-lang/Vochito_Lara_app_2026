<?php

namespace App\Http\Controllers;

use App\Models\Incidencia;
use Illuminate\Http\Request;

class IncidenciaController extends Controller
{
    // Mostrar las incidencias del usuario o todas si es administrador
    public function index()
    {
        $usuario = auth()->user();

        if ($usuario->is_admin) {
            $incidencias = Incidencia::latest()->get();
        } else {
            $incidencias = Incidencia::where('user_id', $usuario->id)
                ->latest()
                ->get();
        }

        return view('vochito.incidencias', compact('incidencias'));
    }

    // Registrar una incidencia
    public function store(Request $request)
    {
        $datos = $request->validate([
            'orden_compra' => [
                'required',
                'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'
            ],
            'tipo_incidencia' => [
                'required',
                'in:Retraso,Falla de maquinaria,Falta de materia prima'
            ],
            'causa' => 'required|string|min:5',
            'nueva_fecha_estimada' => 'required|date|after:now',
        ]);

        $datos['user_id'] = auth()->id();

        Incidencia::create($datos);

        return redirect()
            ->route('vochito.incidencias')
            ->with('success', 'Incidencia registrada correctamente.');
    }

    // Actualizar una incidencia
    public function update(Request $request, $id)
    {
        $incidencia = $this->buscarIncidencia($id);

        $datos = $request->validate([
            'orden_compra' => [
                'required',
                'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'
            ],
            'tipo_incidencia' => [
                'required',
                'in:Retraso,Falla de maquinaria,Falta de materia prima'
            ],
            'causa' => 'required|string|min:5',
            'nueva_fecha_estimada' => 'required|date|after:now',
        ]);

        $incidencia->update($datos);

        return redirect()
            ->route('vochito.incidencias')
            ->with('success', 'Incidencia actualizada correctamente.');
    }

    // Eliminar una incidencia
    public function destroy($id)
    {
        $incidencia = $this->buscarIncidencia($id);

        $incidencia->delete();

        return redirect()
            ->route('vochito.incidencias')
            ->with('success', 'Incidencia eliminada correctamente.');
    }

    // Buscar una incidencia respetando los permisos
    private function buscarIncidencia($id)
    {
        $usuario = auth()->user();

        if ($usuario->is_admin) {
            return Incidencia::findOrFail($id);
        }

        return Incidencia::where('user_id', $usuario->id)
            ->findOrFail($id);
    }
}
