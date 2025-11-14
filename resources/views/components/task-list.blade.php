<div class="mt-6">
    <h2 class="text-lg font-semibold mb-3 text-gray-800">Tasks</h2>

    <ul class="space-y-3">
        @foreach ($tasks as $task)
            <li class="flex items-center justify-between bg-white px-4 py-3 rounded-lg border border-gray-200 shadow-sm">
                <span class="text-gray-800">
                    {{ $task->text }}
                </span>

                <div class="flex items-center gap-2">
                    {{-- Complete --}}
                    <form method="POST" action="/tasks/{{ $task->id }}/complete">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-medium rounded bg-emerald-600 text-white hover:bg-emerald-500"
                        >
                            Complete
                        </button>
                    </form>

                    {{-- Delete --}}
                    <form method="POST" action="/tasks/{{ $task->id }}">
                        @method('DELETE')
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-medium rounded border border-red-300 bg-red-50 text-red-700 hover:bg-red-100"
                        >
                            Delete
                        </button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
</div>
