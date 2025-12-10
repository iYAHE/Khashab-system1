<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Customer;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('customer')->latest()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('projects.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required',
            'status' => 'required',
            'expected_delivery_date' => 'nullable|date',
            'estimated_budget' => 'nullable|numeric',
            'project_date' => 'nullable|date',
            'total_cost' => 'nullable|numeric',

        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $customers = Customer::all();
        return view('projects.edit', compact('project', 'customers'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required',
            'status' => 'required',
            'expected_delivery_date' => 'nullable|date',
            'estimated_budget' => 'nullable|numeric',
            'project_date' => 'nullable|date',
            'total_cost' => 'nullable|numeric',

        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
    public function inProduction()
    {
        $projects = Project::inProduction()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function completed()
    {
        $projects = Project::completed()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function awaitingPayment()
    {
        $projects = Project::awaitingPayment()->paginate(10);
        return view('projects.index', compact('projects'));
    }
}
