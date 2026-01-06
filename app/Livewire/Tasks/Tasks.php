<?php

namespace App\Livewire\Tasks;

use App\Events\CreateTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Tasks extends Component
{
    public string $title = '';
    public string $description = '';
    public Collection $selectAvailableUser;
    public string $userSelect = '';
    public  $tasks=[];

    public function mount()
    {
        $this->selectAvailableUser = User::where('role', 'user')->get();
        $this->loadTasks();

    }

    public function submit()
    {

        //  dd($this->title,$this->description,$this->userSelect);

        $task = Task::create([
            'title' => $this->title,
            'description' => $this->description,
            'assigned_to' => $this->userSelect,
            'assigned_by' => $id = Auth::id(),
        ]);
        event(new CreateTask($task));
        $this->dispatch('created-tasks');
    }

    #[On('created-tasks')]
    public function loadTasks()
    {

        return $this->tasks=Task::where('assigned_by', Auth::id())
            ->orwhere('assigned_to', Auth::id())
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.tasks.tasks');
    }



}
