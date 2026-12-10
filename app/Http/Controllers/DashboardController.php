<?php

namespace App\Http\Controllers;

use App\Models\Grn;
use App\Models\LowStockNotification;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $todaySalesTotal = (float) Sale::query()
            ->where('status', Sale::STATUS_COMPLETED)
            ->whereDate('sold_at', today())
            ->sum('grand_total');

        $todaySalesCount = Sale::query()
            ->where('status', Sale::STATUS_COMPLETED)
            ->whereDate('sold_at', today())
            ->count();

        $activeLowStockCount = LowStockNotification::query()->active()->count();

        $sentPurchaseOrdersCount = PurchaseOrder::query()
            ->where('status', PurchaseOrder::STATUS_DIKIRIM)
            ->count();

        $unsettledConsignmentPayable = (float) SaleItem::query()
            ->where('ownership_type', Product::OWNERSHIP_TITIPAN)
            ->where('is_consignment_settled', false)
            ->whereHas('sale', fn ($query) => $query->where('status', Sale::STATUS_COMPLETED))
            ->selectRaw('COALESCE(SUM((quantity - returned_quantity) * consignment_price), 0) as total')
            ->value('total');

        $latestGrns = Grn::query()
            ->with('vendor')
            ->latest('received_date')
            ->limit(5)
            ->get();

        $lowStockItems = LowStockNotification::query()
            ->active()
            ->with('product')
            ->latest('triggered_at')
            ->limit(5)
            ->get();

        $stats = [
            'today_sales_total' => $todaySalesTotal,
            'today_sales_count' => $todaySalesCount,
            'active_low_stock_count' => $activeLowStockCount,
            'sent_po_count' => $sentPurchaseOrdersCount,
            'unsettled_consignment_payable' => $unsettledConsignmentPayable,
            'active_users_count' => User::query()->where('is_active', true)->count(),
            'active_products_count' => Product::query()->active()->count(),
        ];

        return view('dashboard.index', [
            'user' => $request->user(),
            'stats' => $stats,
            'latestGrns' => $latestGrns,
            'lowStockItems' => $lowStockItems,
        ]);
    }
}

