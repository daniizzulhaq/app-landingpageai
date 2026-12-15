@extends('layouts.admin')

@section('title', __('FAQ'))

@section('content')
    @include('admin.partials.header', ['title' => __('FAQ'), 'action' => ['label' => __('Add question'), 'href' => route('admin.faqs.create')]])

    @if ($faqs->isEmpty())
        @include('partials.empty-state', ['icon' => 'circle-help', 'title' => __('No questions yet')])
    @else
        <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-surface">
            @foreach ($faqs as $faq)
                <li class="flex flex-wrap items-center gap-4 px-5 py-4">
                    <span class="w-8 text-sm font-semibold text-muted">#{{ $faq->sort_order }}</span>
                    <p class="min-w-0 flex-1 font-medium">{{ $faq->question }}</p>
                    @unless ($faq->is_active)<x-badge>{{ __('Hidden') }}</x-badge>@endunless
                    <x-button :href="route('admin.faqs.edit', $faq)" variant="secondary" size="sm" icon="pencil">{{ __('Edit') }}</x-button>
                    @include('admin.partials.delete-button', ['action' => route('admin.faqs.destroy', $faq), 'name' => \Illuminate\Support\Str::limit($faq->question, 40), 'id' => 'faq-'.$faq->id])
                </li>
            @endforeach
        </ul>
    @endif
@endsection
