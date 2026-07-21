<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $currentMonthOrders = Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $lastMonthOrders = Order::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();
        $currentMonthCustomers = User::where('is_admin', false)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $lastMonthCustomers = User::where('is_admin', false)->whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        $stats = [
            'totalOrders' => Order::count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => User::where('is_admin', false)->count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'totalRevenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
            'orderGrowth' => $this->growthRate($currentMonthOrders, $lastMonthOrders),
            'customerGrowth' => $this->growthRate($currentMonthCustomers, $lastMonthCustomers),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    private function growthRate(int $current, int $previous): float
    {
        if ($previous === 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}