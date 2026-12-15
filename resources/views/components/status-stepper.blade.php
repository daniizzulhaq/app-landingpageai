{{--
    4-step order progress: Awaiting payment → Awaiting verification → Paid → Completed.
    <x-status-stepper :status="$order->status" />
--}}
@props(['status'])

@php
    $steps = [__('Awaiting payment'), __('Awaiting verification'), __('Paid'), __('Completed')];
    $current = $status->step();
    $problem = in_array($status, [\App\Enums\OrderStatus::Rejected, \App\Enums\OrderStatus::Expired], true);
    $finished = $status === \App\Enums\OrderStatus::Completed;
@endphp

<ol {{ $attributes->class('grid gap-3 sm:grid-cols-4 sm:gap-0') }}>
    @foreach ($steps as $i => $label)
        @php
            $done = $i < $current || ($finished && $i === $current);
            $active = $i === $current && ! $finished;
        @endphp
        <li class="relative flex items-center gap-3 sm:flex-col sm:items-start sm:gap-3" @if ($active) aria-current="step" @endif>
            {{-- connector --}}
            @if (! $loop->last)
                <span @class([
                    'absolute top-4 left-4 hidden h-px w-full sm:block',
                    'bg-success' => $i < $current,
                    'bg-line' => $i >= $current,
                ]) aria-hidden="true"></span>
            @endif

            <span @class([
                'relative z-10 grid size-8 shrink-0 place-items-center rounded-full text-sm font-bold ring-4 ring-surface',
                'bg-success text-white' => $done,
                'bg-danger text-white' => $active && $problem,
                'bg-warning text-ink' => $active && ! $problem,
                'border border-line bg-surface text-muted' => ! $done && ! $active,
            ])>
                @if ($done)
                    <x-icon name="check" class="size-4" />
                @elseif ($active && $problem)
                    <x-icon name="x" class="size-4" />
                @else
                    {{ $i + 1 }}
                @endif
            </span>

            <span class="pr-3">
                <span @class(['block text-sm font-semibold', 'text-ink' => $done || $active, 'text-muted' => ! $done && ! $active])>{{ $label }}</span>
                @if ($active && $problem)
                    <span class="block text-xs font-semibold text-danger-ink">{{ $status->label() }}</span>
                @elseif ($active)
                    <span class="block text-xs text-muted">{{ __('Current step') }}</span>
                @endif
            </span>
        </li>
    @endforeach
</ol>
