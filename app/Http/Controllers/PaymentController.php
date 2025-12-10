<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $projectId = $request->project_id;

        // Full project payments (for the main table when no project is filtered)
        $projectPayments = Payment::where('category', 'project_payment')
            ->with('project')
            ->latest()
            ->get();

        // Income for selected project
        $projectIncome = Payment::where('category', 'project_payment')
            ->where('type', 'received')
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->latest()
            ->get();

        // Expenses for selected project
        $projectExpenses = Payment::where('category', 'project_payment')
            ->where('type', 'project_expense')
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->latest()
            ->get();

        $businessExpenses = Payment::where('category', 'business_expense')
            ->latest()
            ->get();
        $totalIncome = $projectIncome->sum('amount');
        $totalExpenses = $projectExpenses->sum('amount');

        $project = $projectId ? Project::find($projectId) : null;

        $projectBudget = $project?->estimated_budget ?? 0;
        $projectTotalCost = $project?->total_cost ?? 0;

        // Outstanding balance = budget - income
        $outstanding = $projectBudget - $totalIncome;

        // Outstanding cost = total_cost - actual expenses
        $outstandingCost = $projectTotalCost - $totalExpenses;


        $projects = Project::all();
        return view('payments.index', compact(
            'projectPayments',
            'projectIncome',
            'projectExpenses',
            'businessExpenses',
            'projects',
            'projectId',
            'totalIncome',
            'totalExpenses',
            'projectBudget',
            'projectTotalCost',
            'outstanding',
            'outstandingCost'
        ));
    }






    public function create()
    {
        $projects = Project::all();
        return view('payments.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|in:project_payment,business_expense',
            'amount' => 'required|numeric|min:0',
            'type' => 'required',
            'payment_date' => 'nullable|date',
        ]);

        Payment::create([
            'category' => $request->category,
            'project_id' => $request->category === 'project_payment' ? $request->project_id : null,
            'amount' => $request->amount,
            'type' => $request->type,
            'method' => $request->method,
            'notes' => $request->notes,
            'payment_date' => $request->payment_date,
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully.');
    }
}
