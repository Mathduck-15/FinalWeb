<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Handle admin interface searches (workers and appointments)
     */
    public function adminSearch(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1',
            'type' => 'nullable|string|in:workers,appointments,all'
        ]);

        $query = $request->input('q');
        $type = $request->input('type', 'all');
        $results = [];

        // Search workers if requested
        if ($type === 'workers' || $type === 'all') {
            $workers = User::where('role', 'technician')
                ->with('workerProfile.serviceType')
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%")
                      ->orWhereHas('workerProfile.serviceType', function($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->limit(5)
                ->get();

            foreach ($workers as $worker) {
                $results[] = [
                    'title' => $worker->name,
                    'subtitle' => $worker->email,
                    'description' => $worker->workerProfile && $worker->workerProfile->serviceType 
                        ? $worker->workerProfile->serviceType->name 
                        : 'No occupation assigned',
                    'url' => route('admin.workers.edit', $worker->id),
                    'status' => $worker->workerProfile ? $worker->workerProfile->status : 'no-profile',
                    'type' => 'worker'
                ];
            }
        }

        // Search appointments if requested
        if ($type === 'appointments' || $type === 'all') {
            $appointments = Appointment::with(['serviceType', 'technician'])
                ->where(function($q) use ($query) {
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
                ->limit(5)
                ->get();

            foreach ($appointments as $appointment) {
                $results[] = [
                    'title' => $appointment->serviceType->name,
                    'subtitle' => 'Customer: ' . $appointment->contact_name,
                    'description' => 'Tracking: ' . $appointment->tracking_code . ' | ' . $appointment->preferred_datetime->format('M j, Y'),
                    'url' => route('admin.appointments.show', $appointment->id),
                    'status' => $appointment->status,
                    'type' => 'appointment'
                ];
            }
        }

        return response()->json([
            'results' => $results,
            'query' => $query,
            'count' => count($results)
        ]);
    }

    /**
     * Handle worker interface searches (only assigned jobs)
     */
    public function workerSearch(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1'
        ]);

        $query = $request->input('q');
        $user = Auth::user();

        // Only search jobs assigned to the current worker
        $jobs = Appointment::with(['serviceType'])
            ->where('assigned_technician_id', $user->id)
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
            ->limit(10)
            ->get();

        $results = [];
        foreach ($jobs as $job) {
            $results[] = [
                'title' => $job->serviceType->name,
                'subtitle' => 'Customer: ' . $job->contact_name,
                'description' => $job->city . ', ' . $job->country . ' | ' . $job->tracking_code,
                'url' => route('technician.jobs.show', $job->id),
                'status' => $job->status,
                'type' => 'job'
            ];
        }

        return response()->json([
            'results' => $results,
            'query' => $query,
            'count' => count($results)
        ]);
    }

    /**
     * Handle client interface searches (public appointment tracking)
     */
    public function clientSearch(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1'
        ]);

        $query = $request->input('q');

        // Search appointments by tracking code, customer info
        $appointments = Appointment::with(['serviceType', 'technician'])
            ->where(function($q) use ($query) {
                $q->where('tracking_code', 'LIKE', "%{$query}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$query}%")
                  ->orWhere('contact_email', 'LIKE', "%{$query}%")
                  ->orWhere('contact_name', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get();

        $results = [];
        foreach ($appointments as $appointment) {
            $results[] = [
                'title' => $appointment->serviceType->name,
                'subtitle' => 'Tracking: ' . $appointment->tracking_code,
                'description' => 'Customer: ' . $appointment->contact_name . ' | ' . $appointment->preferred_datetime->format('M j, Y'),
                'url' => route('booking.track') . '?code=' . $appointment->tracking_code,
                'status' => $appointment->status,
                'type' => 'appointment'
            ];
        }

        return response()->json([
            'results' => $results,
            'query' => $query,
            'count' => count($results)
        ]);
    }

    /**
     * Provide autocomplete suggestions
     */
    public function suggestions(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1',
            'context' => 'nullable|string'
        ]);

        $query = $request->input('q');
        $context = $request->input('context');
        $suggestions = collect();

        switch ($context) {
            case 'admin-workers':
                // Suggest worker names, emails, service types
                $workerNames = User::where('role', 'technician')
                    ->where('name', 'LIKE', "%{$query}%")
                    ->pluck('name');
                
                $serviceTypes = ServiceType::where('name', 'LIKE', "%{$query}%")
                    ->pluck('name');
                
                $suggestions = $workerNames->merge($serviceTypes)->unique();
                break;

            case 'admin-appointments':
                // Suggest customer names, tracking codes, service types
                $customerNames = Appointment::where('contact_name', 'LIKE', "%{$query}%")
                    ->distinct()
                    ->pluck('contact_name');
                
                $trackingCodes = Appointment::where('tracking_code', 'LIKE', "%{$query}%")
                    ->pluck('tracking_code');
                
                $serviceTypes = ServiceType::where('name', 'LIKE', "%{$query}%")
                    ->pluck('name');
                
                $suggestions = $customerNames->merge($trackingCodes)->merge($serviceTypes)->unique();
                break;

            case 'worker-jobs':
                // Suggest customer names, tracking codes for assigned jobs
                $user = Auth::user();
                $customerNames = Appointment::where('assigned_technician_id', $user->id)
                    ->where('contact_name', 'LIKE', "%{$query}%")
                    ->distinct()
                    ->pluck('contact_name');
                
                $trackingCodes = Appointment::where('assigned_technician_id', $user->id)
                    ->where('tracking_code', 'LIKE', "%{$query}%")
                    ->pluck('tracking_code');
                
                $suggestions = $customerNames->merge($trackingCodes)->unique();
                break;

            case 'client-tracking':
                // Suggest tracking codes, phone numbers, emails
                $trackingCodes = Appointment::where('tracking_code', 'LIKE', "%{$query}%")
                    ->pluck('tracking_code');
                
                $phoneNumbers = Appointment::where('contact_phone', 'LIKE', "%{$query}%")
                    ->pluck('contact_phone');
                
                $emails = Appointment::where('contact_email', 'LIKE', "%{$query}%")
                    ->pluck('contact_email');
                
                $suggestions = $trackingCodes->merge($phoneNumbers)->merge($emails)->unique();
                break;

            default:
                // Generic suggestions
                $suggestions = collect([
                    'tracking code',
                    'phone number',
                    'email address',
                    'customer name'
                ])->filter(function($suggestion) use ($query) {
                    return stripos($suggestion, $query) !== false;
                });
        }

        return response()->json([
            'suggestions' => $suggestions->values(),
            'query' => $query
        ]);
    }
}
