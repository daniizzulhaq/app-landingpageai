<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    use SyncsTranslations;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.products.index', [
            'search' => $search,
            'products' => Product::query()
                ->withTranslation()
                ->with(['variants', 'category' => fn ($q) => $q->withTranslation()])
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('slug', 'like', "%{$search}%")
                    ->orWhereHas('translations', fn ($t) => $t->where('name', 'like', "%{$search}%"))))
                ->orderBy('sort_order')->latest('id')
                ->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        $product = new Product(['cover_style' => 'claude', 'is_active' => true]);
        $product->setRelation('translations', collect())->setRelation('variants', collect());

        return $this->form($product);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = DB::transaction(fn () => $this->save(new Product, $request));

        return redirect()->route('admin.products.edit', $product)->with('toast', __('Product saved.'));
    }

    public function edit(Product $product): View
    {
        return $this->form($product->load('translations', 'variants'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(fn () => $this->save($product, $request));

        return back()->with('toast', __('Product saved.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ([$product->image, ...($product->gallery ?? [])] as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('toast', __('Product deleted.'));
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('sort_order')->withTranslation()->get(),
        ]);
    }

    private function save(Product $product, ProductRequest $request): Product
    {
        $data = $request->safe()->only(['category_id', 'slug', 'price_usd', 'stock', 'badge', 'cover_style', 'is_active', 'is_featured']);
        $data['sort_order'] = (int) $request->validated('sort_order');

        if (($request->boolean('remove_image') || $request->hasFile('image')) && $product->image) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = null;
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->fill($data)->save();

        $this->syncTranslations($product, $request->validated('translations'), ['name', 'short_description', 'description', 'terms', 'faq'], 'name');

        // Variants: update the ones kept, create new ones, delete the rest.
        $keep = [];
        foreach ($request->validated('variants', []) as $i => $v) {
            $attributes = [
                'name' => array_filter($v['name'] ?? [], 'filled'),
                'price_usd' => $v['price_usd'],
                'stock' => $v['stock'] ?? null,
                'sort_order' => $i,
            ];
            $variant = filled($v['id'] ?? null) ? $product->variants()->find($v['id']) : null;
            if ($variant) {
                $variant->update($attributes);
            } else {
                $variant = $product->variants()->create($attributes);
            }
            $keep[] = $variant->id;
        }
        $product->variants()->whereNotIn('id', $keep)->delete();

        return $product;
    }
}
