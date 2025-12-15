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

    public function index()
    {
        $this->ensureTechnician();
        $jobs = Appointment::with(['serviceType'])
            ->where('assigned_technician_id', Auth::id())
            ->orderBy('preferred_datetime')
            ->paginate(15);
        return view('technician.jobs.index', compact('jobs'));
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
}
