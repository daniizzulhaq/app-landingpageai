{{-- Lucide icon, inline SVG. Usage: <x-icon name="shopping-bag" class="size-5" /> --}}
@props(['name'])
{{ svg('lucide-'.$name, $attributes->get('class', 'size-5'), array_merge(
    ['aria-hidden' => 'true', 'focusable' => 'false'],
    $attributes->except('class')->getAttributes(),
)) }}
