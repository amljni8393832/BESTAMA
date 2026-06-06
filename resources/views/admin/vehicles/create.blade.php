@extends('layouts.admin')
@section('title', 'Ajouter un véhicule')
@section('page-title', 'Ajouter un Véhicule')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-4" style="font-size:.9rem; font-weight:600; color:#111827;">Informations du véhicule</h6>
            <form method="POST" action="{{ route('admin.vehicles.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Code Véhicule <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code') }}" placeholder="BUS-001"
                        style="font-family:'JetBrains Mono',monospace; text-transform:uppercase; font-size:.875rem;">
                    <div class="form-text" style="font-size:.74rem; color:#9ca3af;">Majuscules, chiffres et tirets. Ex: BUS-001</div>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Nom du véhicule <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Mercedes Citaro 001" style="font-size:.875rem;">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Nom du conducteur <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="driver_name" class="form-control @error('driver_name') is-invalid @enderror"
                        value="{{ old('driver_name') }}" placeholder="Ahmed Benjelloun" style="font-size:.875rem;">
                    @error('driver_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill" style="border-radius:8px; font-size:.875rem;">
                        <i class="bi bi-plus-lg me-2"></i>Ajouter le véhicule
                    </button>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn" style="border:1px solid #d1d5db; border-radius:8px; color:#374151; font-size:.875rem;">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
