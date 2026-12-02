<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // Display employees
    public function index(Request $request)
    {
        $search = $request->search;

        $employees = Employee::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%");
            })
            ->orderBy('name')
            ->paginate(10);

        return view('employees.index', compact('employees', 'search'));
    }

    // Show create form
    public function create()
    {
        $departments = Department::all();

        return view('employees.create', compact('departments'));
    }

    // Store employee
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required',
            'dob' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:Female,Male,Other',
            'address' => 'required|string',
            //'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
       

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')
                ->store('employee-photos', 'public');
        }

        $employee = Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully');
    }

    // Show employee details
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    // Show edit form
    public function edit(Employee $employee)
    {
        $departments = Department::all();

        return view('employees.edit', compact('employee', 'departments'));
    }

    // Update employee
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employee->id),
            ],
            'phone' => 'required',
            'dob' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:Female,Male,Other',
            'address' => 'required|string',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {

            if ($employee->profile_photo) {
                Storage::disk('public')->delete($employee->profile_photo);
            }

            $validated['profile_photo'] = $request->file('profile_photo')
                ->store('employee-photos', 'public');
        }

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully');
    }

    // Delete employee
    public function destroy(Employee $employee)
    {
        if ($employee->profile_photo) {
            Storage::disk('public')->delete($employee->profile_photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully');
    }
}
