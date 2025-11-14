<form method="POST" action="/tasks" class="relative">
    @csrf
    <div
        class="px-4 py-3 space-y-2 bg-white rounded-lg overflow-hidden border border-gray-300 shadow-sm focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500">
        <h2 class="text-base font-semibold text-gray-800">New Task</h2>
        <div>
            <label for="text" class="sr-only">Task</label>
            <textarea type="text" rows="2" id="text" name="text" placeholder="What do you want to do?"
                class="block w-full resize-none border-0 py-0 text-gray-900 placeholder:text-gray-400 focus:outline-none sm:text-sm sm:leading-6"></textarea>
        </div>
        {{-- Priority --}}
        <div class="flex items-center gap-2">
            <label for="priority" class="text-xs font-medium text-gray-600">
                Priority
            </label>
            <select
                id="priority"
                name="priority"
                class="mt-1 block w-32 rounded-md border-gray-300 bg-white py-1.5 pl-2 pr-8 text-xs text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="3" {{ old('priority') == 3 ? 'selected' : '' }}>High</option>
                <option value="2" {{ old('priority', 2) == 2 ? 'selected' : '' }}>Medium</option>
                <option value="1" {{ old('priority') == 1 ? 'selected' : '' }}>Low</option>
            </select>
        </div>
        <div class="flex justify-between items-center">
            <div class="text-xs text-red-500">
                @error('text')
                    <span>{{ $message }}</span>
                @enderror
            </div>
            <button type="submit"
                class="rounded-md bg-indigo-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Add
            </button>
        </div>
    </div>
</form>
