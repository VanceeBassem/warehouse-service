<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
        public function show($productId)
    {
        $stock = Stock::where('product_id', $productId)->first();
        if (!$stock) {
            return response()->json(['product_id' => (int)$productId, 'quantity' => 0]);
        }
        return response()->json($stock);
    }

    public function adjust(Request $request, $productId)
    {
        $request->validate(['quantity' => 'required|integer']);

        return DB::transaction(function () use ($productId, $request) {
            $stock = Stock::where('product_id', $productId)->lockForUpdate()->first();
            if (!$stock) {
                $stock = Stock::create(['product_id' => $productId, 'quantity' => 0]);
            }

            $stock->quantity += (int)$request->quantity;

            if ($stock->quantity < 0) {
                return response()->json(['message' => 'stock would be negative'], 422);
            }

            $stock->save();

            return response()->json($stock);
        });
    }

    // POST /api/reserve
    // body: { items: [ {product_id, quantity}, ... ] }
    // This atomically checks and deducts stock. Called by Orders Service.
    public function reserve(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);
        $items = $data['items'];

        return DB::transaction(function () use ($items) {
            $productIds = collect($items)->pluck('product_id')->unique()->all();

            // lock rows
            $stocks = Stock::whereIn('product_id', $productIds)->lockForUpdate()->get()->keyBy('product_id');

            // check availability
            foreach ($items as $it) {
                $pid = $it['product_id'];
                $qty = (int)$it['quantity'];
                $s = $stocks[$pid] ?? null;

                if (!$s || $s->quantity < $qty) {
                    return response()->json(['message' => "Insufficient stock for product {$pid}"], 422);
                }
            }

            // deduct
            foreach ($items as $it) {
                $pid = $it['product_id'];
                $qty = (int)$it['quantity'];
                $stock = $stocks[$pid];
                $stock->quantity -= $qty;
                $stock->save();
            }

            return response()->json(['message' => 'reserved']);
        });
    }

    // POST /api/release
    // body: { items: [ {product_id, quantity}, ... ] }
    public function release(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $items = $data['items'];

        return DB::transaction(function () use ($items) {
            $productIds = collect($items)->pluck('product_id')->unique()->all();
            $stocks = Stock::whereIn('product_id', $productIds)->lockForUpdate()->get()->keyBy('product_id');

            foreach ($items as $it) {
                $pid = $it['product_id'];
                $qty = (int)$it['quantity'];

                $stock = $stocks[$pid] ?? null;
                if (!$stock) {
                    // create a stock row if missing
                    $stock = Stock::create(['product_id' => $pid, 'quantity' => 0]);
                }
                $stock->quantity += $qty;
                $stock->save();
            }

            return response()->json(['message' => 'released']);
        });
    }

    // Optional: list all stocks (admin)
    public function index()
    {
        return Stock::paginate(50);
    }

}
