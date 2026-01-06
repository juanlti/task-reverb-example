<?php

namespace App\Livewire\Tasks;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Tasks extends Component
{
    public string $title = '';
    public string $description = '';
    public Collection $selectAvailableUser;
    public string $userSelect = '';
   // public Tasks $tasks;

    public function mount()
    {
        $this->selectAvailableUser = User::where('role', 'user')->get();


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
        // dd($task);
    }

    #[Computed]
    public function loadTasks():Collection
    {

        return Task::where('assigned_by', Auth::id())
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.tasks.tasks');
    }
}
