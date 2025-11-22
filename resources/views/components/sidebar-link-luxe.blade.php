@props([
    'icon' => null,
    'label',
    'href' => '#',
    'active' => false,
    'badge' => null,
])

<x-sidebar-link
    :icon="$icon"
    :label="$label"
    :href="$href"
    :active="$active"
    :badge="$badge" />

