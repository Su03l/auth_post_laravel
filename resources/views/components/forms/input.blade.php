@props(['label', 'name', 'type' => 'text'])

@php
    $defaults = [
        'id' => $name,
        'name' => $name,
        'value' => old($name)
    ];

    if ($type === 'file') {
        $defaults['class'] = 'rounded-xl bg-white/10 border border-white/10 px-5 py-4 w-full file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100';
    } else {
        $defaults['class'] = 'rounded-xl bg-white/10 border border-white/10 px-5 py-4 w-full';
    }
@endphp

<x-forms.field :$label :$name>
    <input type="{{ $type }}" {{ $attributes($defaults) }}>
</x-forms.field>
