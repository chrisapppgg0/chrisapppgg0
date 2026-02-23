<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\VendorShop;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VendorController extends Controller
{
    /**
     * Display the vendor dashboard.
     */
    public function index(): View
    {
        // 1. Get the authenticated user's shop
        $vendorShop = VendorShop::where('user_id', Auth::id())->firstOrFail();
        $vendorId = (int) $vendorShop->id;

        // 2. Prepare data for the view
        $data = [
            'subtitle'      => 'Meu Painel',
            'shopName'      => $vendorShop->shop_name,
            'metrics'       => $this->getDashboardMetrics($vendorId),
            'lowStockItems' => $this->getLowStockProducts($vendorId),
            'recentOrders'  => $this->getRecentOrders($vendorId),
        ];
        // dd($data);
        return view('vendor.home', $data);
    }

    /**
     * Get the main metrics for the vendor dashboard.
     * Uses database-level aggregations for maximum performance.
     * * @param int $vendorId
     * @return array<string, mixed>
     */
    private function getDashboardMetrics(int $vendorId): array
    {
        // Total Revenue: Sum of 'total' where status is NOT pending or cancelled
        $totalRevenue = OrderItem::where('vendor_id', $vendorId)
            ->whereNotIn('item_status', ['pending', 'cancelled'])
            ->sum('total');

        // Quantity sale: Sum of 'quantity' where status in NOT pending or cancelled
        $totalQuantity = OrderItem::where('vendor_id', $vendorId)
            ->whereNotIn('item_status', ['pending', 'cancelled'])
            ->sum('quantity');

        // Pending Orders: Count of items with 'pending' status
        $pendingOrders = OrderItem::where('vendor_id', $vendorId)
            ->where('item_status', 'pending')
            ->count();

        // Active Products: Count of products with status = 1
        $activeProducts = Product::where('vendor_id', $vendorId)
            ->where('product_status', 1)
            ->count();

        // Active Coupons: Count of coupons with status = 1 and valid expiration date
        $activeCoupons = Coupon::where('vendor_id', $vendorId)
            ->where('coupon_status', 1)
            ->where('expiration_date', '>', now())
            ->count();

        return [
            'total_revenue'   => (float) $totalRevenue,
            'pending_orders'  => $pendingOrders,
            'active_products' => $activeProducts,
            'active_coupons'  => $activeCoupons,
            'total_quantity'  => $totalQuantity,
        ];
    }

    /**
     * Get products with low stock (<= 10 units).
     *
     * @param int $vendorId
     * @return Collection
     */
    private function getLowStockProducts(int $vendorId): Collection
    {
        // Considering 10 as the threshold for low stock alert
        return Product::where('vendor_id', $vendorId)
            ->where('product_status', 1) // Only active products
            ->where('product_quantity', '<=', 10)
            ->orderBy('product_quantity', 'asc')
            ->limit(5)
            ->get();
    }




    
    /**
     * Get the 5 most recent order items for the vendor.
     * Eager loads the main Order and the Product details.
     *
     * @param int $vendorId
     * @return Collection
     */
    private function getRecentOrders(int $vendorId): Collection
    {
        return OrderItem::with(['order', 'product'])
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }
}
