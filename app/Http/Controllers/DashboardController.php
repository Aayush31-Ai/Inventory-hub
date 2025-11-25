<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        $low_threshold = 10;
        $high_threshold = 50;

        // Base Query (Filtering by logged-in user)
        $userProducts = Product::where('user_id', Auth::id());

        // --- 1. Line Chart Data (Monthly Products Added) ---

        $productsMonthly = (clone $userProducts)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $lineLabels = [];
        $lineData = [];
        for ($i = 1; $i <= 12; $i++) {
            $lineLabels[] = date('M', mktime(0, 0, 0, $i, 1));
            $lineData[] = $productsMonthly->get($i, 0);
        }

        // --- 2. Donut Chart Data (Stock Status Overview) ---

        $stockCounts = (clone $userProducts)
            ->select(
                DB::raw('SUM(CASE WHEN stock_quantity <= ' . $low_threshold . ' THEN 1 ELSE 0 END) AS low_stock'),
                DB::raw('SUM(CASE WHEN stock_quantity > ' . $low_threshold . ' AND stock_quantity <= ' . $high_threshold . ' THEN 1 ELSE 0 END) AS medium_stock'),
                DB::raw('SUM(CASE WHEN stock_quantity > ' . $high_threshold . ' THEN 1 ELSE 0 END) AS high_stock')
            )
            ->first();

        $donutLabels = ['Low Stock', 'Medium', 'High'];
        $donutData = [
            $stockCounts->low_stock,
            $stockCounts->medium_stock,
            $stockCounts->high_stock,
        ];

        // --- 3. Recent Products Data (Top 5) ---

        $recentProducts = (clone $userProducts)
        ->with('category')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

// total products and Categories
$totalProducts = $userProducts->count();
$totalCategories = $userProducts
->distinct('category_id')
->count('category_id');
$totalLowStock =$stockCounts->low_stock;

        // --- 4. Final View Me Bhejna ---
        return view('dashboard', compact(
            'lineLabels',
            'lineData',
            'donutLabels',
            'donutData',
            'recentProducts',
            'totalProducts',
            'totalCategories',
            'totalLowStock'
        ));
    }
}
