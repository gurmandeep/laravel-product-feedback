<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Http\Requests\FeedbackRequest;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request) {

        $perPage = $request->get('per_page', 10);
        $feedback = Feedback::with('user')->with('category')->latest()->paginate($perPage);
        return response()->json([
            'success' => true,
            'data' => $feedback->items(),
            'current_page' => $feedback->currentPage(),
            'last_page' => $feedback->lastPage(),
            'per_page' => $feedback->perPage(),
            'total' => $feedback->total(),
        ]);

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
                'message' => 'Feedback submitted successfully',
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
