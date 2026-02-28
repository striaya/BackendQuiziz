<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    /**
     * B1: Add Course
     * POST /api/courses
     */
    public function store(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
                'slug' => 'required|string|unique:wtid_academy_courses,slug',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        $course = Course::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'slug' => $validated['slug'],
            'is_published' => false,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Course successfully added',
            'data' => [
                'name' => $course->name,
                'description' => $course->description,
                'slug' => $course->slug,
                'updated_at' => $course->updated_at,
                'created_at' => $course->created_at,
                'id' => $course->id,
            ],
        ], 201);
    }

    /**
     * B2: Edit Course
     * PUT /api/courses/:course_slug
     */
    public function update(Request $request, $course_slug)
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
                'description' => 'nullable|string',
                'is_published' => 'nullable|boolean',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        $course->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? $course->description,
            'is_published' => $validated['is_published'] ?? $course->is_published,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Course successfully updated',
            'data' => $course->fresh(),
        ], 200);
    }

    /**
     * B3: Delete Course
     * DELETE /api/courses/:course_slug
     */
    public function destroy(Request $request, $course_slug)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $course = Course::where('slug', $course_slug)->first();
        if (!$course) {
            return $this->notFoundResponse();
        }

        $course->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Course successfully deleted',
        ], 200);
    }

    /**
     * B4: Get All Published Courses
     * GET /api/courses
     */
    public function index(Request $request)
    {
        $courses = Course::where('is_published', true)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Courses retrieved successfully',
            'data' => [
                'courses' => $courses,
            ],
        ], 200);
    }

    /**
     * B5: Get Course Details
     * GET /api/courses/:course_slug
     */
    public function show(Request $request, $course_slug)
    {
        $course = Course::where('slug', $course_slug)->with([
            'sets' => function ($q) {
                $q->orderBy('order')->with([
                    'lessons' => function ($q2) {
                        $q2->orderBy('order')->with([
                            'contents' => function ($q3) {
                                $q3->orderBy('order')->with('options');
                            }
                        ]);
                    }
                ]);
            }
        ])->first();

        if (!$course) {
            return $this->notFoundResponse();
        }

        // Format response
        $setsData = $course->sets->map(function ($set) {
            return [
                'id' => $set->id,
                'name' => $set->name,
                'order' => $set->order,
                'lessons' => $set->lessons->map(function ($lesson) {
                    return [
                        'id' => $lesson->id,
                        'name' => $lesson->name,
                        'order' => $lesson->order,
                        'contents' => $lesson->contents->map(function ($content) {
                            $data = [
                                'id' => $content->id,
                                'type' => $content->type,
                                'content' => $content->content,
                                'order' => $content->order,
                            ];
                            if ($content->type === 'quiz') {
                                $data['options'] = $content->options->map(function ($opt) {
                                    return [
                                        'id' => $opt->id,
                                        'option_text' => $opt->option_text,
                                    ];
                                });
                            }
                            return $data;
                        }),
                    ];
                }),
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Course details retrieved successfully',
            'data' => array_merge($course->only(['id', 'name', 'slug', 'description', 'is_published', 'created_at', 'updated_at']), [
                'sets' => $setsData,
            ]),
        ], 200);
    }

    private function isAdmin(Request $request): bool
    {
        $tokenable = $request->user();
        return $tokenable instanceof \App\Models\Administrator;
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
