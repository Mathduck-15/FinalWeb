<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ServiceType;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WorkerController extends Controller
{

    public function index()
    {
        $workers = User::where('role', 'technician')
            ->with('workerProfile.serviceType')
            ->orderBy('name')
            ->paginate(15);
        return view('admin.workers.index', compact('workers'));
    }


    public function create()
    {
        $serviceTypes = ServiceType::where('is_active', 1)->orderBy('name')->get();
        return view('admin.workers.create', compact('serviceTypes'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'service_type_id' => 'required|exists:service_types,id',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'technician',
        ]);

        // Create worker profile with occupation information
        WorkerProfile::create([
            'user_id' => $user->id,
            'service_type_id' => $data['service_type_id'],
            'bio' => $data['bio'] ?? null,
            'status' => 'active',
        ]);

        return redirect()->route('admin.workers.index')->with('status', 'Worker created successfully with occupation assigned!');
    }

    public function destroy($id)
    {
        $worker = User::where('role', 'technician')->findOrFail($id);
        $worker->delete();
        return redirect()->route('admin.workers.index')->with('status', 'Worker deleted');
    }
}
