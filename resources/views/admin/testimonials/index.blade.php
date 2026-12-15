@extends('layouts.admin')

@section('title', __('Reviews'))

@section('content')
    @include('admin.partials.header', ['title' => __('Reviews'), 'subtitle' => __('Only add reviews that real buyers sent you.'), 'action' => ['label' => __('Add review'), 'href' => route('admin.testimonials.create')]])

    @if ($testimonials->isEmpty())
        @include('partials.empty-state', ['icon' => 'message-square-quote', 'title' => __('No reviews yet'), 'text' => __('The reviews section stays hidden on the home page until you add one.')])
    @else
        <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-surface">
            @foreach ($testimonials as $t)
                <li class="flex flex-wrap items-start gap-4 px-5 py-4">
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $t->name }} <span class="ml-1 text-sm font-medium text-clay">{{ str_repeat('★', $t->rating) }}</span></p>
                        <p class="mt-1 line-clamp-2 text-sm text-muted">{{ $t->body }}</p>
                    </div>
                    <x-badge>{{ \App\Support\Locales::all()[$t->locale]['label'] ?? $t->locale }}</x-badge>
                    @unless ($t->is_active)<x-badge>{{ __('Hidden') }}</x-badge>@endunless
                    <x-button :href="route('admin.testimonials.edit', $t)" variant="secondary" size="sm" icon="pencil">{{ __('Edit') }}</x-button>
                    @include('admin.partials.delete-button', ['action' => route('admin.testimonials.destroy', $t), 'name' => $t->name, 'id' => 'testi-'.$t->id])
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $testimonials->links() }}</div>
    @endif
@endsection
