<?php

namespace App\Livewire\Todos;

use Livewire\Component;
use App\Models\Todo;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;
use Livewire\WithPagination;

class TodoList extends Component
{
    use WithPagination;
    
    // Propriétés pour le tri et le filtrage
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filter = 'all'; // 'all', 'completed', 'pending'
    public $search = '';
    public $showFilters = false;
    /** @var Collection|Todo[] */
    public $todos = [];
    
    /** @var string */
    public $title = '';
    
    /** @var string */
    public $description = '';
    
    /** @var int|null */
    public $editingId = null;
    
    /** @var string */
    public $editingTitle = '';
    
    /** @var string */
    public $editingDescription = '';

    public function mount()
    {
        $this->loadTodos();
    }

    /**
     * Charge les todos de l'utilisateur connecté
     * 
     * @return void
     */
    public function loadTodos()
    {
        $query = Auth::user()->todos();
        
        // Appliquer le filtre de statut
        if ($this->filter === 'completed') {
            $query->where('completed', true);
        } elseif ($this->filter === 'pending') {
            $query->where('completed', false);
        }
        
        // Recherche par titre ou description
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }
        
        // Appliquer le tri
        $this->todos = $query->orderBy($this->sortField, $this->sortDirection)
                            ->get();
    }
    
    /**
     * Change le champ de tri
     */
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        
        $this->loadTodos();
    }
    
    /**
     * Change le filtre
     */
    public function filter($status)
    {
        $this->filter = $status;
        $this->resetPage();
        $this->loadTodos();
    }

    public function addTodo()
    {
        $this->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            Auth::user()->todos()->create([
                'title' => $this->title,
                'description' => $this->description,
                'slug' => \Illuminate\Support\Str::slug($this->title),
                'completed' => false
            ]);

            // Réinitialiser le formulaire
            $this->reset(['title', 'description']);
            
            // Fermer le modal
            $this->dispatch('close', 'new-todo');
            
            // Recharger la liste
            $this->loadTodos();
            
            // Afficher un message de succès
            session()->flash('message', 'Tâche ajoutée avec succès !');
            
        } catch (\Exception $e) {
            // En cas d'erreur, on laisse le modal ouvert pour permettre les corrections
            session()->flash('error', 'Une erreur est survenue lors de l\'ajout de la tâche.');
        }
    }

    public function toggleComplete($id)
    {
        try {
            $todo = Auth::user()->todos()->findOrFail($id);
            $newStatus = !$todo->completed;
            $todo->update([
                'completed' => $newStatus,
                'completed_at' => $newStatus ? now() : null
            ]);
            
            $this->loadTodos();
            
            $message = $newStatus 
                ? 'Tâche marquée comme terminée !' 
                : 'Tâche marquée comme non terminée';
                
            session()->flash('message', $message);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Une erreur est survenue lors de la mise à jour de la tâche.');
        }
    }

    public function startEditing($id)
    {
        $todo = Auth::user()->todos()->findOrFail($id);
        $this->editingId = $id;
        $this->editingTitle = $todo->title;
        $this->editingDescription = $todo->description;
    }

    public function updateTodo()
    {
        $this->validate([
            'editingTitle' => 'required|min:3|max:255',
            'editingDescription' => 'nullable|string|max:255',
        ]);

        $todo = auth()->user()->todos()->findOrFail($this->editingId);
        $todo->update([
            'title' => $this->editingTitle,
            'description' => $this->editingDescription,
            'slug' => \Illuminate\Support\Str::slug($this->editingTitle),
        ]);

        $this->cancelEditing();
        $this->loadTodos();
    }

    public function cancelEditing()
    {
        $this->editingId = null;
        $this->editingTitle = '';
        $this->editingDescription = '';
    }

    /**
     * Supprime une tâche après confirmation
     */
    public function deleteTodo($id)
    {
        try {
            $todo = Auth::user()->todos()->findOrFail($id);
            $todoTitle = $todo->title;
            $todo->delete();
            
            $this->loadTodos();
            
            session()->flash('message', 'La tâche a été supprimée avec succès.');
            
            // Retourner un message de succès pour le modal
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Une erreur est survenue lors de la suppression de la tâche.');
            return response()->json(['success' => false], 500);
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filter']);
        $this->loadTodos();
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        return view('livewire.todos.todo-list', [
            'totalTodos' => Auth::user()->todos()->count(),
            'completedTodos' => Auth::user()->todos()->where('completed', true)->count(),
            'pendingTodos' => Auth::user()->todos()->where('completed', false)->count(),
        ]);
    }
}
