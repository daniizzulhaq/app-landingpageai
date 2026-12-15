@extends('layouts.admin')

@php($editing = $faq->exists)

@section('title', $editing ? __('Edit question') : __('Add question'))

@section('content')
    <a href="{{ route('admin.faqs.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('FAQ') }}</a>
    <div class="mt-4">@include('admin.partials.header', ['title' => $editing ? __('Edit question') : __('Add question')])</div>

    <form method="POST" action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="grid max-w-4xl items-start gap-6 lg:grid-cols-[1.5fr_1fr]">
        @csrf
        @if ($editing) @method('PUT') @endif
        @include('admin.partials.lang-tabs', ['fieldsView' => 'admin.faqs.translation-fields'])
        <div class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <x-input name="sort_order" type="number" min="0" :label="__('Order')" :value="$faq->sort_order ?? 0" />
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Visible in store'), 'checked' => $faq->is_active])
            <x-button type="submit" icon="check" class="w-full">{{ __('Save') }}</x-button>
        </div>
    </form>
@endsection
