<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'priority' => 'required|integer|in:1,2,3',
        ]);

        $task = Task::create([
            'text' => $request->text,
            'priority' => $request->priority,
        ]);

        return redirect()->back();
    }

    public function complete(Task $task)
    {
        // TODO complete task
            $task->completed = true;
            $task->save();
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back();
    }
}
