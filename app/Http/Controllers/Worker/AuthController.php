<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('worker.auth.login');
    }

    public function showRegister()
    {
        $services = ServiceType::where('is_active', true)->orderBy('name')->get();
        return view('worker.auth.register', compact('services'));
    }


    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:50',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'technician',
        ]);

        WorkerProfile::create([
            'user_id' => $user->id,
            'status' => 'Pending',
        ]);

        Auth::login($user);
        return redirect()->route('worker.dashboard');
    }



    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            if ($user->role === 'technician') {
                // Clear any previous intended URL and redirect to worker dashboard
                $request->session()->forget('url.intended');
                return redirect()->route('worker.dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
            } else {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'These credentials do not match our records.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }



    public function dashboard(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'technician', 403);
        
        $searchQuery = $request->get('search');
        
        // Get job statistics
        $totalJobs = \App\Models\Appointment::where('assigned_technician_id', $user->id)->count();
        $assignedJobs = \App\Models\Appointment::where('assigned_technician_id', $user->id)->where('status', 'Assigned')->count();
        $inProgressJobs = \App\Models\Appointment::where('assigned_technician_id', $user->id)->where('status', 'In Progress')->count();
        $completedJobs = \App\Models\Appointment::where('assigned_technician_id', $user->id)->where('status', 'Completed')->count();
        
        $stats = [
            'total_jobs' => $totalJobs,
            'assigned_jobs' => $assignedJobs,
            'in_progress_jobs' => $inProgressJobs,
            'completed_jobs' => $completedJobs,
        ];
        
        // Get recent jobs with search functionality
        $recentJobsQuery = \App\Models\Appointment::with('serviceType')
            ->where('assigned_technician_id', $user->id);
            
        if ($searchQuery) {
            $recentJobsQuery->where(function($q) use ($searchQuery) {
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
            
        $recentJobs = $recentJobsQuery->orderBy('preferred_datetime', 'desc')->limit(10)->get();
            
        $profile = WorkerProfile::with('serviceType')->where('user_id', $user->id)->first();
        return view('worker.dashboard', compact('user', 'profile', 'stats', 'recentJobs', 'searchQuery'));
    }
}
