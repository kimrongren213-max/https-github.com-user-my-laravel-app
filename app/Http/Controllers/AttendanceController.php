<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // 1. បង្ហាញតារាងវត្តមាន
    public function index()
    {
        // ទាញទិន្នន័យថ្មីៗមកមុន (Latest) និងភ្ជាប់ជាមួយឈ្មោះបុគ្គលិក
        $attendances = Attendance::with('employee')->latest('date')->paginate(10);
        return view('admin.attendances.index', compact('attendances'));
    }

    // 2. បង្ហាញទម្រង់បង្កើតវត្តមាន (Check In)
    public function create()
    {
        $employees = Employee::all();
        return view('admin.attendances.create', compact('employees'));
    }

    // 3. រក្សាទុកទិន្នន័យ (Store)
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'check_in' => 'nullable',
            'check_out' => 'nullable',
            'status' => 'required',
        ]);

        Attendance::create($request->all());

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully!');
    }

    // 4. បង្ហាញទម្រង់កែប្រែ (Edit)
    public function edit(Attendance $attendance)
    {
        $employees = Employee::all();
        return view('admin.attendances.edit', compact('attendance', 'employees'));
    }

    // 5. អាប់ដេតទិន្នន័យ (Update)
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'check_in' => 'nullable',
            'check_out' => 'nullable',
            'status' => 'required',
        ]);

        $attendance->update($request->all());

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully!');
    }

    // 6. លុបទិន្នន័យ (Delete)
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return back()->with('success', 'Attendance deleted successfully!');
    }
}   