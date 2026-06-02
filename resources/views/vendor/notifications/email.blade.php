<x-mail::message>

{{-- Greeting --}}
@if (! empty($greeting))
# {{ $greeting }}
@else
@if ($level === 'error')
# @lang('Oops! Ada yang salah.')
@else
# @lang('Halo! 👋')
@endif
@endif

---

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success', 'error' => $level,
        default => 'primary',
    };
?>

<x-mail::button :url="$actionUrl" :color="$color">
{{ $actionText }}
</x-mail::button>

<x-mail::panel>
🔒 Tautan ini hanya berlaku selama **60 menit**. Abaikan email ini jika kamu tidak melakukan permintaan ini.
</x-mail::panel>

@endisset

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

---

{{-- Salutation --}}
@if (! empty($salutation))
{{ $salutation }}
@else
Salam hangat,
**Tim {{ config('app.name') }}**
@endif

{{-- Subcopy --}}
@isset($actionText)
<x-slot:subcopy>
@lang(
    "Jika tombol \":actionText\" tidak berfungsi, salin dan tempel URL berikut ke browser kamu:",
    [
        'actionText' => $actionText,
    ]
)

{{ $actionUrl }}
</x-slot:subcopy>
@endisset

</x-mail::message>