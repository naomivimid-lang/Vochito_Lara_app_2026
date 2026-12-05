@extends('layouts.app')

@section('title', 'Historial de pedidos')

@section('header')
    <h1 class="display-4 fw-bold">Historial de Pedidos</h1>
    <p class="lead">Consulta tus pedidos anteriores con su fecha de entrega y estatus final.</p>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>PO</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Fecha de entrega</th>
                    <th>Estatus final</th>
                </tr>
            </thead>
            <tbody>
                <!-- shortcut: datos de ejemplo fijos; leerlos de la API cuando exista el backend -->
                <tr>
                    <td class="fw-bold">PO-2025-0118</td>
                    <td>Huacales de madera</td>
                    <td>100</td>
                    <td>28 ago 2026</td>
                    <td><span class="badge text-bg-success">Entregado</span></td>
                </tr>
                <tr>
                    <td class="fw-bold">PO-2025-0112</td>
                    <td>Bolsas de papel kraft</td>
                    <td>1500</td>
                    <td>20 ago 2026</td>
                    <td><span class="badge text-bg-success">Entregado</span></td>
                </tr>
                <tr>
                    <td class="fw-bold">PO-2025-0109</td>
                    <td>Cajas de embalaje</td>
                    <td>40</td>
                    <td>15 ago 2026</td>
                    <td><span class="badge text-bg-danger">Cancelado</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<section class="mt-5" aria-labelledby="titulo-cambios">
    <h2 id="titulo-cambios" class="h4 text-bochito fw-bold mb-3">
        <i class="fa-solid fa-box"></i> Cambios en productos
    </h2>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Acción</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cambios as $cambio)
                        <tr>
                            {{-- La app guarda en UTC; se muestra en la hora de México --}}
                            <td class="text-nowrap">{{ $cambio->created_at->timezone('America/Mexico_City')->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold">{{ $cambio->producto }}</td>
                            <td>
                                <span class="badge text-bg-{{ ['creado' => 'success', 'editado' => 'warning', 'eliminado' => 'danger'][$cambio->accion] }}">
                                    {{ ucfirst($cambio->accion) }}
                                </span>
                            </td>
                            {{-- Una descripción de 1000 caracteres estiraría la fila; el texto completo queda en el title --}}
                            <td class="text-muted small" title="{{ $cambio->detalle }}">{{ Str::limit($cambio->detalle ?? '—', 200) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Aún no hay cambios registrados en productos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
