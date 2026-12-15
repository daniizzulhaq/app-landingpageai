{{--
    Labelled field with hint and validation error.
    <x-input name="email" type="email" :label="__('Email')" required />
    <x-input name="note" as="textarea" rows="3" :label="__('Note')" />
    <x-input name="txid" input-class="font-mono" … />   classes for the field itself
    <x-input name="status" as="select" :label="..."> <option>…</option> </x-input>
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'as' => 'input',
    'hint' => null,
    'value' => null,
    'optional' => false,
    'errorBag' => 'default',
    'inputClass' => null,
])

@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    $error = $errors->getBag($errorBag)->first($dotName);
    $describedBy = collect([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    $fieldClass = [
        'block w-full rounded-xl border bg-surface px-4 text-[15px] text-ink placeholder:text-muted/70 transition-colors',
        'focus:border-accent focus:ring-2 focus:ring-accent/20 focus:outline-none',
        'border-danger ring-2 ring-danger/15' => $error,
        'border-line hover:border-ink/25' => ! $error,
        'h-12' => $as !== 'textarea',
        'py-3' => $as === 'textarea',
        $inputClass => (bool) $inputClass,
    ];
    $current = old($dotName, $value);
@endphp

<div {{ $attributes->only('class')->class('space-y-1.5') }}>
    @if ($label)
        <label for="{{ $id }}" class="flex items-baseline justify-between text-sm font-semibold text-ink">
            <span>{{ $label }}</span>
            @if ($optional)
                <span class="text-xs font-medium text-muted">{{ __('Optional') }}</span>
            @endif
        </label>
    @endif

    @if ($as === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($error) aria-invalid="true" @endif {{ $attributes->except(['class', 'id'])->class($fieldClass) }}>{{ $current }}</textarea>
    @elseif ($as === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($error) aria-invalid="true" @endif {{ $attributes->except(['class', 'id'])->class([...$fieldClass, 'pr-10']) }}>
            {{ $slot }}
        </select>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'file' && $type !== 'password') value="{{ $current }}" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($error) aria-invalid="true" @endif {{ $attributes->except(['class', 'id'])->class($fieldClass) }}>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-[13px] text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="flex items-start gap-1.5 text-[13px] font-medium text-danger-ink">
            <x-icon name="circle-alert" class="mt-px size-4 shrink-0" /> {{ $error }}
        </p>
    @endif
</div>
