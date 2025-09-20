<?php

use function Laravel\Folio\{middleware, name};
use Livewire\Volt\Component;

name('todos');
middleware(['auth', 'verified']);

new class extends Component
{
};

?>

<x-layouts.app>
    <x-slot name="header">
        <h2 class="text-lg font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Todos') }}
        </h2>
    </x-slot>

    @volt('todos')
        <div class="p-4">
            <livewire:todos.todo-list />
        </div>
    @endvolt
</x-layouts.app>
