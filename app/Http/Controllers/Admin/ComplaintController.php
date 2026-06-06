<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with('vehicle')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'ilike', "%{$s}%")
                  ->orWhere('reference_number', 'ilike', "%{$s}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('complaint_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->paginate(15)->withQueryString();
        $types = Complaint::getComplaintTypes();
        $statuses = Complaint::getStatuses();

        return view('admin.complaints.index', compact('complaints', 'types', 'statuses'));
    }

    public function show(Complaint $complaint)
    {
        $complaint->load('vehicle');
        return view('admin.complaints.show', compact('complaint'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status'        => 'required|in:En attente,En cours,Résolu',
            'internal_note' => 'nullable|string|max:2000',
        ]);

        $complaint->update([
            ...$validated,
            'status_updated_at' => now(),
        ]);

        return back()->with('success', 'Réclamation mise à jour avec succès.');
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();
        return redirect()->route('admin.complaints.index')
            ->with('success', 'Réclamation supprimée.');
    }
}
