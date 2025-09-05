<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Http\Requests\FeedbackRequest;

class FeedbackController extends Controller
{
    public function index() {

        return Feedback::all();

    }

    public function store(FeedbackRequest $request) {
        try {
            $feedback = Feedback::create([
                'user_id' => $request->user()->id,
                'category_id' => $request->category,
                'title' => $request->title,
                'description' => $request->description,
            ]);
            return response()->json([
                'success' => true,
                'data' => $feedback,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create feedback',
                'error' => $e->getMessage(),
            ], 500);
        }
        
    }

    public function show($id) {
        try {
            $feedback = Feedback::find($id);

            if (!$feedback) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $feedback,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve feedback',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
