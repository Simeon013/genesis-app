<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6" x-data>
    <!-- Composant de confirmation de suppression -->
    <x-modals.confirm-delete />
    <!-- En-tête avec bouton d'ajout et statistiques -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Mes tâches
            </h2>
            <x-ui.button x-on:click="$dispatch('open-modal', 'new-todo')" class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Nouvelle tâche
            </x-ui.button>
        </div>
        
        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-lg border border-blue-100 dark:border-blue-900">
                <div class="text-sm font-medium text-blue-800 dark:text-blue-200">Total</div>
                <div class="text-2xl font-bold text-blue-600 dark:text-blue-300">{{ $totalTodos }}</div>
            </div>
            <div class="bg-green-50 dark:bg-green-900/30 p-4 rounded-lg border border-green-100 dark:border-green-900">
                <div class="text-sm font-medium text-green-800 dark:text-green-200">Terminées</div>
                <div class="text-2xl font-bold text-green-600 dark:text-green-300">{{ $completedTodos }}</div>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/30 p-4 rounded-lg border border-yellow-100 dark:border-yellow-900">
                <div class="text-sm font-medium text-yellow-800 dark:text-yellow-200">En attente</div>
                <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-300">{{ $pendingTodos }}</div>
            </div>
        </div>
        
        <!-- Barre de recherche -->
        <div class="mb-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <x-ui.input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Rechercher une tâche..."
                    class="pl-10 w-full"
                />
            </div>
        </div>

        <!-- Filtres et tri -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <div class="flex flex-wrap gap-2">
                <x-ui.button 
                    wire:click="filter('all')" 
                    :variant="$filter === 'all' ? 'primary' : 'secondary'"
                    size="sm"
                    class="flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Toutes
                </x-ui.button>
                <x-ui.button 
                    wire:click="filter('pending')" 
                    :variant="$filter === 'pending' ? 'primary' : 'secondary'"
                    size="sm"
                    class="flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    En attente
                </x-ui.button>
                <x-ui.button 
                    wire:click="filter('completed')" 
                    :variant="$filter === 'completed' ? 'primary' : 'secondary'"
                    size="sm"
                    class="flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Terminées
                </x-ui.button>
            </div>
            
            <div class="flex items-center space-x-2">
                <div class="text-sm text-gray-600 dark:text-gray-400 whitespace-nowrap">Trier par :</div>
                <div class="relative">
                    <select 
                        wire:model.live="sortField"
                        wire:change="loadTodos"
                        class="appearance-none bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 py-1.5 px-3 pr-8 rounded-md leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    >
                        <option value="created_at">Date de création</option>
                        <option value="title">Titre</option>
                        <option value="completed">Statut</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 dark:text-gray-300">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                <button 
                    wire:click="$set('sortDirection', $sortDirection === 'asc' ? 'desc' : 'asc')"
                    class="p-1.5 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors"
                    :title="$sortDirection === 'asc' ? 'Trier par ordre décroissant' : 'Trier par ordre croissant'"
                >
                    @if($sortDirection === 'asc')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <!-- Barre de progression -->
    @if(count($todos) > 0)
        @php
            $completedCount = $todos->where('completed', true)->count();
            $progress = count($todos) > 0 ? ($completedCount / count($todos)) * 100 : 0;
        @endphp
        <div class="mb-6">
            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-1">
                <span>Progression</span>
                <span>{{ $completedCount }}/{{ count($todos) }} tâches</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
            </div>
        </div>
    @endif

    <!-- Liste des tâches -->
    @if(count($todos) > 0)
        <ul class="space-y-3">
            @foreach($todos as $todo)
                <li
                    class="flex items-start justify-between p-4 bg-white dark:bg-gray-700 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600 hover:shadow-md transition-shadow duration-200"
                    wire:key="todo-{{ $todo->id }}"
                >
                    <div class="flex items-start space-x-3 flex-1">
                        <div class="mt-1">
                            <x-ui.checkbox
                                wire:change="toggleComplete({{ $todo->id }})"
                                :checked="$todo->completed"
                                class="h-5 w-5 text-blue-600 rounded-full border-2 border-gray-300 focus:ring-2 focus:ring-blue-200 focus:ring-offset-2 transition-colors duration-200"
                                :class="[
                                    'hover:border-blue-400' => !$todo->completed,
                                    'border-green-500 bg-green-500' => $todo->completed
                                ]"
                            />
                        </div>

                        <div class="flex-1 min-w-0">
                            @if($editingId === $todo->id)
                            <div class="w-full space-y-3">
                                <div>
                                    <x-ui.label label="Titre" class="sr-only" />
                                    <x-ui.input
                                        type="text"
                                        wire:model="editingTitle"
                                        class="w-full text-base font-medium"
                                        placeholder="Titre de la tâche"
                                        autofocus
                                    />
                                </div>
                                <div>
                                    <x-ui.label label="Description" class="sr-only" />
                                    <x-ui.textarea
                                        wire:model="editingDescription"
                                        wire:keydown.enter.prevent="updateTodo"
                                        class="w-full min-h-[100px] text-sm"
                                        placeholder="Description de la tâche (optionnel)"
                                    />
                                </div>
                            </div>
                            <div class="mt-3 flex justify-end space-x-2">
                                <x-ui.button
                                    wire:click="cancelEditing"
                                    variant="secondary"
                                    size="sm"
                                    class="px-3 py-1.5 text-sm"
                                >
                                    Annuler
                                </x-ui.button>
                                <x-ui.button
                                    wire:click="updateTodo"
                                    size="sm"
                                    class="px-3 py-1.5 text-sm"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Enregistrer
                                </x-ui.button>
                            </div>
                            @else
                                <div class="min-w-0">
                                    <h3 class="text-base font-medium text-gray-900 dark:text-gray-100 transition-colors duration-200 {{ $todo->completed ? 'line-through text-gray-400' : '' }}">
                                        {{ $todo->title }}
                                        @if($todo->completed)
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Terminée
                                            </span>
                                        @endif
                                    </h3>
                                    @if($todo->description)
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 break-words whitespace-pre-line">
                                            {{ $todo->description }}
                                        </p>
                                    @endif
                                    <div class="mt-1.5 flex items-center text-xs text-gray-400 dark:text-gray-500 space-x-3">
                                        <span class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Créée le {{ $todo->created_at->format('d/m/Y') }}
                                        </span>
                                        @if($todo->completed && $todo->completed_at)
                                            <span class="flex items-center text-green-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Terminée le {{ $todo->completed_at->format('d/m/Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-1">
                        @if($editingId === $todo->id)
                            <x-ui.button 
                                wire:click="updateTodo" 
                                variant="ghost" 
                                size="xs" 
                                title="Enregistrer"
                                class="text-green-600 hover:bg-green-50 dark:hover:bg-green-900/30"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </x-ui.button>
                            <x-ui.button 
                                wire:click="cancelEditing" 
                                variant="ghost" 
                                size="xs" 
                                title="Annuler"
                                class="text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </x-ui.button>
                        @else
                            @if(!$todo->completed)
                                <x-ui.button 
                                    wire:click="toggleComplete({{ $todo->id }})" 
                                    variant="ghost" 
                                    size="xs" 
                                    title="Marquer comme terminée"
                                    class="text-green-600 hover:bg-green-50 dark:hover:bg-green-900/30"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </x-ui.button>
                            @else
                                <x-ui.button 
                                    wire:click="toggleComplete({{ $todo->id }})" 
                                    variant="ghost" 
                                    size="xs" 
                                    title="Marquer comme non terminée"
                                    class="text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/30"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </x-ui.button>
                            @endif
                            <x-ui.button 
                                wire:click="startEditing({{ $todo->id }})" 
                                variant="ghost" 
                                size="xs" 
                                title="Modifier"
                                class="text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                            </x-ui.button>
                            <x-ui.button 
                                wire:click="$dispatch('open-confirm-delete', { id: {{ $todo->id }}, title: 'la tâche &quot;' + '{{ addslashes($todo->title) }}' + '&quot;' })" 
                                variant="ghost" 
                                size="xs" 
                                title="Supprimer" 
                                class="text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </x-ui.button>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <div class="text-center py-12 px-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border-2 border-dashed border-gray-200 dark:border-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">Aucune tâche trouvée</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                @if($filter === 'all')
                    Commencez par ajouter votre première tâche !
                @else
                    Aucune tâche {{ $filter === 'completed' ? 'terminée' : 'en attente' }} pour le moment.
                @endif
            </p>
            <div class="mt-6">
                <x-ui.button 
                    x-on:click="$dispatch('open-modal', 'new-todo')" 
                    size="sm"
                    class="inline-flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Nouvelle tâche
                </x-ui.button>
            </div>
        </div>
    @endif

    <!-- Messages flash -->
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-md">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <!-- Modal d'ajout de tâche -->
    <x-ui.modal name="new-todo" maxWidth="md">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">
                Ajouter une nouvelle tâche
            </h2>

            <form wire:submit.prevent="addTodo" class="space-y-4">
                @csrf
                <div>
                    <x-ui.label label="Titre" for="title"/>
                    <x-ui.input
                        name="title"
                        type="text"
                        wire:model="title"
                        placeholder="Titre de la tâche"
                        class="w-full"
                        error="title"
                        autofocus
                    />
                </div>

                <div>

                    <x-ui.label label="Description" for="description"/>
                    <x-ui.input
                        name="description"
                        type="text"
                        wire:model="description"
                        placeholder="Description de la tâche"
                        class="w-full"
                        error="description"
                    />
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <x-ui.button
                        tag="button"
                        x-on:click="$dispatch('close')"
                        variant="secondary"
                    >
                        Annuler
                    </x-ui.button>
                    <x-ui.button tag="button" :submit="true">
                        Ajouter
                    </x-ui.button>
                </div>
            </form>
        </div>
    </x-ui.modal>
</div>
