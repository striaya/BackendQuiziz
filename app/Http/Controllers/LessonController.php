<?php

namespace App\Http\Controllers;

use App\Models\CompletedLesson;
use App\Models\Lesson;
use App\Models\LessonContent;
use App\Models\Option;
use App\Models\CourseSet;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LessonController extends Controller
{
    /**
     * D1: Add Lesson
     * POST /api/lessons
     */
    public function store(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'set_id' => 'required|exists:wtid_academy_sets,id',
                'contents' => 'nullable|array',
                'contents.*.type' => 'required_with:contents|in:learn,quiz',
                'contents.*.content' => 'required_with:contents|string',
                'contents.*.options' => 'nullable|array',
                'contents.*.options.*.option_text' => 'required_with:contents.*.options|string',
                'contents.*.options.*.is_correct' => 'required_with:contents.*.options|boolean',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        // Auto-increment order
        $maxOrder = Lesson::where('set_id', $validated['set_id'])->max('order');
        $order = ($maxOrder !== null) ? $maxOrder + 1 : 0;

        $lesson = Lesson::create([
            'set_id' => $validated['set_id'],
            'name' => $validated['name'],
            'order' => $order,
        ]);

        // Create contents
        if (!empty($validated['contents'])) {
            foreach ($validated['contents'] as $index => $contentData) {
                $content = LessonContent::create([
                    'lesson_id' => $lesson->id,
                    'type' => $contentData['type'],
                    'content' => $contentData['content'],
                    'order' => $index,
                ]);

                // Create options for quiz type
                if ($contentData['type'] === 'quiz' && !empty($contentData['options'])) {
                    foreach ($contentData['options'] as $optionData) {
                        Option::create([
                            'lesson_content_id' => $content->id,
                            'option_text' => $optionData['option_text'],
                            'is_correct' => $optionData['is_correct'],
                        ]);
                    }
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Lesson successfully added',
            'data' => [
                'name' => $lesson->name,
                'order' => $lesson->order,
                'id' => $lesson->id,
            ],
        ], 201);
    }

    /**
     * D2: Delete Lesson
     * DELETE /api/lessons/:lesson_id
     */
    public function destroy(Request $request, $lesson_id)
    {
        if (!$this->isAdmin($request)) {
            return $this->forbiddenResponse();
        }

        $lesson = Lesson::find($lesson_id);
        if (!$lesson) {
            return $this->notFoundResponse();
        }

        $lesson->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Lesson successfully deleted',
        ], 200);
    }

    /**
     * D3: Check Answer
     * POST /api/lessons/:lesson_id/contents/:content_id/check
     */
    public function checkAnswer(Request $request, $lesson_id, $content_id)
    {
        $lesson = Lesson::find($lesson_id);
        if (!$lesson) {
            return $this->notFoundResponse();
        }

        $content = LessonContent::where('id', $content_id)
            ->where('lesson_id', $lesson_id)
            ->first();

        if (!$content) {
            return $this->notFoundResponse();
        }

        if ($content->type !== 'quiz') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only for quiz content',
            ], 400);
        }

        try {
            $validated = $request->validate([
                'option_id' => 'required|exists:wtid_academy_options,id',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        $option = Option::where('id', $validated['option_id'])
            ->where('lesson_content_id', $content_id)
            ->first();

        if (!$option) {
            return $this->notFoundResponse();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Check answer success',
            'data' => [
                'question' => $content->content,
                'user_answer' => $option->option_text,
                'is_correct' => (bool) $option->is_correct,
            ],
        ], 200);
    }

    /**
     * D4: Complete Lesson
     * PUT /api/lessons/:lesson_id/complete
     */
    public function complete(Request $request, $lesson_id)
    {
        $lesson = Lesson::find($lesson_id);
        if (!$lesson) {
            return $this->notFoundResponse();
        }

        $user = $request->user();
        if (!($user instanceof \App\Models\User)) {
            return $this->forbiddenResponse();
        }

        // Check if already completed
        $existing = CompletedLesson::where('user_id', $user->id)
            ->where('lesson_id', $lesson_id)
            ->first();

        if (!$existing) {
            CompletedLesson::create([
                'user_id' => $user->id,
                'lesson_id' => $lesson_id,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Lesson successfully completed',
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
