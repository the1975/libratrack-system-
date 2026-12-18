<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('nim', 'like', $like)
                        ->orWhere('rfid_uid', 'like', $like)
                        ->orWhere('study_program', 'like', $like);
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'search' => $search,
            'status' => in_array($status, ['all', 'active', 'inactive'], true) ? $status : 'all',
        ]);
    }

    public function create(): View
    {
        return view('students.create', [
            'student' => new Student(['is_active' => true]),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Data mahasiswa {$student->name} berhasil ditambahkan.");
    }

    public function show(Student $student): View
    {
        $visits = $student->visits()
            ->with('device')
            ->orderByDesc('visited_at')
            ->paginate(10);

        $totalVisits = $student->visits()->count();
        $lastVisit = $student->visits()->orderByDesc('visited_at')->first();

        return view('students.show', [
            'student' => $student,
            'visits' => $visits,
            'totalVisits' => $totalVisits,
            'lastVisit' => $lastVisit,
        ]);
    }

    public function edit(Student $student): View
    {
        return view('students.edit', [
            'student' => $student,
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Data mahasiswa {$student->name} berhasil diperbarui.");
    }

    public function toggleStatus(Student $student): RedirectResponse
    {
        $student->update([
            'is_active' => ! $student->is_active,
        ]);

        $label = $student->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Kartu mahasiswa {$student->name} berhasil {$label}.");
    }
}
