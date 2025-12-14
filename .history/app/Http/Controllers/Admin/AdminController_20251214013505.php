<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use App\Models\ServiceReport;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get basic stats
        $stats = [
            'total_users' => User::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'Pending')->count(),
            'completed_appointments' => Appointment::where('status', 'Completed')->count(),
            'total_revenue' => ServiceReport::sum('cost'),
            'active_workers' => User::where('role', 'technician')->count(),
        ];

        // Get recent appointments
        $recentAppointments = Appointment::with(['customer', 'serviceType', 'technician'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin', compact('stats', 'recentAppointments'));
    }
}
