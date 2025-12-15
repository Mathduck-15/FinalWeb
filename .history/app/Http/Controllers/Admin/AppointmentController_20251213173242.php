<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ServiceType;
use App\Models\AppointmentStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['customer', 'technician', 'serviceType'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('service_type_id')) {
            $query->where('service_type_id', $request->service_type_id);
        }

        $appointments = $query->paginate(15);
        $services = ServiceType::orderBy('name')->get();
        return view('admin.appointments.index', compact('appointments', 'services'));
    }

    public function show($id)
    {
        $appointment = Appointment::with(['customer', 'technician', 'serviceType', 'statusHistories'])->findOrFail($id);
        $technicians = User::where('role', 'technician')->orderBy('name')->get();
        return view('admin.appointments.show', compact('appointment', 'technicians'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);
        $appointment = Appointment::findOrFail($id);
        $appointment->assigned_technician_id = $request->technician_id;
        $appointment->status = 'Assigned';
        $appointment->save();

        AppointmentStatusHistory::create([
            'appointment_id' => $appointment->id,
            'status' => 'Assigned',
            'changed_by' => Auth::id(),
        ]);

        return redirect()->route('admin.appointments.show', $appointment->id)->with('status', 'Technician assigned');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Assigned,In Progress,Completed,Cancelled',
        ]);
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        AppointmentStatusHistory::create([
            'appointment_id' => $appointment->id,
            'status' => $appointment->status,
            'changed_by' => Auth::id(),
        ]);

        return redirect()->route('admin.appointments.show', $appointment->id)->with('status', 'Status updated');
    }
}
