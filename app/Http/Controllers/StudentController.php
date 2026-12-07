<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Student List + Search + Filter + Sorting + Pagination
    public function index(Request $request)
    {
        $query = Student::query();

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Allow only selected sorting columns
        $allowedSorts = ['id', 'name', 'email', 'department'];

        $sort = in_array($request->sort, $allowedSorts)
            ? $request->sort
            : 'id';

        // $direction = $request->direction === 'asc'
        //     ? 'asc'
        //     : 'desc';

        $direction = $request->direction === 'desc'
            ? 'desc'
            : 'asc';

        // Pagination
        $students = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        // Dashboard statistics
        $totalStudents = Student::count();

        $totalDepartments = Student::distinct('department')
            ->count('department');

        $departments = Student::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('students.index', compact(
            'students',
            'totalStudents',
            'totalDepartments',
            'departments'
        ));
    }

    // Show Create Form
    public function create()
    {
        return view('students.create');
    }

    // Store Student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'department' => 'required|string|max:100'
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    // Show Single Student
    public function show($id)
    {
        $student = Student::findOrFail($id);

        return view('students.show', compact('student'));
    }

    // Show Edit Form
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    // Update Student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id)
            ],
            'department' => 'required|string|max:100'
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete Student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
