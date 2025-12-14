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
            \Log::info('Worker login attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role
            ]);
            
            if ($user->role === 'technician') {
                \Log::info('Redirecting worker to dashboard', ['user_id' => $user->id]);
                return redirect()->intended(route('worker.dashboard'))->with('success', 'Welcome back, ' . $user->name . '!');
            } else {
                \Log::warning('Non-technician attempted worker login', ['user_id' => $user->id, 'role' => $user->role]);
                Auth::logout();
                return back()->withErrors([
                    'email' => 'These credentials do not match our records.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }


    public function dashboard()
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'technician', 403);
        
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
        
        // Get recent jobs
        $recentJobs = \App\Models\Appointment::with('serviceType')
            ->where('assigned_technician_id', $user->id)
            ->orderBy('preferred_datetime', 'desc')
            ->limit(5)
            ->get();
            
        $profile = WorkerProfile::with('serviceType')->where('user_id', $user->id)->first();
        return view('worker.dashboard', compact('user', 'profile', 'stats', 'recent_jobs'));
    }
}
