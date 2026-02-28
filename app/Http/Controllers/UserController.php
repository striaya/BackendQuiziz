<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CompletedLesson;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * E1: Register to a Course
     * POST /api/courses/:course_slug/register
     */
    public function registerCourse(Request $request, $course_slug)
    {
        $course = Course::where('slug', $course_slug)->where('is_published', true)->first();
        if (!$course) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Resource not found',
            ], 404);
        }

        $user = $request->user();
        if (!($user instanceof \App\Models\User)) {
            return response()->json([
                'status' => 'insufficient_permissions',
                'message' => 'Access forbidden',
            ], 403);
        }

        // Check if already enrolled
        $existing = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'The user is already registered for this course',
            ], 400);
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User registered successful',
        ], 201);
    }

    /**
     * E2: Get User Progress
     * GET /api/users/progress
     */
    public function progress(Request $request)
    {
        $user = $request->user();

        $enrollments = Enrollment::where('user_id', $user->id)
            ->with('course')
            ->get();

        $completedLessonIds = CompletedLesson::where('user_id', $user->id)
            ->pluck('lesson_id')
            ->toArray();

        $progressData = $enrollments->map(function ($enrollment) use ($completedLessonIds) {
            // Get all lessons for this course
            $course = $enrollment->course;
            $allLessonIds = [];
            foreach ($course->sets as $set) {
                foreach ($set->lessons as $lesson) {
                    $allLessonIds[] = $lesson->id;
                }
            }

            $completedLessons = \App\Models\Lesson::whereIn('id', array_intersect($completedLessonIds, $allLessonIds))
                ->orderBy('order')
                ->get(['id', 'name', 'order']);

            return [
                'course' => $enrollment->course,
                'completed_lessons' => $completedLessons,
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'User progress retrieved successfully',
            'data' => [
                'progress' => $progressData,
            ],
        ], 201);
    }
}
