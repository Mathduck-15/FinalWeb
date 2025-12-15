<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\ServiceType;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Search for admin interface (workers and appointments)
     */
    public function adminSearch(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $searchType = $request->get('search_type', 'workers');

        if (empty($query)) {
            return response()->json(['results' => []]);
        }

        $results = [];

        if ($searchType === 'workers' && ($type === 'all' || $type === 'workers')) {
            $workers = User::where('role', 'technician')
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%")
                      ->orWhereHas('workerProfile.serviceType', function($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->with('workerProfile.serviceType')
                ->limit(10)
                ->get();

            foreach ($workers as $worker) {
                $results[] = [
                    'id' => $worker->id,
                    'type' => 'worker',
                    'title' => $worker->name,
                    'subtitle' => $worker->email,
                    'description' => $worker->workerProfile && $worker->workerProfile->serviceType 
                        ? $worker->workerProfile->serviceType->name 
                        : 'No occupation',
                    'url' => route('admin.workers.edit', $worker->id),
                    'status' => $worker->workerProfile ? $worker->workerProfile->status : 'no-profile'
                ];
            }
        }

        if ($searchType === 'appointments' && ($type === 'all' || $type === 'appointments')) {
            $appointments = Appointment::where(function($q) use ($query) {
                    $q->where('contact_name', 'LIKE', "%{$query}%")
                      ->orWhere('contact_phone', 'LIKE', "%{$query}%")
                      ->orWhere('contact_email', 'LIKE', "%{$query}%")
                      ->orWhere('tracking_code', 'LIKE', "%{$query}%")
                      ->orWhere('city', 'LIKE', "%{$query}%")
                      ->orWhere('country', 'LIKE', "%{$query}%")
                      ->orWhereHas('serviceType', function($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      })
                      ->orWhereHas('technician', function($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->with(['serviceType', 'technician'])
                ->limit(10)
                ->get();

            foreach ($appointments as $appointment) {
                $results[] = [
                    'id' => $appointment->id,
                    'type' => 'appointment',
                    'title' => $appointment->serviceType->name,
                    'subtitle' => $appointment->contact_name . ' (' . $appointment->contact_phone . ')',
                    'description' => 'Status: ' . $appointment->status . ' | Tracking: ' . $appointment->tracking_code,
                    'url' => route('admin.appointments.show', $appointment->id),
                    'status' => $appointment->status
                ];
            }
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Search for worker interface (jobs and appointments)
     */
    public function workerSearch(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json(['results' => []]);
        }

        $user = Auth::user();
        $results = [];

        // Search appointments assigned to current worker
        $appointments = Appointment::where('technician_id', $user->id)
            ->where(function($q) use ($query) {
                $q->where('contact_name', 'LIKE', "%{$query}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$query}%")
                  ->orWhere('contact_email', 'LIKE', "%{$query}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$query}%")
                  ->orWhere('city', 'LIKE', "%{$query}%")
                  ->orWhere('country', 'LIKE', "%{$query}%")
                  ->orWhereHas('serviceType', function($q) use ($query) {
                      $q->where('name', 'LIKE', "%{$query}%");
                  });
            })
            ->with(['serviceType'])
            ->limit(10)
            ->get();

        foreach ($appointments as $appointment) {
            $results[] = [
                'id' => $appointment->id,
                'type' => 'job',
                'title' => $appointment->serviceType->name,
                'subtitle' => $appointment->contact_name . ' - ' . $appointment->contact_phone,
                'description' => 'Status: ' . $appointment->status . ' | Date: ' . $appointment->preferred_datetime->format('M j, Y'),
                'url' => route('technician.jobs.show', $appointment->id),
                'status' => $appointment->status
            ];
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Search for client interface (tracking appointments)
     */
    public function clientSearch(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // Search appointments by customer information
        $appointments = Appointment::where(function($q) use ($query) {
                $q->where('contact_name', 'LIKE', "%{$query}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$query}%")
                  ->orWhere('contact_email', 'LIKE', "%{$query}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$query}%");
            })
            ->with(['serviceType', 'technician'])
            ->limit(5)
            ->get();

        foreach ($appointments as $appointment) {
            $results[] = [
                'id' => $appointment->id,
                'type' => 'appointment',
                'title' => $appointment->serviceType->name,
                'subtitle' => 'Tracking: ' . $appointment->tracking_code,
                'description' => 'Status: ' . $appointment->status . ' | Date: ' . $appointment->preferred_datetime->format('M j, Y'),
                'url' => route('booking.track') . '?code=' . $appointment->tracking_code,
                'status' => $appointment->status
            ];
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Get search suggestions (autocomplete)
     */
    public function suggestions(Request $request)
    {
        $query = $request->get('q');
        $context = $request->get('context', 'global');

        if (strlen($query) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $suggestions = [];

        switch ($context) {
            case 'admin-workers':
                $workers = User::where('role', 'technician')
                    ->where('name', 'LIKE', "%{$query}%")
                    ->pluck('name')
                    ->take(5);
                $suggestions = $workers->toArray();
                break;

            case 'admin-appointments':
                $appointments = Appointment::where('contact_name', 'LIKE', "%{$query}%")
                    ->orWhere('tracking_code', 'LIKE', "%{$query}%")
                    ->pluck('contact_name')
                    ->take(5);
                $suggestions = $appointments->toArray();
                break;

            case 'worker-jobs':
                if (Auth::check()) {
                    $appointments = Appointment::where('technician_id', Auth::id())
                        ->where('contact_name', 'LIKE', "%{$query}%")
                        ->pluck('contact_name')
                        ->take(5);
                    $suggestions = $appointments->toArray();
                }
                break;

            case 'client-tracking':
                $appointments = Appointment::where('contact_name', 'LIKE', "%{$query}%")
                    ->orWhere('contact_phone', 'LIKE', "%{$query}%")
                    ->orWhere('tracking_code', 'LIKE', "%{$query}%")
                    ->pluck('contact_name')
                    ->take(5);
                $suggestions = $appointments->toArray();
                break;
        }

        return response()->json(['suggestions' => array_unique($suggestions)]);
    }
}
