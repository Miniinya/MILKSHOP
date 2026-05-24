<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $ordersQuery = Order::query()->where('payment_status', 'paid');

        if ($dateFrom) {
            $ordersQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $ordersQuery->whereDate('created_at', '<=', $dateTo);
        }

        $totalRevenue = (int) (clone $ordersQuery)->sum('total');
        $totalOrders = (int) (clone $ordersQuery)->count();

        $topProducts = OrderItem::query()
            ->select('product_name', DB::raw('SUM(quantity) as sold_qty'), DB::raw('SUM(line_total) as sold_amount'))
            ->whereHas('order', function ($query) use ($dateFrom, $dateTo) {
                $query->where('payment_status', 'paid');
                if ($dateFrom) {
                    $query->whereDate('created_at', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->whereDate('created_at', '<=', $dateTo);
                }
            })
            ->groupBy('product_name')
            ->orderByDesc('sold_qty')
            ->limit(10)
            ->get();

        $revenueByDay = Order::query()
            ->select(DB::raw('DATE(created_at) as order_date'), DB::raw('SUM(total) as revenue'))
            ->where('payment_status', 'paid')
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'))
            ->get();

        return view('admin.reports.index', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'topProducts' => $topProducts,
            'revenueByDay' => $revenueByDay,
        ]);
    }
}
