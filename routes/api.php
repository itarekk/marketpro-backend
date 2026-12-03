<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::post('/ai-pricing', function (Request $request) {
    // Log the incoming payload
    Log::info('Incoming AI pricing webhook payload:', $request->all());

    $product_name = $request->input('product_name');
    $aiData = $request->input('ai_data');

    // Robust User Targeting
    $admin = \App\Models\User::where('email', env('AI_PRICING_NOTIFY_EMAIL'))->first();
    if (!$admin) {
        $admin = \App\Models\User::where('type', 'admin')->first();
    }
    if (!$admin) {
        $admin = \App\Models\User::first();
    }

    if ($admin) {
        Log::info('Target user found for notification:', [
            'user_id' => $admin->id,
            'email' => $admin->email,
            'type' => $admin->type
        ]);

        try {
            // Trigger the notification
            $admin->notify(new \App\Notifications\AIPricingNotification((string)$product_name, (string)$aiData));
            
            Log::info('Successfully stored AIPricingNotification in database for user ID:', ['user_id' => $admin->id]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Notification stored successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send AIPricingNotification:', [
                'user_id' => $admin->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to store notification'
            ], 500);
        }
    } else {
        Log::warning('No target user found to receive the notification.');
        return response()->json([
            'status' => 'error',
            'message' => 'No target user found'
        ], 404);
    }
});
