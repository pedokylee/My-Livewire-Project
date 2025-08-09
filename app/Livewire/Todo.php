<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public string $task = '';
    public array $todos = [];

    public function addTask()
    {
        $this->validate([
            'task' => 'required|min:3'
        ]);

        $this->todos[] = ['text' => $this->task, 'id' => uniqid()];
        $this->task = '';
    }

    public function removeTask($id)
    {
        $this->todos = array_filter($this->todos, fn ($todo) => $todo['id'] !== $id);
    }

    public function render()
    {
        return view('livewire.todo');
    }
}
