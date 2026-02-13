<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position; // ✅ Import Position
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index() {
        // ទាញយក Position មកជាមួយផង
        $employees = Employee::with('position')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create() {
        // ហៅ Position ទាំងអស់ទៅបង្ហាញក្នុង Form
        $positions = Position::all();
        return view('admin.employees.create', compact('positions'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'position_id' => 'required', // ត្រូវជ្រើសរើស Position
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable',
            'start_date' => 'required|date',
            'image' => 'nullable|image',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('employees', 'public');
        }

        Employee::create($data);
        return redirect()->route('employees.index')->with('success', 'Employee added successfully!');
    }

    public function edit(Employee $employee) {
        $positions = Position::all();
        return view('admin.employees.edit', compact('employee', 'positions'));
    }

    public function update(Request $request, Employee $employee) {
        $request->validate([
            'name' => 'required',
            'position_id' => 'required',
            'email' => 'required|email',
            'start_date' => 'required|date',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($employee->image) Storage::disk('public')->delete($employee->image);
            $data['image'] = $request->file('image')->store('employees', 'public');
        }

        $employee->update($data);
        return redirect()->route('employees.index')->with('success', 'Employee updated!');
    }

    public function destroy(Employee $employee) {
        if ($employee->image) Storage::disk('public')->delete($employee->image);
        $employee->delete();
        return back()->with('success', 'Employee deleted!');
    }
}