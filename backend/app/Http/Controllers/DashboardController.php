<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\AgentTimeTracking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const CACHE_TTL = 300; // 5 minutes cache

    public function index()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $this->getStats(),
                    'dailySales' => $this->getDailySales(),
                    'categorySales' => $this->getCategorySales(),
                    'topProducts' => $this->getTopProducts(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStats()
    {
        return Cache::remember('dashboard.stats', self::CACHE_TTL, function () {
            $today = Carbon::today();
            $weekAgo = Carbon::today()->subDays(7);

            $currentPeriodSales = Order::whereBetween('created_at', [$weekAgo, $today])
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $previousPeriodSales = Order::whereBetween('created_at', [
                    $weekAgo->copy()->subDays(7), 
                    $weekAgo
                ])
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $trend = $previousPeriodSales > 0 
                ? (($currentPeriodSales - $previousPeriodSales) / $previousPeriodSales) * 100 
                : 0;

            return [
                'totalSales' => $currentPeriodSales,
                'dailyOrders' => Order::whereDate('created_at', $today)->count(),
                'pendingOrders' => Order::whereIn('status', ['pending', 'preparing'])->count(),
                'activeAgents' => AgentTimeTracking::whereNull('check_out')->count(),
                'salesTrend' => [
                    'percentage' => round($trend, 1),
                    'trend' => $trend > 0 ? 'up' : ($trend < 0 ? 'down' : 'neutral')
                ]
            ];
        });
    }

    public function getDailySales()
    {
        return Cache::remember('dashboard.daily_sales', self::CACHE_TTL, function () {
            $sales = Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [
                    Carbon::now()->subDays(7)->startOfDay(),
                    Carbon::now()->endOfDay()
                ])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(total_amount) as amount'),
                    DB::raw('COUNT(*) as count')
                )
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            return [
                'daily' => $sales,
                'trend' => $this->calculateSalesTrend($sales)
            ];
        });
    }

    public function getCategorySales()
    {
        return Cache::remember('dashboard.category_sales', self::CACHE_TTL, function () {
            $categorySales = DB::table('orders')
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [
                    Carbon::now()->subDays(30)->startOfDay(),
                    Carbon::now()->endOfDay()
                ])
                ->select(
                    'categories.id',
                    'categories.name as category',
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as amount'),
                    DB::raw('COUNT(DISTINCT orders.id) as order_count')
                )
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('amount')
                ->get();

            $total = $categorySales->sum('amount');

            return $categorySales->map(function($item) use ($total) {
                return [
                    'category' => $item->category,
                    'amount' => round($item->amount, 2),
                    'percentage' => $total > 0 ? round(($item->amount / $total) * 100, 1) : 0,
                    'order_count' => $item->order_count
                ];
            });
        });
    }

    public function getTopProducts()
    {
        return Cache::remember('dashboard.top_products', self::CACHE_TTL, function () {
            return DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [
                    Carbon::now()->subDays(30)->startOfDay(),
                    Carbon::now()->endOfDay()
                ])
                ->select(
                    'products.id',
                    'products.name',
                    'products.price',
                    'categories.name as category',
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as totalSales'),
                    DB::raw('SUM(order_items.quantity) as quantity'),
                    DB::raw('COUNT(DISTINCT orders.id) as order_count')
                )
                ->groupBy('products.id', 'products.name', 'products.price', 'categories.name')
                ->orderByDesc('totalSales')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'category' => $item->category,
                        'price' => $item->price,
                        'totalSales' => round($item->totalSales, 2),
                        'quantity' => $item->quantity,
                        'order_count' => $item->order_count
                    ];
                });
        });
    }

    private function calculateSalesTrend($sales)
    {
        if ($sales->count() < 2) {
            return ['percentage' => 0, 'trend' => 'neutral'];
        }

        $latest = $sales->last()->amount;
        $previous = $sales[count($sales) - 2]->amount;

        $percentage = $previous > 0 ? (($latest - $previous) / $previous) * 100 : 0;

        return [
            'percentage' => round($percentage, 1),
            'trend' => $percentage > 0 ? 'up' : ($percentage < 0 ? 'down' : 'neutral')
        ];
    }
}