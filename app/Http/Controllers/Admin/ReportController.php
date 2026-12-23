<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $paidOrders = Order::query()->where('payment_status', 'paid');
        $this->applyDateFilters($paidOrders, $validated);
        $summary = (clone $paidOrders)
            ->selectRaw('COUNT(*) as order_count, COALESCE(SUM(total), 0) as revenue, COALESCE(SUM(discount_total), 0) as discounts')
            ->first();

        $orders = (clone $paidOrders)
            ->with(['user', 'sellerOrders.store'])
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $storeSales = DB::table('seller_orders')
            ->join('orders', 'orders.id', '=', 'seller_orders.order_id')
            ->leftJoin('stores', 'stores.id', '=', 'seller_orders.store_id')
            ->where('orders.payment_status', 'paid');
        $this->applyDateFilters($storeSales, $validated, 'orders.created_at');
        $storeSales = $storeSales
            ->selectRaw('seller_orders.store_id, COALESCE(stores.name, ?) as store_name, COUNT(*) as order_count, SUM(seller_orders.subtotal) as gross_sales', ['RumaHome'])
            ->groupBy('seller_orders.store_id', 'stores.name')
            ->orderByDesc('gross_sales')
            ->get();

        return view('admin.reports.index', [
            'orders' => $orders,
            'summary' => $summary,
            'storeSales' => $storeSales,
            'filters' => $validated,
        ]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $filters
     */
    private function applyDateFilters(EloquentBuilder|QueryBuilder $query, array $filters, string $column = 'created_at'): void
    {
        if (! empty($filters['from'])) {
            $query->whereDate($column, '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate($column, '<=', $filters['to']);
        }
    }
}
