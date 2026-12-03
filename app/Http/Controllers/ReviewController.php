<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        try {
            Log::info('Submitting review', ['user_id' => Auth::id(), 'product_id' => $id, 'data' => $request->all()]);

            $validated = $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000',
                'price_id' => 'nullable|exists:prices,price_id'
            ]);
            
            $priceId = $request->input('price_id');

            $review = Review::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'commodity_id' => $id,
                    'price_id' => $priceId,
                ],
                [
                    'rating' => $request->rating,
                    'comment' => $request->comment,
                ]
            );

            Log::info('Review saved', ['review_id' => $review->id]);

            if ($request->wantsJson()) {
                $review->load('user');
                return response()->json([
                    'success' => true, 
                    'message' => 'Review submitted successfully!',
                    'review' => $review
                ]);
            }

            return redirect()->back()->with('success', 'Review submitted successfully!');
        } catch (ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error saving review: ' . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Error submitting review.');
        }
    }
}
