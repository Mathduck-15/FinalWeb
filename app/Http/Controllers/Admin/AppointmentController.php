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
        $searchQuery = $request->get('search');
        $statusFilter = $request->get('status');
        $serviceTypeFilter = $request->get('service_type_id');
        
        $query = Appointment::with(['customer', 'technician', 'serviceType'])
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('contact_name', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('contact_email', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('city', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('country', 'LIKE', "%{$searchQuery}%")
                  ->orWhereHas('serviceType', function($q) use ($searchQuery) {
                      $q->where('name', 'LIKE', "%{$searchQuery}%");
                  })
                  ->orWhereHas('technician', function($q) use ($searchQuery) {
                      $q->where('name', 'LIKE', "%{$searchQuery}%");
                  });
            });
        }

        // Existing filters
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        if ($serviceTypeFilter) {
            $query->where('service_type_id', $serviceTypeFilter);
        }

        $appointments = $query->paginate(15);
        $services = ServiceType::orderBy('name')->get();
        
        // Preserve search parameters in pagination
        $appointments->appends($request->only(['search', 'status', 'service_type_id']));
        
        return view('admin.appointments.index', compact('appointments', 'services', 'searchQuery', 'statusFilter', 'serviceTypeFilter'));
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
