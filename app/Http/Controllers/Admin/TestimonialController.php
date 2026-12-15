<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::query()->orderBy('sort_order')->latest('id')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['rating' => 5, 'locale' => 'id', 'is_active' => true])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Testimonial::query()->create([...$request->validated(), 'sort_order' => (int) $request->validated('sort_order')]);

        return redirect()->route('admin.testimonials.index')->with('toast', __('Review saved.'));
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update([...$request->validated(), 'sort_order' => (int) $request->validated('sort_order')]);

        return redirect()->route('admin.testimonials.index')->with('toast', __('Review saved.'));
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('toast', __('Review deleted.'));
    }
}
