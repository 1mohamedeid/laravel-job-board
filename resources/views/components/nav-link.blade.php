@props(['active' => false])
@php
    $default = "text-sm text-gray-300 hover:bg-slate-700 hover:text-white";
    $current = "bg-slate-950 px-4 py-2 text-sm font-semibold";
@endphp

<a class="rounded-md px-4 py-2 text-sm {{ $active ? $current : $default}}" {{$attributes}}>
    {{$slot}}
</a>