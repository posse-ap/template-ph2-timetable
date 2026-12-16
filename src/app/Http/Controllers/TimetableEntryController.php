<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::with('course')
            ->join('courses', 'timetable_entries.course_id', '=', 'courses.id')
            ->orderBy('courses.day')
            ->orderBy('courses.period')
            ->select('timetable_entries.*')
            ->get();

        return view('entries.index', compact('entries'));
    }

    public function create()
    {
        $courses = Course::orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
            ],
        ], [
            'course_id.exists' => '授業を一覧から選んでください。',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $duplicate = TimetableEntry::whereHas('course', function ($query) use ($course) {
            $query->where('day', $course->day)
                  ->where('period', $course->period);
        })->exists();

        if ($duplicate) {
            return back()
                ->withErrors(['course_id' => 'この曜日・時限にはすでに授業が登録されています。'])
                ->withInput();
        }

        TimetableEntry::create($validated);

        return redirect('/entries');
    }

    public function destroy(TimetableEntry $entry)
    {
        $entry->delete();

        return redirect('/entries');
    }
}
