@extends('layouts.admin')
@section('title', 'Réclamation ' . $complaint->reference_number)
@section('page-title', 'Détail Réclamation')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="mb-0" style="font-size:.9rem; font-weight:600; color:#111827;">Informations de la réclamation</h6>
                <span class="badge bg-{{ $complaint->status_badge_class }}" style="font-size:.78rem;">{{ $complaint->status }}</span>
            </div>

            <div class="mb-4 p-3 rounded" style="background:#f9fafb; border:1px solid #f3f4f6;">
                <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; margin-bottom:.4rem;">Référence</div>
                <div style="font-family:'JetBrains Mono',monospace; font-size:1.05rem; font-weight:700; color:#2563eb;">
                    {{ $complaint->reference_number }}
                </div>
            </div>

            <div class="row g-3">
                @foreach([
                    ['Passager', $complaint->full_name],
                    ['Code Passager', $complaint->passenger_code],
                    ['Véhicule', ($complaint->vehicle->code ?? '') . ' — ' . ($complaint->vehicle->name ?? '')],
                    ['Conducteur', $complaint->vehicle->driver_name ?? ''],
                    ['Date incident', $complaint->incident_date->format('d/m/Y')],
                    ['Heure incident', $complaint->incident_time],
                ] as [$label, $value])
                <div class="col-6">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.25rem;">{{ $label }}</div>
                    <div style="font-size:.845rem; font-weight:500; color:#111827;">{{ $value }}</div>
                </div>
                @endforeach

                <div class="col-12">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.4rem;">Type de réclamation</div>
                    <span class="badge" style="background:#eff6ff; color:#2563eb; font-size:.78rem; padding:.35em .75em;">{{ $complaint->complaint_type }}</span>
                </div>
                <div class="col-12">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.5rem;">Description</div>
                    <div class="p-3 rounded" style="background:#f9fafb; font-size:.845rem; line-height:1.75; color:#374151; border:1px solid #f3f4f6;">
                        {{ $complaint->description }}
                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top" style="font-size:.76rem; color:#9ca3af;">
                Soumis le {{ $complaint->created_at->format('d/m/Y à H:i') }}
                @if($complaint->status_updated_at)
                    · Mis à jour le {{ $complaint->status_updated_at->format('d/m/Y à H:i') }}
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="stat-card mb-3">
            <h6 class="mb-4" style="font-size:.875rem; font-weight:600; color:#111827;">Mettre à jour</h6>
            <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Statut</label>
                    <select name="status" class="form-select" style="font-size:.845rem;">
                        @foreach(\App\Models\Complaint::getStatuses() as $s)
                            <option value="{{ $s }}" {{ $complaint->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Note interne</label>
                    <textarea name="internal_note" rows="5" class="form-control"
                        style="font-size:.845rem;"
                        placeholder="Notes internes (non visibles par le passager)…">{{ old('internal_note', $complaint->internal_note) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100" style="border-radius:8px; font-size:.875rem;">
                    <i class="bi bi-check-lg me-2"></i>Enregistrer les modifications
                </button>
            </form>
        </div>

        @if($complaint->internal_note)
        <div class="stat-card" style="border-left:3px solid #2563eb;">
            <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; margin-bottom:.5rem;">Note interne actuelle</div>
            <p class="mb-0" style="font-size:.845rem; color:#374151; line-height:1.65;">{{ $complaint->internal_note }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
