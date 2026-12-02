<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount('employees')
            ->orderBy('name')
            ->paginate(10);

        return view('departments.index', ['departments' => $departments]);
    }

    public function create(): View
    {
        return view('departments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('status', 'Department created.');
    }

    public function show(Department $department): View
    {
        return view('departments.show', ['department' => $department]);
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', ['department' => $department]);
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department)],
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('status', 'Department updated.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($department->employees()->exists()) {
            return back()->withErrors([
                'department' => 'This department cannot be deleted while employees are assigned to it.',
            ]);
        }

        $department->delete();

        return redirect()->route('departments.index')->with('status', 'Department deleted.');
    }
}
