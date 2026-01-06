<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class CreateTask implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public array $taskCustom;
    public function __construct(Task $task)
    {
        //
        $this->taskCustom=[
            'assigned_to'=>$task->assigned_to,
            'title'=>$task->title,
            'description'=>$task->description,
            'date_to_day'=>Carbon::createFromFormat('d/m/Y', '06/01/2026'),

        ];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        //se ejecuta primero
        return [
            // El resultado será: 'tasks.5' si assigned_to es 5

            new PrivateChannel('tasks.' . $this->taskCustom['assigned_to'])        ];
    }



    public function broadcastAs():string{
        return 'channel-task';
    }
    public function broadcastWith()
    {
        return $this->taskCustom;
    }

}