<div>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')"
                       :description="__('Enter your details below to create your account')"/>

        <!-- Session Status -->

        @if(auth()->user()->role==='admin')
            <form wire:submit.prevent="submit" class="flex flex-col gap-6">
                @csrf
                <!-- title -->

                <div>
                    <label>Seleciona un User para una tarea</label>

                    <select wire:model="userSelect">
                        <option disabled value="">Select a state...</option>

                        @foreach($selectAvailableUser as $toUser)
                            <option value="{{ $toUser->id }}">{{ $toUser->name }}</option>
                        @endforeach
                    </select>
                </div>
                <flux:input
                    wire:model="title"
                    name="title"
                    :label="__('Title')"
                    type="text"
                    required
                    autofocus
                    autocomplete="title"
                    :placeholder="__('Full title')"
                />

                <!-- description -->
                <flux:input
                    wire:model="description"
                    name="description"
                    :label="__('Description')"
                    type="text"
                    required
                    autocomplete="description"
                    placeholder="description"
                />

                <div class="flex items-center justify-end">
                    <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                        <h3>Crear una tarea</h3>
                    </flux:button>
                </div>
            </form>
        @endif
    </div>

    @foreach($this->tasks as $task)
        <li>{{$task->title}}</li>
    @endforeach


</div>
