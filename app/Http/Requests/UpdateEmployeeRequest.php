<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')->id;

        return [
            'serial_number' => ['required', 'string', 'max:50', Rule::unique('employees', 'serial_number')->ignore($employeeId)],
            'rank'          => ['required', 'string', Rule::in(array_keys(Employee::RANKS))],
            'first_name'    => ['required', 'string', 'max:100'],
            'middle_name'   => ['nullable', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'unit'          => ['required', 'string', Rule::in(Employee::UNITS)],
            'status'        => ['required', Rule::in(Employee::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'serial_number.unique' => 'This serial number is already in use.',
            'rank.in'              => 'Please select a valid rank.',
            'unit.in'              => 'Please select a valid unit.',
        ];
    }
}
