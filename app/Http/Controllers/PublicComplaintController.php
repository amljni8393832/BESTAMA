<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\Request;

class PublicComplaintController extends Controller
{
    public function __construct(private ComplaintService $service)
    {
    }

    public function show(string $vehicleCode)
    {
        $vehicle = Vehicle::where('code', $vehicleCode)->firstOrFail();
        $types = Complaint::getComplaintTypes();
        return view('public.complaint-form', compact('vehicle', 'types'));
    }

    public function store(Request $request, string $vehicleCode)
    {
        $vehicle = Vehicle::where('code', $vehicleCode)->firstOrFail();

        $validated = $request->validate([
            'complaint_type' => 'required|in:' . implode(',', Complaint::getComplaintTypes()),
            'full_name'      => 'required|string|max:255',
            'passenger_code' => 'required|string|max:100',
            'incident_date'  => 'required|date|before_or_equal:today',
            'incident_time'  => 'required|date_format:H:i',
            'description'    => 'required|string|min:10|max:2000',
        ]);

        $complaint = Complaint::create([
            ...$validated,
            'vehicle_id'       => $vehicle->id,
            'reference_number' => $this->service->generateReference(),
            'status'           => 'En attente',
        ]);

        try {
            $this->service->sendNotification($complaint);
        } catch (\Exception $e) {
            // Log but don't fail the submission
            logger()->error('Email failed: ' . $e->getMessage());
        }

        return redirect()->route('complaint.success', $complaint->reference_number);
    }

    public function success(string $reference)
    {
        $complaint = Complaint::with('vehicle')
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('public.success', compact('complaint'));
    }
}
