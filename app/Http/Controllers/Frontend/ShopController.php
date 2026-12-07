<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ShopController extends Controller
{
    /**
     * Display storefront home page.
     */
    public function home()
    {
        $sliders = collect();
        $twoColumnBanners = [];
        $featuredProducts = collect();
        $newArrivals = collect();
        $bestSellers = collect();
        $trendingProducts = collect();
        $saleProducts = collect();
        $moreProducts = collect();

        return view('frontend.home', compact(
            'sliders',
            'twoColumnBanners',
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'trendingProducts',
            'saleProducts',
            'moreProducts'
        ));
    }

    /**
     * Display catalog / shop page.
     */
    public function index(Request $request)
    {
        $categories = collect();
        $attributes = collect();
        $brands = collect();

        // Paginated mock collection for shop template
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $items = collect();
        $products = new LengthAwarePaginator($items, $items->count(), 12, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        return view('frontend.shop', compact('categories', 'attributes', 'brands', 'products'));
    }

    /**
     * Show single product details.
     */
    public function show($slug)
    {
        $product = (object) [
            'id' => 1,
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
            'type' => 'simple',
            'regular_price' => 1299,
            'sale_price' => 999,
            'featured_image' => null,
            'gallery_images' => [],
            'description' => 'This is a sample product showcase description.',
            'category' => (object) ['name' => 'General'],
            'variations' => [],
            'sku' => 'SKU-' . strtoupper(substr(md5($slug), 0, 6)),
        ];

        return view('frontend.product.show', compact('product'));
    }

    /**
     * Display shopping cart.
     */
    public function cart()
    {
        return view('frontend.cart');
    }

    /**
     * Display checkout page.
     */
    public function checkout()
    {
        $coupons = collect();
        return view('frontend.checkout', compact('coupons'));
    }

    /**
     * Process checkout submission.
     */
    public function checkoutProcess(Request $request)
    {
        return redirect()->route('checkout.success')->with('success', 'Order simulated successfully!');
    }

    /**
     * Checkout success page.
     */
    public function checkoutSuccess()
    {
        $order = (object) [
            'id' => 1,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'total_amount' => 999,
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'created_at' => now(),
        ];

        return view('frontend.checkout_success', compact('order'));
    }

    /**
     * Track order form & result.
     */
    public function trackOrder(Request $request)
    {
        $order = null;
        if ($request->filled('order_number')) {
            $order = (object) [
                'order_number' => $request->input('order_number'),
                'created_at' => now()->subDays(2),
                'status' => 'in transit',
                'total_amount' => 1499,
                'payment_status' => 'paid',
                'tracking_number' => 'TRK-' . rand(100000, 999999),
                'courier_name' => 'BlueDart / Express',
                'tracking_url' => 'https://example.com/track',
            ];
        }

        return view('frontend.track-order', compact('order'));
    }

    /**
     * Static or custom page display.
     */
    public function showPage($slug)
    {
        $page = (object) [
            'title' => ucwords(str_replace('-', ' ', $slug)),
            'content' => '<p class="text-gray-600">Sample content for ' . e(ucwords(str_replace('-', ' ', $slug))) . '.</p>',
        ];

        return view('frontend.page.show', compact('page'));
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribe(Request $request)
    {
        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }

    /**
     * Switch application language.
     */
    public function switchLanguage($code)
    {
        session(['locale' => $code]);
        return back();
    }
}
