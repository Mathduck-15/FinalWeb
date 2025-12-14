<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceReport::with(['appointment.serviceType', 'technician'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('service_type')) {
            $query->whereHas('appointment.serviceType', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->service_type . '%');
            });
        }

        $reports = $query->paginate(15);
        return view('admin.reports.index', compact('reports'));
    }
}

