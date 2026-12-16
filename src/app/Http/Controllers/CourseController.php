<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TimetableEntry;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('timetableEntries')
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function store(Course $course)
    {
        $duplicate = TimetableEntry::whereHas('course', function ($query) use ($course) {
            $query->where('day', $course->day)
                  ->where('period', $course->period);
        })->exists();

        if ($duplicate) {
            return back()->with('error', 'この曜日・時限にはすでに授業が登録されています。');
        }

        TimetableEntry::create([
            'course_id' => $course->id,
        ]);

        return redirect()->route('courses.index')
            ->with('success', '授業を登録しました。');
    }
}