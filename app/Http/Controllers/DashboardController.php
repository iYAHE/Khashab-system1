<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Quotation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalProjects = Project::count();
        $pendingProjects = Project::where('status', '!=', 'done')->count();

        $totalQuotations = Quotation::count();
        $acceptedQuotations = Quotation::where('status', 'accepted')->count();

        // Sales last 30 days
        $salesLast30 = Quotation::where('status', 'accepted')
            ->where('updated_at', '>=', Carbon::now()->subDays(30))
            ->sum('total');
        $salesData = [
            0,
            $salesLast30 * 0.33,
            $salesLast30 * 0.55,
            $salesLast30 * 0.75,
            $salesLast30
        ];

        // Lead sources chart
        $leadSources = Customer::selectRaw("COALESCE(source, 'Unknown') as source, COUNT(*) as total")
            ->groupBy('source')
            ->get();

        // Recent entries
        $latestProjects = Project::latest()->take(5)->get();
        $latestQuotations = Quotation::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCustomers',
            'totalProjects',
            'pendingProjects',
            'totalQuotations',
            'acceptedQuotations',
            'salesLast30',
            'salesData',
            'leadSources',
            'latestProjects',
            'latestQuotations'
        ));
    }
}
