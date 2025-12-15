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
        $workers = User::where('role', 'technician')->orderBy('name')->paginate(15);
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
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'technician',
        ]);

        return redirect()->route('admin.workers.index')->with('status', 'Worker created');
    }

    public function destroy($id)
    {
        $worker = User::where('role', 'technician')->findOrFail($id);
        $worker->delete();
        return redirect()->route('admin.workers.index')->with('status', 'Worker deleted');
    }
}
