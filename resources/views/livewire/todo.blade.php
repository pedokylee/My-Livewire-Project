<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-100 to-blue-200 py-10">
    <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-md space-y-6 transition transform duration-300 hover:scale-[1.01]">

        <h2 class="text-3xl font-bold text-center text-gray-700">📝 Livewire Todo List</h2>

        <form wire:submit.prevent="addTask" class="flex gap-2">
            <input
                type="text"
                wire:model.defer="task"
                placeholder="Enter a task..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition"
            />
            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition"
            >Add</button>
        </form>

        @error('task')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror

        <ul class="space-y-2 mt-4">
            @foreach($todos as $todo)
                <li
                    class="flex items-center justify-between px-4 py-2 bg-gray-100 rounded-lg shadow-sm transition-all duration-300 hover:scale-105"
                    wire:key="{{ $todo['id'] }}"
                >
                    <span class="text-gray-800">{{ $todo['text'] }}</span>
                    <button
                        wire:click="removeTask('{{ $todo['id'] }}')"
                        class="text-red-500 hover:text-red-700 transition transform hover:scale-110"
                        title="Delete"
                    >
                        ❌
                    </button>
                </li>
            @endforeach

            @if(empty($todos))
                <li class="text-center text-gray-500 mt-6">No tasks yet. Add one! 🧐</li>
            @endif
        </ul>
    </div>
</div>
