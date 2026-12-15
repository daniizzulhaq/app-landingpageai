<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Services\StoreStats;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(StoreStats $stats): View
    {
        $productQuery = fn () => Product::query()->active()->withTranslation()
            ->with(['variants', 'category' => fn ($q) => $q->withTranslation()]);

        $bestSellers = $productQuery()->where('sold_count', '>', 0)->orderByDesc('sold_count')->limit(3)->get();
        if ($bestSellers->isEmpty()) {
            $bestSellers = $productQuery()->where('is_featured', true)->orderBy('sort_order')->limit(3)->get();
        }

        return view('pages.home', [
            'categories' => Category::query()->active()->withTranslation()
                ->withCount(['products' => fn ($q) => $q->active()])->get(),
            'products' => $productQuery()->orderByDesc('is_featured')->orderBy('sort_order')->latest('id')->limit(8)->get(),
            'bestSellers' => $bestSellers,
            'stats' => $stats->get(),
            'recentOrders' => Order::query()
                ->whereIn('status', OrderStatus::settled())
                ->with('items:id,order_id,product_id,product_name', 'items.product', 'items.product.translations')
                ->latest('paid_at')
                ->limit(6)
                ->get(['id', 'customer_name', 'paid_at']),
            'testimonials' => Testimonial::query()->where('is_active', true)->orderBy('sort_order')->latest('id')->limit(12)->get(),
            'faqs' => Faq::query()->active()->withTranslation()->limit(8)->get(),
            'settings' => Setting::allCached(),
        ]);
    }
}
