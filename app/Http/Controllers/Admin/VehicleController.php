<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private function generateQr(string $url, int $size = 150): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&data=' . urlencode($url);
    }

    public function index()
    {
        $vehicles = Vehicle::withCount('complaints')->latest()->paginate(12);
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:vehicles,code|max:50|regex:/^[A-Z0-9\-]+$/',
            'name' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
        ]);

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('complaints');
        $qr = $this->generateQr(url('/reclamation/' . $vehicle->code), 150);

        return view('admin.vehicles.show', compact('vehicle', 'qr'));
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:vehicles,code,' . $vehicle->id . '|max:50|regex:/^[A-Z0-9\-]+$/',
            'name' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
        ]);

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule mis à jour avec succès.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule supprimé.');
    }

    public function printQr(Vehicle $vehicle)
    {
        $qr = $this->generateQr(url('/reclamation/' . $vehicle->code), 250);
        return view('admin.vehicles.print-qr', compact('vehicle', 'qr'));
    }
}