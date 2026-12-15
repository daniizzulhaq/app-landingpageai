<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use SyncsTranslations;

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withTranslation()->withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $category = new Category(['is_active' => true, 'icon' => 'sparkles']);
        $category->setRelation('translations', collect());

        return view('admin.categories.form', compact('category'));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        DB::transaction(fn () => $this->save(new Category, $request));

        return redirect()->route('admin.categories.index')->with('toast', __('Category saved.'));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category->load('translations')]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        DB::transaction(fn () => $this->save($category, $request));

        return redirect()->route('admin.categories.index')->with('toast', __('Category saved.'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('toast', __('Category deleted.'));
    }

    private function save(Category $category, CategoryRequest $request): void
    {
        $category->fill([
            ...$request->safe()->only(['slug', 'icon', 'is_active']),
            'sort_order' => (int) $request->validated('sort_order'),
        ])->save();

        $this->syncTranslations($category, $request->validated('translations'), ['name', 'description'], 'name');
    }
}
