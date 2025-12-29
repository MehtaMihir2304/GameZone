<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $productCount = Product::count();
        $orderCount = Order::count();

        $monthlyOrders = Order::selectRaw("COUNT(*) as count, MONTHNAME(created_at) as month, MONTH(created_at) as month_num")
            ->groupBy('month', 'month_num')
            ->orderBy('month_num')
            ->pluck('count', 'month')
            ->toArray();

        // This ensures chart always has 7 months
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July'];
        $orderData = [];

        foreach ($months as $month) {
            $orderData[] = $monthlyOrders[$month] ?? 0;
        }

        return view('admin.dashboard', compact(
            'productCount',
            'orderCount',
            'orderData',
            'months'
        ));
    }


}
