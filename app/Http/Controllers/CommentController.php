<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Feedback;

class CommentController extends Controller
{
    public function index(Feedback $feedback) {
        return $feedback->comments;
    }

    public function store(CommentRequest $request, Feedback $feedback) {
        try {
            $comment = $feedback->comments()->create([
                'user_id' => $request->user()->id,
                'comment' => $request->comment,
            ]);
            return response()->json([
                'success' => true,
                'data' => $comment,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment',
                'error' => $e->getMessage(),
            ], 500);
        }


    }
}
