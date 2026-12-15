@extends('layouts.admin')

@section('title', __('Categories'))

@section('content')
    @include('admin.partials.header', ['title' => __('Categories'), 'action' => ['label' => __('Add category'), 'href' => route('admin.categories.create')]])

    @if ($categories->isEmpty())
        @include('partials.empty-state', ['icon' => 'tags', 'title' => __('No categories yet')])
    @else
        <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-surface">
            @foreach ($categories as $category)
                <li class="flex flex-wrap items-center gap-4 px-5 py-4">
                    <span class="grid size-10 place-items-center rounded-xl bg-accent-soft text-accent"><x-icon :name="$category->icon ?: 'package'" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $category->name }}</p>
                        <p class="text-sm text-muted">/{{ $category->slug }} · {{ trans_choice(':count product|:count products', $category->products_count, ['count' => $category->products_count]) }}</p>
                    </div>
                    @unless ($category->is_active)<x-badge>{{ __('Hidden') }}</x-badge>@endunless
                    <x-button :href="route('admin.categories.edit', $category)" variant="secondary" size="sm" icon="pencil">{{ __('Edit') }}</x-button>
                    @include('admin.partials.delete-button', ['action' => route('admin.categories.destroy', $category), 'name' => $category->name, 'id' => 'cat-'.$category->id])
                </li>
            @endforeach
        </ul>
    @endif
@endsection
