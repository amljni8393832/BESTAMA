@extends('layouts.admin')
@section('title', 'Véhicules')
@section('page-title', 'Gestion des Véhicules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <span class="text-muted" style="font-size:.845rem;">{{ $vehicles->total() }} véhicule(s) enregistré(s)</span>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary" style="border-radius:8px; font-size:.845rem;">
        <i class="bi bi-plus-lg me-2"></i>Ajouter un véhicule
    </a>
</div>

<div class="row g-3">
    @forelse($vehicles as $v)
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-wrap" style="background:#eff6ff; color:#2563eb;">
                    <i class="bi bi-bus-front"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:.95rem; color:#111827;">{{ $v->code }}</div>
                    <div style="font-size:.78rem; color:#6b7280;">{{ $v->name }}</div>
                </div>
            </div>

            <div class="mb-3 p-2 rounded" style="background:#f9fafb; border:1px solid #f3f4f6;">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-person" style="color:#9ca3af; font-size:.85rem;"></i>
                    <span style="font-size:.8rem; color:#374151;">{{ $v->driver_name }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-chat-left" style="color:#9ca3af; font-size:.85rem;"></i>
                    <span style="font-size:.8rem; color:#374151;">{{ $v->complaints_count }} réclamation(s)</span>
                </div>
            </div>

            <div class="text-center mb-3 p-3 rounded" style="background:#f9fafb; border:1px solid #f3f4f6;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url('/reclamation/' . $v->code)) }}"
                     alt="QR {{ $v->code }}" style="width:100px; height:100px;">
                <div class="mt-2" style="font-size:.7rem; color:#9ca3af; font-family:'JetBrains Mono',monospace; word-break:break-all;">
                    /reclamation/{{ $v->code }}
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.vehicles.show', $v) }}" class="btn btn-sm flex-fill"
                   style="border:1px solid #bfdbfe; background:#eff6ff; color:#2563eb; border-radius:7px; font-size:.78rem;">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <a href="{{ route('admin.vehicles.edit', $v) }}" class="btn btn-sm flex-fill"
                   style="border:1px solid #d1d5db; background:#f9fafb; color:#374151; border-radius:7px; font-size:.78rem;">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.vehicles.print-qr', $v) }}" class="btn btn-sm" target="_blank"
                   style="border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; border-radius:7px; font-size:.78rem;" title="Imprimer QR">
                    <i class="bi bi-printer"></i>
                </a>
                <form method="POST" action="{{ route('admin.vehicles.destroy', $v) }}"
                      onsubmit="return confirm('Supprimer {{ $v->code }} ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm"
                        style="border:1px solid #fecaca; background:#fff5f5; color:#dc2626; border-radius:7px; font-size:.78rem;" title="Supprimer">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5" style="color:#9ca3af;">
            <i class="bi bi-bus-front fs-1 d-block mb-3 opacity-25"></i>
            <p style="font-size:.875rem;">Aucun véhicule enregistré.</p>
            <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary" style="border-radius:8px; font-size:.845rem;">Ajouter le premier véhicule</a>
        </div>
    </div>
    @endforelse
</div>

@if($vehicles->hasPages())
<div class="mt-4">{{ $vehicles->links() }}</div>
@endif
@endsection
