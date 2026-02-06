<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    
  public function index(Request $request)
{
    // Kuhaon ang keyword gikan sa search bar
    $search = $request->query('search');

    // PHP/Eloquent Logic: I-filter kung naay search, dayon i-paginate
    $employees = Employee::when($search, function($query, $search) {
        return $query->where('name', 'LIKE', "%{$search}%")
                     ->orWhere('position', 'LIKE', "%{$search}%");
    })
    ->paginate(5) // 5 ka employees kada page
    ->withQueryString();

    return view('employees.index', compact('employees', 'search'));
}
    
    public function create()
    {
    
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // I-validate ang data nga gi-input sa user
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees',
            'position' => 'required',
            'salary' => 'required|numeric',
        ]);

        // I-save sa database
        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        // Kasagaran gamiton ni para sa "View Details" page
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        // I-pakita ang form para sa pag-edit, dala ang data sa employee
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        // I-validate ang bag-ong data
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'position' => 'required',
            'salary' => 'required|numeric',
        ]);

        // I-update ang record sa database
        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        // I-delete ang employee
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}