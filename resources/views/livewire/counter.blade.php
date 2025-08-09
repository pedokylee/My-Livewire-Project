<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-blue-100 to-purple-200">
    <div class="bg-white shadow-xl rounded-lg p-8 text-center space-y-6 w-full max-w-sm transition transform duration-300 hover:scale-105">
        <h1 class="text-2xl font-bold text-gray-700"> Livewire Counter </h1>

        <div class="text-6xl font-extrabold text-indigo-600 transition-all duration-300 ease-in-out animate-bounce" wire:key="count">
            {{ $count }}
        </div>

        <div class="flex justify-center space-x-4">
            <button
                wire:click="decrement"
                class="px-5 py-2 bg-red-500 text-white rounded-full shadow-md hover:bg-red-600 active:scale-95 transition"
            >−</button>

            <button
                wire:click="increment"
                class="px-5 py-2 bg-green-500 text-white rounded-full shadow-md hover:bg-green-600 active:scale-95 transition"
            >+</button>
        </div>

        <p class="text-sm text-gray-500">Click the buttons to change the count 🎯</p>
    </div>
</div>
