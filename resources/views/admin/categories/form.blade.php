@extends('layouts.admin')

@php($editing = $category->exists)

@section('title', $editing ? __('Edit category') : __('Add category'))

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Categories') }}</a>
    <div class="mt-4">@include('admin.partials.header', ['title' => $editing ? __('Edit category') : __('Add category')])</div>

    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="grid max-w-4xl items-start gap-6 lg:grid-cols-[1.5fr_1fr]">
        @csrf
        @if ($editing) @method('PUT') @endif
        @include('admin.partials.lang-tabs', ['fieldsView' => 'admin.categories.translation-fields'])
        <div class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <x-input name="slug" :label="__('URL slug')" :value="$category->slug" :hint="__('Empty = made from the Indonesian name.')" />
            <x-input name="icon" :label="__('Icon')" :value="$category->icon" :hint="__('Lucide icon name, e.g. sparkles, bot, brain.')" />
            <x-input name="sort_order" type="number" min="0" :label="__('Order')" :value="$category->sort_order ?? 0" />
            @include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Visible in store'), 'checked' => $category->is_active])
            <x-button type="submit" icon="check" class="w-full">{{ __('Save') }}</x-button>
        </div>
    </form>
@endsection
