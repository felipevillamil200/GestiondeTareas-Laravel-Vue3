<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\TaskRequest;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('keywords')->get();
        return response()->json($tasks);
    }

    public function store(TaskRequest $request)
    {
        $task = Task::create([
            'title' => $request->title,
            'is_done' => false,
        ]);

        if ($request->has('keyword_ids')) {
            $task->keywords()->attach($request->keyword_ids);
        }

        $task->load('keywords');

        return response()->json($task, 201);
    }

    public function toggle($id)
    {
        $task = Task::findOrFail($id);
        $task->is_done = !$task->is_done;
        $task->save();

        $task->load('keywords');

        return response()->json($task);
    }

    // 🔥 Nuevo: Eliminar tarea
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        // quitar keywords antes de borrar
        $task->keywords()->detach();

        $task->delete();

        return response()->json(['message' => 'Tarea eliminada correctamente']);
    }
}
