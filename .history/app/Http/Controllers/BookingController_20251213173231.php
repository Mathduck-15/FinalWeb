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
    public function create()
    {
        $services = ServiceType::where('is_active', true)->orderBy('name')->get();
        return view('booking.create', compact('services'));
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
        $code = $request->input('code');
        $appointment = null;
        if ($code) {
            $appointment = Appointment::with(['serviceType', 'technician'])->where('tracking_code', $code)->first();
        }
        return view('booking.track', ['appointment' => $appointment, 'code' => $code]);
    }
}
