@props([
    'id' => null,
    'name' => null,
    'value' => '',
    'rows' => '3',
    'placeholder' => null,
    'error' => null,
    'wire' => false,
    'wireModel' => null,
])

@php
    $id = $id ?? $name ?? '';
    $hasError = $errors->has($error ?? $name ?? '');
    $classes = [
        'block w-full rounded-md shadow-sm transition duration-150 ease-in-out sm:text-sm sm:leading-5',
        'border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50',
        'dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:focus:border-blue-500 dark:focus:ring-blue-500/30',
        $hasError ? 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-300 focus:ring-red' : ''
    ];
    $attributes = $attributes->merge(['class' => implode(' ', $classes)]);
    
    // Gestion de Livewire
    $wireDirective = '';
    if ($wire || $wireModel) {
        $wireDirective = 'wire:model' . ($wireModel ? ".{$wireModel}" : '');
    }
@endphp

<div>
    @if($slot->isNotEmpty())
        <x-ui.label :for="$id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            {{ $slot }}
        </x-ui.label>
    @endif
    
    <div class="mt-1 relative rounded-md shadow-sm">
        <textarea
            @if($id) id="{{ $id }}" @endif
            @if($name) name="{{ $name }}" @endif
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            rows="{{ $rows }}"
            @if($wireDirective) {{ $wireDirective }} @endif
            {{ $attributes->merge() }}
            class="{{ $attributes->get('class') }}"
        >{{ $value }}</textarea>
    </div>
    
    @if($hasError)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
            {{ $errors->first($error ?? $name) }}
        </p>
    @endif
</div>
