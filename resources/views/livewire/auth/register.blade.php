<div>
    <form wire:submit.prevent="register">
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" wire:model="name" class="block w-full mt-1 border rounded">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <label for="email">Email</label>
            <input type="email" id="email" wire:model="email" class="block w-full mt-1 border rounded">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <label for="password">Password</label>
            <input type="password" id="password" wire:model="password" class="block w-full mt-1 border rounded">
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" wire:model="password_confirmation" class="block w-full mt-1 border rounded">
            @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded">Register</button>
    </form>
</div>
