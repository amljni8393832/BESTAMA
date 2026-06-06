@extends('layouts.admin')
@section('title', 'Modifier ' . $vehicle->code)
@section('page-title', 'Modifier le Véhicule')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-4" style="font-size:.9rem; font-weight:600; color:#111827;">Modifier — {{ $vehicle->code }}</h6>
            <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">Code Véhicule *</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $vehicle->code) }}"
                        style="font-family:'JetBrains Mono',monospace; text-transform:uppercase; font-size:.875rem;">
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">Nom du véhicule *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $vehicle->name) }}" style="font-size:.875rem;">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">Nom du conducteur *</label>
                    <input type="text" name="driver_name" class="form-control @error('driver_name') is-invalid @enderror"
                        value="{{ old('driver_name', $vehicle->driver_name) }}" style="font-size:.875rem;">
                    @error('driver_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill" style="border-radius:8px; font-size:.875rem;">
                        <i class="bi bi-check-lg me-2"></i>Enregistrer
                    </button>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn" style="border:1px solid #d1d5db; border-radius:8px; color:#374151; font-size:.875rem;">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
