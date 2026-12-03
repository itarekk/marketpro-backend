<?php

namespace App\Http\Controllers;

use App\Models\PriceAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PriceAlertController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $favorites = \App\Models\Favorite::where('user_id', $userId)
                        ->with(['commodity.prices' => function($q) {
                             $q->latest('date');
                        }, 'commodity.priceAlert' => function($q) use ($userId) {
                             $q->where('user_id', $userId);
                        }])
                        ->get()
                        ->map(function($fav) {
                            $product = $fav->commodity;
                            if (!$product) return null;
                            $latestPrice = $product->prices->first();
                            return [
                                'commodity_id' => $product->commodity_id,
                                'commodity_name' => $product->commodity_name,
                                'image' => $product->image,
                                'current_price' => $latestPrice ? $latestPrice->price : 0,
                                'target_price' => $product->priceAlert ? $product->priceAlert->target_price : null,
                                'alert_id' => $product->priceAlert ? $product->priceAlert->id : null,
                            ];
                        })
                        ->filter()
                        ->values();

        return response()->json($favorites);
    }

    public function store(Request $request)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,commodity_id',
            'target_price' => 'required|numeric|min:0',
        ]);

        $alert = PriceAlert::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'commodity_id' => $request->commodity_id,
            ],
            ['target_price' => $request->target_price]
        );

        return response()->json(['success' => true, 'message' => 'Price alert set successfully!', 'alert' => $alert]);
    }

    public function destroy($id)
    {
        $alert = PriceAlert::where('user_id', Auth::id())->findOrFail($id);
        $alert->delete();

        return response()->json(['success' => true, 'message' => 'Price alert removed.']);
    }
}
