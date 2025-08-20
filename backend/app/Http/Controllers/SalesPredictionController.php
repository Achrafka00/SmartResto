<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SalesPrediction;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesPredictionController extends Controller
{
    public function getPredictions()
    {
        $predictions = SalesPrediction::with('product')
            ->where('prediction_date', '>=', Carbon::today())
            ->get();

        return response()->json($predictions);
    }

    public function generatePredictions()
    {
        // Simple moving average prediction
        $products = Product::all();
        $today = Carbon::today();

        foreach ($products as $product) {
            // Get last 30 days of sales
            $historicalSales = OrderItem::where('product_id', $product->id)
                ->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(quantity) as total_quantity')
                )
                ->groupBy('date')
                ->get();

            // Calculate average daily sales
            $avgDailySales = $historicalSales->avg('total_quantity') ?? 0;

            // Create prediction
            SalesPrediction::create([
                'product_id' => $product->id,
                'predicted_sales' => $avgDailySales,
                'confidence_score' => 0.7,
                'prediction_date' => $today
            ]);
        }

        return response()->json(['message' => 'Predictions generated successfully']);
    }
}