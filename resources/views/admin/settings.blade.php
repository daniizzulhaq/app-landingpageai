@extends('layouts.admin')

@section('title', __('Settings'))

@section('content')
    @include('admin.partials.header', ['title' => __('Settings'), 'subtitle' => __('Contact details and hours shown in the store footer.')])

    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-2xl space-y-6" x-data>
        @csrf
        @method('PUT')
        <fieldset class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <legend class="sr-only">{{ __('Contact') }}</legend>
            <h2 class="font-semibold" aria-hidden="true">{{ __('Contact') }}</h2>
            <x-input name="contact_telegram" :label="__('Telegram username')" :value="$settings['contact_telegram'] ?? ''" placeholder="@username" optional />
            <x-input name="contact_whatsapp" :label="__('WhatsApp number')" :value="$settings['contact_whatsapp'] ?? ''" placeholder="6281234567890" optional :hint="__('Country code first, no + or spaces needed.')" />
            <x-input name="contact_email" type="email" :label="__('Email')" :value="$settings['contact_email'] ?? ''" optional />
        </fieldset>
        <fieldset class="space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
            <legend class="sr-only">{{ __('Operating hours') }}</legend>
            <h2 class="font-semibold" aria-hidden="true">{{ __('Operating hours') }}</h2>
            <div class="grid gap-5 sm:grid-cols-3">
                <x-input name="hours_open" type="time" :label="__('Opens at')" :value="$settings['hours_open'] ?? '09:00'" required />
                <x-input name="hours_close" type="time" :label="__('Closes at')" :value="$settings['hours_close'] ?? '22:00'" required />
                <x-input name="hours_timezone" :label="__('Time zone')" :value="$settings['hours_timezone'] ?? 'GMT+7'" required />
            </div>
        </fieldset>
        <x-button type="submit" icon="check">{{ __('Save settings') }}</x-button>
    </form>
@endsection
