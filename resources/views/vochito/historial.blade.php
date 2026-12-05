@extends('layouts.app')

@section('title', 'Historial de pedidos')

@section('header')
    <h1 class="display-4 fw-bold">Historial de Pedidos</h1>
    <p class="lead">Consulta tus pedidos anteriores con su fecha de entrega y estatus final.</p>
@endsection

@section('content')
<form method="GET" action="{{ route('vochito.historial') }}" class="d-flex flex-wrap gap-2 align-items-end mb-4">
    <div>
        <label for="estatus" class="form-label fw-bold">Filtrar por estatus</label>
        <select id="estatus" name="estatus" class="form-select">
            <option value="">Todos</option>
            @foreach (\App\Models\Pedido::ESTATUS as $e)
                <option value="{{ $e }}" @selected($estatusSeleccionado === $e)>{{ $e }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
    @if ($estatusSeleccionado)
        <a href="{{ route('vochito.historial') }}" class="btn btn-outline-secondary">Limpiar</a>
    @endif
</form>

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
                @forelse ($pedidos as $pedido)
                    <tr>
                        <td class="fw-bold text-nowrap">PO-{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $pedido->producto->nombre ?? 'Producto eliminado' }}</td>
                        <td>{{ $pedido->cantidad }}</td>
                        <td class="text-nowrap">{{ $pedido->entrega->format('d/m/Y') }}</td>
                        <td><span class="badge text-bg-{{ \App\Models\Pedido::COLOR_ESTATUS[$pedido->estatus] ?? 'secondary' }}">{{ $pedido->estatus }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No hay pedidos{{ $estatusSeleccionado ? ' con ese estatus' : '' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $pedidos->links() }}</div>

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
