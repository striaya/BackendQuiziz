<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSet;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SetController extends Controller
{
    /**
     * C1: Add Set
     * POST /api/courses/{course}/sets
     */
    public function store(Request $request, $course_slug)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $course = Course::where('slug', $course_slug)->first();
        if (!$course) {
            return $this->notFoundResponse();
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        // Auto-increment order
        $maxOrder = CourseSet::where('course_id', $course->id)->max('order');
        $order = ($maxOrder !== null) ? $maxOrder + 1 : 0;

        $set = CourseSet::create([
            'course_id' => $course->id,
            'name' => $validated['name'],
            'order' => $order,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Set successfully added',
            'data' => [
                'name' => $set->name,
                'order' => $set->order,
                'id' => $set->id,
            ],
        ], 201);
    }

    /**
     * C2: Delete Set
     * DELETE /api/courses/{course}/sets/:set_id
     */
    public function destroy(Request $request, $course_slug, $set_id)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $course = Course::where('slug', $course_slug)->first();
        if (!$course) {
            return $this->notFoundResponse();
        }

        $set = CourseSet::where('id', $set_id)->where('course_id', $course->id)->first();
        if (!$set) {
            return $this->notFoundResponse();
        }

        $set->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Set successfully deleted',
        ], 200);
    }

    private function isAdmin(Request $request): bool
    {
        return $request->user() instanceof \App\Models\Administrator;
    }

    private function forbiddenResponse()
    {
        return response()->json([
            'status' => 'insufficient_permissions',
            'message' => 'Access forbidden',
        ], 403);
    }

    private function notFoundResponse()
    {
        return response()->json([
            'status' => 'not_found',
            'message' => 'Resource not found',
        ], 404);
    }
}
