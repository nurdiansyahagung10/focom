<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = User::query()
            ->where('role', UserRole::Customer)
            ->count();

        $totalProducts = Product::query()->active()->count();
        $totalOrders = Order::query()->count();
        $totalRevenue = (int) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');
        $totalReviews = Review::query()->count();

        // Monthly sales & order trends for the last 6 months (DB-driver agnostic for both MySQL & SQLite)
        $startMonth = now()->startOfMonth()->subMonths(5);
        $recentOrdersForChart = Order::query()
            ->where('placed_at', '>=', $startMonth)
            ->get(['placed_at', 'total', 'status']);

        $monthlyLabels = [];
        $monthlyRevenue = [];
        $monthlyOrderCounts = [];

        for ($i = 0; $i < 6; $i++) {
            /** @var Carbon $month */
            $month = $startMonth->copy()->addMonths($i);
            $monthKey = $month->format('Y-m');
            $monthlyLabels[] = $month->format('M Y');

            $monthOrders = $recentOrdersForChart->filter(
                fn (Order $order): bool => $order->placed_at?->format('Y-m') === $monthKey
            );

            $monthlyOrderCounts[] = $monthOrders->count();
            $monthlyRevenue[] = (int) $monthOrders
                ->filter(fn (Order $order): bool => $order->status !== OrderStatus::Cancelled)
                ->sum('total');
        }

        $bestSellingProducts = Product::query()
            ->with(['category', 'images'])
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get();

        $recentTransactions = Order::query()
            ->with(['user', 'payment'])
            ->latest('placed_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'kpis' => [
                'revenue' => $totalRevenue,
                'orders' => $totalOrders,
                'customers' => $totalCustomers,
                'products' => $totalProducts,
                'reviews' => $totalReviews,
            ],
            'chartData' => [
                'labels' => $monthlyLabels,
                'revenue' => $monthlyRevenue,
                'orders' => $monthlyOrderCounts,
            ],
            'bestSellingProducts' => $bestSellingProducts,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
