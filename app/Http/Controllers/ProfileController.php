<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        $stats = [
            'products_count' => $user->products()->count(),
            'average_price' => $user->products()->avg('price_amount') ?? 0,
            'price_range_min' => $user->products()->min('price_amount') ?? 0,
            'price_range_max' => $user->products()->max('price_amount') ?? 0,
            // 'bookings_count' => $user->bookings()->count(), // Placeholder if bookings exist
        ];

        return response()->json([
            'user' => $user,
            'stats' => $stats
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048', 
        ]);

        $user->update($request->only(['phone', 'company', 'address', 'bio']));

        if ($request->hasFile('avatar')) {
             if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
            $user->save();
        }

        return response()->json(['success' => true, 'message' => 'Profile updated successfully!', 'avatar_url' => asset('storage/' . $user->avatar)]);
    }
}
