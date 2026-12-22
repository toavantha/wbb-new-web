@props(['value' => null])

<input
    type="date"
    value="{{ \App\Support\DisplayDate::input($value) }}"
    {{ $attributes }}
>
