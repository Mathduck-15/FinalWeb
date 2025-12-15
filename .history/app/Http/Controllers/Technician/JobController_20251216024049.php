<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ServiceReport;
use App\Models\AppointmentStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    protected function ensureTechnician()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'technician', 403);
    }


    public function index(Request $request)
    {
        $this->ensureTechnician();
        $searchQuery = $request->get('search');
        $statusFilter = $request->get('status');
        
        $jobs = Appointment::with(['serviceType'])
            ->where('assigned_technician_id', Auth::id());

        // Search functionality
        if ($searchQuery) {
            $jobs->where(function($q) use ($searchQuery) {
                $q->where('contact_name', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('contact_email', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('city', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('country', 'LIKE', "%{$searchQuery}%")
                  ->orWhereHas('serviceType', function($q) use ($searchQuery) {
                      $q->where('name', 'LIKE', "%{$searchQuery}%");
                  });
            });
        }

        // Status filter
        if ($statusFilter) {
            $jobs->where('status', $statusFilter);
        }

        $jobs = $jobs->orderBy('preferred_datetime', 'desc')->paginate(15);
        
        // Preserve search parameters in pagination
        $jobs->appends($request->only(['search', 'status']));
        
        return view('technician.jobs.index', compact('jobs', 'searchQuery', 'statusFilter'));
    }

    public function show($id)
    {
        $this->ensureTechnician();
        $job = Appointment::with(['serviceType', 'customer', 'statusHistories'])->where('assigned_technician_id', Auth::id())->findOrFail($id);
        return view('technician.jobs.show', compact('job'));
    }

    public function storeReport(Request $request, $id)
    {
        $this->ensureTechnician();
        $job = Appointment::where('assigned_technician_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'summary' => 'nullable|string',
            'materials' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
        ]);

        ServiceReport::create([
            'appointment_id' => $job->id,
            'technician_id' => Auth::id(),
            'summary' => $validated['summary'] ?? null,
            'materials' => $validated['materials'] ?? null,
            'cost' => $validated['cost'] ?? null,
        ]);

        $job->status = 'Completed';
        $job->save();

        AppointmentStatusHistory::create([
            'appointment_id' => $job->id,
            'status' => 'Completed',
            'changed_by' => Auth::id(),
        ]);


        return redirect()->route('technician.jobs.show', $job->id)->with('status', 'Report submitted and job marked completed');
    }

    public function updateStatus(Request $request, $id)
    {
        $this->ensureTechnician();
        $job = Appointment::where('assigned_technician_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:Assigned,In Progress',
        ]);

        $job->status = $validated['status'];
        $job->save();

        AppointmentStatusHistory::create([
            'appointment_id' => $job->id,
            'status' => $validated['status'],
            'changed_by' => Auth::id(),
        ]);

        return redirect()->route('technician.jobs.show', $job->id)->with('status', 'Job status updated to ' . $validated['status']);
    }
}
