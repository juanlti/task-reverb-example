<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

    <!-- Session Status -->


    <form method="submited" class="flex flex-col gap-6">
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
            name="title"
            :label="__('Title')"
            :value="old('title')"
            type="text"
            required
            autofocus
            autocomplete="title"
            :placeholder="__('Full title')"
        />

        <!-- description -->
        <flux:input
            name="description"
            :label="__('Description')"
            :value="old('description')"
            type="description"
            required
            autocomplete="description"
            placeholder="description"
        />



        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                {{ __('Create account') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        <span>{{ __('Already have an account?') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
    </div>
</div>
