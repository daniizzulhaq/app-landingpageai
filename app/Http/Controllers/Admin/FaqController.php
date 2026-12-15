<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsTranslations;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FaqController extends Controller
{
    use SyncsTranslations;

    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Faq::query()->withTranslation()->orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        $faq = new Faq(['is_active' => true]);
        $faq->setRelation('translations', collect());

        return view('admin.faqs.form', compact('faq'));
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        DB::transaction(fn () => $this->save(new Faq, $request));

        return redirect()->route('admin.faqs.index')->with('toast', __('FAQ saved.'));
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', ['faq' => $faq->load('translations')]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        DB::transaction(fn () => $this->save($faq, $request));

        return redirect()->route('admin.faqs.index')->with('toast', __('FAQ saved.'));
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('toast', __('FAQ deleted.'));
    }

    private function save(Faq $faq, FaqRequest $request): void
    {
        $faq->fill(['is_active' => $request->validated('is_active'), 'sort_order' => (int) $request->validated('sort_order')])->save();

        // A translation without an answer is dropped instead of saved half-empty.
        $translations = collect($request->validated('translations'))
            ->map(fn ($t) => filled($t['answer'] ?? null) ? $t : ['question' => null])
            ->all();

        $this->syncTranslations($faq, $translations, ['question', 'answer'], 'question');
    }
}
