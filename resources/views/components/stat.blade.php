@props(['label', 'value', 'tone' => 'gray'])

@php($color = ['gray' => 'text-gray-900', 'green' => 'text-brand-700', 'red' => 'text-red-600'][$tone])

<div {{ $attributes->merge(['class' => 'bg-white p-5 shadow-sm sm:rounded-lg']) }}>
    <p class="text-sm text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-semibold {{ $color }}">{{ $value }}</p>
</div>
