<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Slot;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Show all enrollments
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'class', 'subject', 'slot'])->get();
        return view('enrollments.index', compact('enrollments'));
    }

    // Show form to create enrollment
    public function create()
    {
        $students = User::all();
        $classes = ClassModel::all();
        $subjects = Subject::all();
        $slots = Slot::all();

        return view('enrollments.create', compact('students', 'classes', 'subjects', 'slots'));
    }

    // Store enrollment
  public function store(Request $request)
{
    $validatedData = $request->validate([
        'student_id' => 'required|exists:users,id',
        'class_id'   => 'required|exists:classes,id',
        'subject_id' => 'required|exists:subjects,id',
        'slot_id'    => 'required|exists:slots,id',
    ]);

    Enrollment::create($validatedData);

    if ($request->ajax()) {
        return response()->json(['message' => 'Enrollment added successfully!']);
    }

    return redirect()->route('enrollments.index')->with('success', 'Enrollment added successfully!');
}

    // Show edit form
    public function edit(Enrollment $enrollment)
    {
        $students = User::all();
        $classes = ClassModel::all();
        $subjects = Subject::all();
        $slots = Slot::all();

        return view('enrollments.edit', compact('enrollment', 'students', 'classes', 'subjects', 'slots'));
    }

    // Update enrollment
    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'slot_id'    => 'required|exists:slots,id',
        ]);

        $enrollment->update([
            'student_id' => $request->student_id,
            'class_id'   => $request->class_id,
            'subject_id' => $request->subject_id,
            'slot_id'    => $request->slot_id,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully!');
    }

    // Delete enrollment
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted successfully!');
    }
}
