@extends('layouts.admin')

@php($editing = $testimonial->exists)

@section('title', $editing ? __('Edit review') : __('Add review'))

@section('content')
    <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Reviews') }}</a>
    <div class="mt-4">@include('admin.partials.header', ['title' => $editing ? __('Edit review') : __('Add review')])</div>

    <form method="POST" action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="max-w-2xl space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="name" :label="__('Name')" :value="$testimonial->name" required maxlength="60" />
            <x-input name="product_name" :label="__('Product')" :value="$testimonial->product_name" optional maxlength="120" />
            <x-input name="rating" as="select" :label="__('Rating')">
                @for ($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" @selected((int) old('rating', $testimonial->rating) === $r)>{{ str_repeat('★', $r) }} ({{ $r }})</option>
                @endfor
            </x-input>
            <x-input name="locale" as="select" :label="__('Language')">
                @foreach (\App\Support\Locales::all() as $code => $loc)
                    <option value="{{ $code }}" @selected(old('locale', $testimonial->locale) === $code)>{{ $loc['name'] }}</option>
                @endforeach
            </x-input>
        </div>
        <x-input name="body" as="textarea" rows="5" :label="__('Review')" :value="$testimonial->body" required maxlength="1000" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="sort_order" type="number" min="0" :label="__('Order')" :value="$testimonial->sort_order ?? 0" />
            <div class="pt-6">@include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Visible in store'), 'checked' => $testimonial->is_active])</div>
        </div>
        <x-button type="submit" icon="check">{{ __('Save') }}</x-button>
    </form>
@endsection
