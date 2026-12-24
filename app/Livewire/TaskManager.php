<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class TaskManager extends Component
{
    public $tasks = [];
    public $title;
    public $description;

    public function mount()
    {
        $this->loadTasks();
    }

    public function loadTasks()
    {
        $response = Http::get(config('services.task_api.url') . '/tasks');

        if ($response->successful()) {
            $this->tasks = $response->json();
        }
        
    }

    
    public function addTask()
    {
        $this->validate([
            'title' => 'required|min:3',
        ]);

       Http::post(config('services.task_api.url') . '/tasks',  [
            'title' => $this->title,
            'description' => $this->description,
            'completed' => false,
        ]);

        $this->reset(['title', 'description']);
        $this->loadTasks(); 
    }

  
    public function toggleComplete($id)
    {
        
        $currentTask = collect($this->tasks)->first(function ($task) use ($id) {
            return ($task['id'] ?? $task['ID'] ?? null) == $id;
        });

        if ($currentTask) {
            $currentStatus = $currentTask['completed'] ?? $currentTask['Completed'] ?? false;
            $taskTitle = $currentTask['title'] ?? $currentTask['Title'] ?? '';

           $response = Http::put(config('services.task_api.url') . "/tasks/{$id}", [
                'title' => $taskTitle,
                'completed' => !$currentStatus,
            ]);

           
            if ($response->successful()) {
                $this->loadTasks();
            }
        }
    }

  
    public function deleteTask($id)
    {
        Http::delete(config('services.task_api.url') . "/tasks/{$id}");
        $this->loadTasks(); 
    }

    public function render()
    {
        return view('livewire.task_manager');
    }
}