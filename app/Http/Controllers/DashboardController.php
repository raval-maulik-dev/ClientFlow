<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Product;
use App\Models\Purchase;

class DashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $overdueFollowUpsCount = FollowUp::overdue()->count();

        $attentionFollowUps = FollowUp::with('customer')
            ->where(function ($query) {
                $query->overdue()
                    ->orWhere(fn ($q) => $q->pending()->dueToday());
            })
            ->orderBy('due_at')
            ->limit(10)
            ->get();

        $recentPurchases = Purchase::with('customer')
            ->latest('purchased_at')
            ->limit(5)
            ->get();

        $recentCustomers = Customer::latest()->limit(5)->get();

        return view('dashboard', [
            'totalCustomers' => Customer::count(),
            'totalProducts' => Product::count(),
            'totalRevenue' => Purchase::completed()->sum('total_amount'),
            'followUpsDueToday' => FollowUp::pending()->dueToday()->count(),
            'overdueFollowUpsCount' => $overdueFollowUpsCount,
            'attentionFollowUps' => $attentionFollowUps,
            'recentPurchases' => $recentPurchases,
            'recentCustomers' => $recentCustomers,
        ]);
    }
}
