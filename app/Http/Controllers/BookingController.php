<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ServiceType;
use App\Models\AppointmentStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{

    public function create(Request $request)
    {
        $services = ServiceType::where('is_active', true)->orderBy('name')->get();
        $selectedService = null;
        
        // Check if service parameter is passed from URL
        if ($request->has('service')) {
            $selectedService = ServiceType::where('name', $request->service)
                ->where('is_active', true)
                ->first();
        }
        
        return view('booking.create', compact('services', 'selectedService'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type_id' => 'required|exists:service_types,id',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'preferred_datetime' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $trackingCode = strtoupper(Str::random(10));

        $appointment = Appointment::create([
            'user_id' => Auth::id() ?? 0, // if guest booking, you can set null or 0
            'service_type_id' => $validated['service_type_id'],
            'contact_name' => $validated['contact_name'],
            'contact_phone' => $validated['contact_phone'],
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'country' => $validated['country'],
            'preferred_datetime' => $validated['preferred_datetime'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'Pending',
            'tracking_code' => $trackingCode,
        ]);

        AppointmentStatusHistory::create([
            'appointment_id' => $appointment->id,
            'status' => 'Pending',
            'changed_by' => Auth::id(),
        ]);

        return view('booking.confirmation', ['appointment' => $appointment]);
    }


    public function track(Request $request)
    {
        $trackingCode = $request->input('tracking_code');
        $appointment = null;
        $statusHistory = [];
        $progressPercentage = 0;

        if ($trackingCode) {

            $appointment = Appointment::with(['serviceType', 'technician', 'statusHistories'])
                ->where('tracking_code', $trackingCode)
                ->first();

            if ($appointment) {
                // Generate status history based on appointment status
                $statusHistory = $this->generateStatusHistory($appointment);
                $progressPercentage = $this->calculateProgressPercentage($appointment->status);
            }
        }

        return view('booking.tracking', [
            'appointment' => $appointment,
            'trackingCode' => $trackingCode,
            'statusHistory' => $statusHistory,
            'progressPercentage' => $progressPercentage,
        ]);
    }

    private function generateStatusHistory($appointment)
    {
        $history = [];
        $statuses = [
            'Pending' => [
                'title' => 'Appointment Requested',
                'description' => 'Your appointment request has been received and is awaiting review.',
                'class' => 'completed'
            ],
            'Assigned' => [
                'title' => 'Technician Assigned',
                'description' => 'A qualified technician has been assigned to your appointment.',
                'class' => in_array($appointment->status, ['Assigned', 'In Progress', 'Completed']) ? 'completed' : 'pending'
            ],
            'In Progress' => [
                'title' => 'Service In Progress',
                'description' => 'The technician is currently working on your service.',
                'class' => in_array($appointment->status, ['In Progress', 'Completed']) ? 'completed' : 'pending'
            ],
            'Completed' => [
                'title' => 'Service Completed',
                'description' => 'Your service has been completed successfully.',
                'class' => $appointment->status === 'Completed' ? 'current' : 'pending'
            ],
            'Cancelled' => [
                'title' => 'Appointment Cancelled',
                'description' => 'This appointment has been cancelled.',
                'class' => $appointment->status === 'Cancelled' ? 'current' : 'pending'
            ]
        ];

        foreach ($statuses as $status => $info) {
            $history[] = [
                'title' => $info['title'],
                'description' => $info['description'],
                'class' => $info['class'],
                'timestamp' => $this->getStatusTimestamp($appointment, $status)
            ];
        }

        return $history;
    }

    private function calculateProgressPercentage($status)
    {
        switch ($status) {
            case 'Pending':
                return 25;
            case 'Assigned':
                return 50;
            case 'In Progress':
                return 75;
            case 'Completed':
                return 100;
            case 'Cancelled':
                return 0;
            default:
                return 0;
        }
    }

    private function getStatusTimestamp($appointment, $status)
    {

        // Try to get actual timestamp from status history
        $historyRecord = $appointment->statusHistories()
            ->where('status', $status)
            ->first();
        
        if ($historyRecord) {
            return $historyRecord->created_at;
        }

        // If no history record, return a mock timestamp based on appointment creation
        switch ($status) {
            case 'Pending':
                return $appointment->created_at;
            case 'Assigned':
                return $appointment->status === 'Assigned' || $appointment->status === 'In Progress' || $appointment->status === 'Completed' 
                    ? $appointment->updated_at 
                    : null;
            case 'In Progress':
                return $appointment->status === 'In Progress' || $appointment->status === 'Completed'
                    ? $appointment->updated_at
                    : null;
            case 'Completed':
                return $appointment->status === 'Completed'
                    ? $appointment->updated_at
                    : null;
            default:
                return null;
        }
    }
}
