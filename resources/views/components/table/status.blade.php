@props([
    'value' => true,
    'activeText' => 'Active',
    'inactiveText' => 'Inactive',
])

<x-ui.badge
    :variant="$value ? 'success' : 'danger'"
    :icon="$value ? 'fas fa-check' : 'fas fa-times'">

    {{ $value ? $activeText : $inactiveText }}

</x-ui.badge>