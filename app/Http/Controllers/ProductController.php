<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const SORTS = ['popular', 'newest', 'price_asc', 'price_desc'];

    public function index(Request $request): View
    {
        $categories = Category::query()->active()->withTranslation()->get();
        $category = $categories->firstWhere('slug', $request->string('kategori')->value());
        $search = trim($request->string('q')->limit(80, '')->value());
        $sort = in_array($request->query('urut'), self::SORTS, true) ? $request->query('urut') : 'popular';

        $products = Product::query()
            ->active()
            ->withTranslation()
            ->with(['variants', 'category' => fn ($q) => $q->withTranslation()])
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($search !== '', fn ($q) => $q->whereHas('translations', fn ($t) => $t
                ->whereIn('locale', [app()->getLocale(), config('shop.content_fallback_locale')])
                ->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('short_description', 'like', "%{$search}%"))))
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('sold_count')->orderBy('sort_order'))
            ->when($sort === 'newest', fn ($q) => $q->latest('id'))
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price_usd'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('price_usd'))
            ->paginate(12)
            ->withQueryString();

        return view('pages.products.index', compact('categories', 'category', 'search', 'sort', 'products'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['translations', 'variants', 'category' => fn ($q) => $q->withTranslation()]);

        $related = Product::query()->active()->withTranslation()
            ->with(['variants', 'category' => fn ($q) => $q->withTranslation()])
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->orderByDesc('sold_count')
            ->limit(4)
            ->get();

        return view('pages.products.show', compact('product', 'related'));
    }
}
