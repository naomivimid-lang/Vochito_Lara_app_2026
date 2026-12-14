<?php

namespace App\Http\Controllers;

use App\Models\Evidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvidenciaController extends Controller
{
    public function index()
    {
        if (auth()->user()->is_admin) {
            $evidencias = Evidencia::latest()->get();
        } else {
            $evidencias = Evidencia::where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('vochito.evidencias', compact('evidencias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'orden_compra' => ['required', 'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'],
            'recibe' => 'required|string|min:3|max:150',
            'fecha_entrega' => 'required|date',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'comentarios' => 'nullable|string|max:1000',
        ]);

        $rutaFoto = $request->file('foto')->store('evidencias', 'public');

        Evidencia::create([
            'user_id' => auth()->id(),
            'orden_compra' => strtoupper($datos['orden_compra']),
            'recibe' => $datos['recibe'],
            'fecha_entrega' => $datos['fecha_entrega'],
            'foto' => $rutaFoto,
            'comentarios' => $datos['comentarios'] ?? null,
        ]);

        return redirect()->route('vochito.evidencias')
            ->with('success', 'Evidencia registrada correctamente.');
    }

    public function update(Request $request, $id)
    {
        $evidencia = $this->buscarEvidencia($id);

        $datos = $request->validate([
            'orden_compra' => ['required', 'regex:/^[Pp][Oo]-[0-9]{4}-[0-9]{4}$/'],
            'recibe' => 'required|string|min:3|max:150',
            'fecha_entrega' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'comentarios' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('foto')) {
            $rutaAnterior = $evidencia->foto;
            $rutaNueva = $request->file('foto')->store('evidencias', 'public');

            if ($rutaNueva) {
                $evidencia->foto = $rutaNueva;

                if ($rutaAnterior) {
                    Storage::disk('public')->delete($rutaAnterior);
                }
            }
        }

        $evidencia->orden_compra = strtoupper($datos['orden_compra']);
        $evidencia->recibe = $datos['recibe'];
        $evidencia->fecha_entrega = $datos['fecha_entrega'];
        $evidencia->comentarios = $datos['comentarios'] ?? null;
        $evidencia->save();

        return redirect()->route('vochito.evidencias')
            ->with('success', 'Evidencia actualizada correctamente.');
    }

    public function destroy($id)
    {
        $evidencia = $this->buscarEvidencia($id);

        if ($evidencia->foto) {
            Storage::disk('public')->delete($evidencia->foto);
        }

        $evidencia->delete();

        return redirect()->route('vochito.evidencias')
            ->with('success', 'Evidencia eliminada correctamente.');
    }

    private function buscarEvidencia($id)
    {
        if (auth()->user()->is_admin) {
            return Evidencia::findOrFail($id);
        }

        return Evidencia::where('user_id', auth()->id())
            ->findOrFail($id);
    }
}
