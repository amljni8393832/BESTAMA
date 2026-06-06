@extends('layouts.admin')
@section('title', 'Réclamations')
@section('page-title', 'Gestion des Réclamations')

@section('content')
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('admin.complaints.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Recherche</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#f9fafb; border-color:#d1d5db; border-radius:8px 0 0 8px;">
                    <i class="bi bi-search" style="color:#9ca3af; font-size:.85rem;"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Nom ou référence…"
                       value="{{ request('search') }}" style="border-color:#d1d5db; border-radius:0 8px 8px 0;">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Type</label>
            <select name="type" class="form-select" style="border-color:#d1d5db; font-size:.845rem;">
                <option value="">Tous les types</option>
                @foreach($types as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Statut</label>
            <select name="status" class="form-select" style="border-color:#d1d5db; font-size:.845rem;">
                <option value="">Tous les statuts</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill" style="border-radius:8px; font-size:.845rem;">
                <i class="bi bi-funnel me-1"></i>Filtrer
            </button>
            <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-secondary" style="border-radius:8px; border-color:#d1d5db;" title="Réinitialiser">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <span style="font-size:.845rem; font-weight:600; color:#111827;">
            {{ $complaints->total() }} réclamation(s)
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Véhicule</th>
                    <th>Passager</th>
                    <th>Type</th>
                    <th>Date incident</th>
                    <th>Statut</th>
                    <th>Soumis le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $c)
                <tr>
                    <td>
                        <span style="font-family:'JetBrains Mono',monospace; font-size:.76rem; font-weight:500; color:#2563eb;">
                            {{ $c->reference_number }}
                        </span>
                    </td>
                    <td>
                        <span class="badge" style="background:#f3f4f6; color:#374151; font-weight:500;">
                            {{ $c->vehicle->code ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <div style="font-size:.845rem; font-weight:500; color:#111827;">{{ $c->full_name }}</div>
                        <div style="font-size:.75rem; color:#9ca3af;">{{ $c->passenger_code }}</div>
                    </td>
                    <td style="font-size:.78rem; color:#6b7280;">{{ $c->complaint_type }}</td>
                    <td style="font-size:.78rem; color:#6b7280;">{{ $c->incident_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $c->status_badge_class }}">{{ $c->status }}</span></td>
                    <td style="font-size:.76rem; color:#9ca3af;">{{ $c->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.complaints.show', $c) }}"
                               class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:6px; padding:.28rem .55rem; font-size:.78rem; color:#374151;" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.complaints.destroy', $c) }}"
                                  onsubmit="return confirm('Supprimer cette réclamation ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                    style="border:1px solid #fecaca; border-radius:6px; padding:.28rem .55rem; font-size:.78rem; color:#dc2626;" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5" style="font-size:.845rem;">Aucune réclamation trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())
    <div class="p-3 border-top" style="background:#f9fafb;">{{ $complaints->links() }}</div>
    @endif
</div>
@endsection
