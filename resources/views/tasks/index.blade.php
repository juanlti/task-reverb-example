<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <livewire:tasks.tasks/>

    <script>
        window.onload = function () {
            Echo.private('tasks.' + {{auth()->id()}})
                .listen('.channel-task', (e) => {
                    //listener -> escucha el evento de CreateTask, y cuando lo escuche captura el objeto
                    // una vez capturado,  genera un nuevo evento enviando por parametro el objeto capturado (e), y lo envia a created-tasks
                    console.log('Evento recibido:', e);
                    Livewire.dispatch('created-tasks');
                })
        }
    </script>

</x-app-layout>