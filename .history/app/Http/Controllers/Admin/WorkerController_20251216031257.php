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

    public function dashboard() {
        $workers = Worker::with('worker')->get();
        return view('dashboard', compact('workers'));
    }
    


    public function index(Request $request)
    {
        $query = $request->get('search');
        
        $workers = User::where('role', 'technician')
            ->with('workerProfile.serviceType')
            ->when($query, function($q) use ($query) {
                $q->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%")
                      ->orWhereHas('workerProfile.serviceType', function($q) use ($query) {
                          $q->where('name', 'LIKE', "%{$query}%");
                      });
                });
            })
            ->orderBy('name')
            ->paginate(15);
            
        $workers->appends($request->only('search'));
        
        return view('admin.workers.index', compact('workers', 'query'));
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


    public function edit($id)
    {
        $worker = User::where('role', 'technician')
            ->with('workerProfile.serviceType')
            ->findOrFail($id);
        $serviceTypes = ServiceType::where('is_active', 1)->orderBy('name')->get();
        
        return view('admin.workers.edit', compact('worker', 'serviceTypes'));
    }

    public function update(Request $request, $id)
    {
        $worker = User::where('role', 'technician')->findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $worker->id,
            'service_type_id' => 'required|exists:service_types,id',
            'bio' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        // Update user information
        $worker->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        // Update or create worker profile
        if ($worker->workerProfile) {
            $worker->workerProfile->update([
                'service_type_id' => $data['service_type_id'],
                'bio' => $data['bio'] ?? null,
                'status' => $data['status'],
            ]);
        } else {
            WorkerProfile::create([
                'user_id' => $worker->id,
                'service_type_id' => $data['service_type_id'],
                'bio' => $data['bio'] ?? null,
                'status' => $data['status'],
            ]);
        }

        return redirect()->route('admin.workers.index')->with('status', 'Worker updated successfully!');
    }

    public function destroy($id)
    {
        $worker = User::where('role', 'technician')->findOrFail($id);
        $worker->delete();
        return redirect()->route('admin.workers.index')->with('status', 'Worker deleted');
    }
}
