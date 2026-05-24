<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Perfume::count();
        $ordersCount = Order::count();
        $usersCount = User::count();
        $totalSales = Order::where('status', 'completed')->sum('total_amount');
        $recentOrders = Order::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'productsCount', 'ordersCount', 'usersCount', 'totalSales', 'recentOrders'
        ));
    }
}
