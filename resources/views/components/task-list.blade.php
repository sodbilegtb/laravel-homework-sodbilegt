<div class="mt-6">
    <h2 class="text-lg font-semibold mb-3 text-gray-800">Tasks</h2>
    @php
        function priority_label($priority) {
            return match ((int) $priority) {
                3 => 'High',
                2 => 'Medium',
                1 => 'Low',
                default => 'Medium',
            };
        }

        function priority_classes($priority) {
            return match ((int) $priority) {
                3 => 'bg-red-50 text-red-700',
                2 => 'bg-amber-50 text-amber-700',
                1 => 'bg-emerald-50 text-emerald-700',
                default => 'bg-gray-50 text-gray-600',
            };
        }
    @endphp
    @if ($tasks->isEmpty())
        {{-- Empty State --}}
        <ul class="space-y-3">
            <li class="text-center py-10 text-gray-500">
                <p class="text-sm">Your task list is empty!</p>
                <p class="text-xs text-gray-400 mt-1">Add your first task above.</p>
            </li>
        </ul>
    @else
        {{-- Uncompleted Tasks --}}
        @if ($tasks->where('completed', false)->isNotEmpty())
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Open</h3>
            <ul class="space-y-3 mb-6">
                @foreach ($tasks->where('completed', false) as $task)
                    <li class="flex items-center justify-between bg-white px-4 py-3 rounded-lg border border-gray-200 shadow-sm">
                        <div>
                            <span class="text-gray-800">
                                {{ $task->text }}
                            </span>
                            <div class="mt-1">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium {{ priority_classes($task->priority ?? 2) }}">
                                    {{ priority_label($task->priority ?? 2) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            {{-- Complete Button --}}
                            <form method="POST" action="/tasks/{{ $task->id }}/complete">
                                @csrf
                                <button
                                    type="submit"
                                    class="px-3 py-1.5 text-xs font-medium rounded bg-emerald-600 text-white hover:bg-emerald-500 transition-colors"
                                >
                                    Complete
                                </button>
                            </form>

                            {{-- Delete Button --}}
                            <form method="POST" action="/tasks/{{ $task->id }}">
                                @method('DELETE')
                                @csrf
                                <button
                                    type="submit"
                                    class="px-3 py-1.5 text-xs font-medium rounded border border-red-300 bg-red-50 text-red-700 hover:bg-red-100 transition-colors"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Completed Tasks --}}
        @if ($tasks->where('completed', true)->isNotEmpty())
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Completed</h3>
            <ul class="space-y-3">
                @foreach ($tasks->where('completed', true) as $task)
                    <li class="flex items-center justify-between bg-white px-4 py-3 rounded-lg border border-gray-200 shadow-sm opacity-75">
                        <div>
                            <span class="text-gray-400 line-through">
                                {{ $task->text }}
                            </span>
                            <div class="mt-1">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium {{ priority_classes($task->priority ?? 2) }}">
                                    {{ priority_label($task->priority ?? 2) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            {{-- Completed Status (Disabled) --}}
                            <button
                                disabled
                                class="px-3 py-1.5 text-xs font-medium rounded bg-gray-200 text-gray-400 cursor-not-allowed"
                            >
                                Completed
                            </button>

                            {{-- Delete Button --}}
                            <form method="POST" action="/tasks/{{ $task->id }}">
                                @method('DELETE')
                                @csrf
                                <button
                                    type="submit"
                                    class="px-3 py-1.5 text-xs font-medium rounded border border-red-300 bg-red-50 text-red-700 hover:bg-red-100 transition-colors"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</div>