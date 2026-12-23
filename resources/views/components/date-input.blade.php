@props([
    'value' => null,
    'defaultToday' => true,
])

@php
    $value = $value ?? ($defaultToday ? now() : null);
@endphp

<input
    type="date"
    value="{{ \App\Support\DisplayDate::input($value) }}"
    {{ $attributes }}
>
