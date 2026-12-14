<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudRequest;
use App\Http\Requests\UpdateSolicitudRequest;
use App\Models\Pedido;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SolicitudController extends Controller
{
    // Consulta las solicitudes del usuario o todas si es administrador
    private function solicitudesDelUsuario()
    {
        if (auth()->user()->is_admin) {
            return Solicitud::query();
        }

        return Solicitud::where('user_id', auth()->id());
    }

    // Busca una solicitud verificando que pertenezca al usuario
    private function buscarSolicitud($id)
    {
        return $this->solicitudesDelUsuario()->findOrFail($id);
    }

    // Muestra las solicitudes de cancelación
    public function cancelacionView()
    {
        $solicitudes = collect();

        if (Schema::hasTable('solicitudes')) {
            $solicitudes = $this->solicitudesDelUsuario()
                ->with('pedido.producto')
                ->where('tipo', 'cancelacion')
                ->latest()
                ->get();
        }

        return view('vochito.cancelacion', compact('solicitudes'));
    }

    // Muestra las solicitudes de modificación
    public function modificacionView()
    {
        $solicitudes = collect();

        if (Schema::hasTable('solicitudes')) {
            $solicitudes = $this->solicitudesDelUsuario()
                ->with('pedido.producto')
                ->where('tipo', 'modificacion')
                ->latest()
                ->get();
        }

        return view('vochito.modificacion', compact('solicitudes'));
    }

    // Consulta y lista las solicitudes
    public function index(Request $request)
    {
        $dbReady = Schema::hasTable('solicitudes');
        $solicitudes = collect();

        if ($dbReady) {
            $query = $this->solicitudesDelUsuario()
                ->with('pedido.producto');

            if ($request->filled('tipo')) {
                $query->where('tipo', $request->query('tipo'));
            }

            if ($request->filled('estado')) {
                $query->where('estado', $request->query('estado'));
            }

            if ($request->filled('po')) {
                $query->where(
                    'po',
                    'LIKE',
                    '%' . strtoupper(trim($request->query('po'))) . '%'
                );
            }

            $solicitudes = $query->latest()->get();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'db_ready' => $dbReady,
                'solicitudes' => $solicitudes,
            ]);
        }

        if ($request->query('tipo') === 'modificacion') {
            return view('vochito.modificacion', compact('solicitudes'));
        }

        return view('vochito.cancelacion', compact('solicitudes'));
    }

    // Muestra el formulario para crear una solicitud
    public function create(Request $request)
    {
        if ($request->query('tipo') === 'modificacion') {
            return $this->modificacionView();
        }

        return $this->cancelacionView();
    }

    // Registra una nueva solicitud
    public function store(StoreSolicitudRequest $request)
    {
        $validated = $request->validated();
        $po = strtoupper(trim($validated['po']));

        $pedido = Schema::hasTable('pedidos')
            ? Pedido::buscarPorPo($po, (int) auth()->id())
            : null;

        // La solicitud debe corresponder a un pedido del usuario
        if (!$pedido) {
            $mensaje = "La orden {$po} no existe o no pertenece a tu cuenta.";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $mensaje,
                ], 422);
            }

            return back()->with('error', $mensaje)->withInput();
        }

        // No se permiten solicitudes para pedidos en tránsito
        if ($pedido->estatus === 'En tránsito') {
            $errorMsg = "El pedido {$po} ya se encuentra en tránsito y no es posible procesar la solicitud.";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                ], 422);
            }

            return back()->with('error', $errorMsg)->withInput();
        }

        if (Schema::hasTable('solicitudes')) {
            $solicitud = Solicitud::create([
                'user_id' => auth()->id(),
                'pedido_id' => $pedido->id,
                'tipo' => $validated['tipo'],
                'po' => $po,
                'email' => $validated['email'],
                'motivo' => $validated['motivo'] ?? null,
                'comentarios' => $validated['comentarios'],
                'estado' => 'Pendiente',
            ]);

            $solicitud->load('pedido.producto');

            $mensaje = "Solicitud de {$validated['tipo']} para la orden {$po} registrada exitosamente.";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $mensaje,
                    'solicitud' => $solicitud,
                ], 201);
            }

            return back()->with('ok', $mensaje);
        }

        return response()->json([
            'success' => false,
            'message' => 'La tabla de solicitudes no está disponible.',
        ], 500);
    }

    // Muestra el detalle de una solicitud
    public function show(string $id)
    {
        $solicitud = $this->buscarSolicitud($id);
        $solicitud->load('pedido.producto');

        return response()->json([
            'success' => true,
            'solicitud' => $solicitud,
        ]);
    }

    // Muestra la vista correspondiente
    public function edit(string $id)
    {
        $solicitud = $this->buscarSolicitud($id);

        return $solicitud->tipo === 'modificacion'
            ? $this->modificacionView()
            : $this->cancelacionView();
    }

    // Actualiza el estado de una solicitud
    public function updateEstado(UpdateSolicitudRequest $request, string $id)
    {
        return $this->update($request, $id);
    }

    // Solo los administradores pueden aprobar o rechazar solicitudes
    public function update(UpdateSolicitudRequest $request, string $id)
    {
        abort_unless(
            auth()->user()->is_admin,
            403,
            'Solo los administradores pueden actualizar las solicitudes.'
        );

        if (Schema::hasTable('solicitudes')) {
            $validated = $request->validated();

            $solicitud = Solicitud::findOrFail($id);

            $solicitud->estado = $validated['estado'];
            $solicitud->fecha_resolucion = now();

            if (array_key_exists('respuesta_admin', $validated)) {
                $solicitud->respuesta_admin = $validated['respuesta_admin'];
            }

            if (array_key_exists('motivo', $validated)) {
                $solicitud->motivo = $validated['motivo'];
            }

            if (array_key_exists('comentarios', $validated)) {
                $solicitud->comentarios = $validated['comentarios'];
            }

            $solicitud->save();

            // Si se aprueba una cancelación, se cancela el pedido correspondiente
            if (
                $solicitud->tipo === 'cancelacion' &&
                $solicitud->estado === 'Aprobada' &&
                Schema::hasTable('pedidos')
            ) {
                $pedido = $solicitud->pedido;

                if (!$pedido && $solicitud->user_id) {
                    $pedido = Pedido::buscarPorPo(
                        $solicitud->po,
                        (int) $solicitud->user_id
                    );
                }

                if ($pedido) {
                    $pedido->estatus = 'Cancelado';
                    $pedido->save();
                }
            }

            $mensaje = "La solicitud #{$solicitud->id} ha sido actualizada a: {$solicitud->estado}.";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $mensaje,
                    'solicitud' => $solicitud,
                ]);
            }

            return back()->with('ok', $mensaje);
        }

        return response()->json([
            'success' => false,
            'message' => 'La tabla de solicitudes no está disponible.',
        ], 500);
    }

    // Elimina una solicitud propia o cualquier solicitud si es administrador
    public function destroy(Request $request, string $id)
    {
        if (Schema::hasTable('solicitudes')) {
            $solicitud = $this->buscarSolicitud($id);

            $po = $solicitud->po;
            $solicitud->delete();

            $mensaje = "La solicitud para la orden {$po} fue eliminada con éxito.";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $mensaje,
                ]);
            }

            return back()->with('ok', $mensaje);
        }

        return response()->json([
            'success' => false,
            'message' => 'La tabla de solicitudes no está disponible.',
        ], 500);
    }
}
