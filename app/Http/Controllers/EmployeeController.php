<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->search($request->query('search'))
            ->unit($request->query('unit'))
            ->status($request->query('status'))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'units'     => Employee::UNITS,
            'statuses'  => Employee::STATUSES,
            'filters'   => $request->only(['search', 'unit', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'ranks'    => Employee::RANKS,
            'units'    => Employee::UNITS,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        Employee::create($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Personnel record created successfully.');
    }

    public function show(Employee $employee): View
    {
        return view('employees.show', ['employee' => $employee]);
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'ranks'    => Employee::RANKS,
            'units'    => Employee::UNITS,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Personnel record updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Personnel record deleted successfully.');
    }
}
