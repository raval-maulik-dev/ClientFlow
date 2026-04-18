<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $monthFormat = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', purchased_at)"
            : 'DATE_FORMAT(purchased_at, "%Y-%m")';

        $monthlyRevenue = Purchase::completed()
            ->selectRaw("{$monthFormat} as month, SUM(total_amount) as revenue")
            ->where('purchased_at', '>=', now()->subYear())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topCustomers = Customer::withSum(
            ['purchases as total_spent' => fn ($q) => $q->completed()],
            'total_amount'
        )
            ->withCount('purchases')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        $topProducts = PurchaseItem::selectRaw('product_id, SUM(quantity) as units_sold, SUM(subtotal) as revenue')
            ->whereHas('purchase', fn ($q) => $q->completed())
            ->with('product:id,name')
            ->groupBy('product_id')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $statusBreakdown = Purchase::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $totalPurchases = $statusBreakdown->sum();

        return view('reports.index', compact(
            'monthlyRevenue',
            'topCustomers',
            'topProducts',
            'statusBreakdown',
            'totalPurchases',
        ));
    }
}
