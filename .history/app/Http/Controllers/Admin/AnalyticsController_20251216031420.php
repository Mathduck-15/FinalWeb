<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use App\Models\ServiceReport;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function dashboards() {
        $workers = Worker::with('worker')->get();
        return view('dashboard', compact('workers'));
    }

    public function dashboard(Request $request)
    {
        // Date range filtering
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now()->endOfMonth();




        // Basic statistics
        $stats = [
            'total_users' => User::count(),
            'total_appointments' => Appointment::whereBetween('created_at', [$startDate, $endDate])->count(),
            'completed_appointments' => Appointment::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'Completed')->count(),
            'pending_appointments' => Appointment::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'Assigned')->count(),
            'total_revenue' => ServiceReport::whereBetween('created_at', [$startDate, $endDate])
                ->sum('cost'),
            'average_rating' => ServiceReport::whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('rating')
                ->avg('rating') ?? 0,
        ];

        // Revenue trend data (last 12 months)
        $revenueChart = $this->getRevenueTrendData();
        
        // Service type distribution
        $serviceTypeChart = $this->getServiceTypeDistribution($startDate, $endDate);
        
        // Worker performance data
        $workerPerformance = $this->getWorkerPerformance($startDate, $endDate);
        
        // Recent appointments
        $recentAppointments = Appointment::with(['customer', 'technician', 'serviceType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Appointments by status
        $statusData = $this->getAppointmentStatusData($startDate, $endDate);
        
        // Monthly appointment trends
        $monthlyAppointments = $this->getMonthlyAppointmentsData();



        return view('admin.analytics.dashboard', compact(
            'stats', 
            'revenueChart', 
            'serviceTypeChart', 
            'workerPerformance', 
            'recentAppointments',
            'statusData',
            'monthlyAppointments',
            'startDate',
            'endDate'
        ));
    }

    public function workers(Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now()->endOfMonth();

        $workers = User::where('role', 'technician')->get()->map(function ($worker) use ($startDate, $endDate) {
            $appointments = Appointment::where('assigned_technician_id', $worker->id)
                ->whereBetween('created_at', [$startDate, $endDate]);
            

            $completedJobs = (clone $appointments)->where('status', 'Completed')->count();
            $totalJobs = $appointments->count();
            $completionRate = $totalJobs > 0 ? round(($completedJobs / $totalJobs) * 100, 1) : 0;
            $totalRevenue = ServiceReport::where('technician_id', $worker->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('cost');
            $averageRating = ServiceReport::where('technician_id', $worker->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->avg('rating') ?? 0;

            return [
                'worker' => $worker,
                'total_jobs' => $totalJobs,
                'completed_jobs' => $completedJobs,
                'completion_rate' => $completionRate,
                'total_revenue' => $totalRevenue,
                'average_rating' => round($averageRating, 1),
                'pending_jobs' => $totalJobs - $completedJobs,
            ];
        })->sortByDesc('total_revenue')->values();


        return view('admin.analytics.workers_fixed_clean', compact('workers', 'startDate', 'endDate'));
    }

    private function getRevenueTrendData()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenue = ServiceReport::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('cost');
            
            $data['labels'][] = $month->format('M Y');
            $data['data'][] = $revenue;
        }
        return $data;
    }

    private function getServiceTypeDistribution($startDate, $endDate)
    {
        $serviceTypes = ServiceType::withCount(['appointments' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])->get();

        $data['labels'] = $serviceTypes->pluck('name')->toArray();
        $data['data'] = $serviceTypes->pluck('appointments_count')->toArray();
        return $data;
    }

    private function getWorkerPerformance($startDate, $endDate)
    {
        return User::where('role', 'technician')
            ->withCount(['assignedAppointments' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])

            ->withCount(['assignedAppointments as completed_count' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'Completed');
            }])
            ->get()
            ->map(function ($worker) {
                $total = $worker->assigned_appointments_count;
                $completed = $worker->completed_count;
                $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
                
                return [
                    'name' => $worker->name,
                    'total_jobs' => $total,
                    'completed_jobs' => $completed,
                    'completion_rate' => $completionRate
                ];
            })
            ->sortByDesc('completed_jobs')
            ->take(5);
    }


    private function getAppointmentStatusData($startDate, $endDate)
    {
        $statuses = ['Assigned', 'In Progress', 'Completed'];
        $data = [];
        
        foreach ($statuses as $status) {
            $count = Appointment::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', $status)
                ->count();
            $data[] = [
                'status' => $status,
                'count' => $count,
                'color' => $this->getStatusColor(strtolower(str_replace(' ', '_', $status)))
            ];
        }
        
        return $data;
    }

    private function getMonthlyAppointmentsData()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $appointments = Appointment::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            
            $data['labels'][] = $month->format('M');
            $data['data'][] = $appointments;
        }
        return $data;
    }

    private function getStatusColor($status)
    {
        $colors = [
            'pending' => '#f59e0b',
            'confirmed' => '#3b82f6',
            'in_progress' => '#8b5cf6',
            'completed' => '#10b981',
            'cancelled' => '#ef4444'
        ];
        return $colors[$status] ?? '#6b7280';
    }
}
