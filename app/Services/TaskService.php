<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAll(?string $search)
    {
        return Task::when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
        })->get();
    }


    public function create(array $data)
    {
        return Task::create([
            'title'         => $data['title'],
            'description'   => $data['description'],
            'status'        => $data['status'],
            'due_date'      => $data['due_date']
        ]);
    }

    public function update(Task $task, array $data)
    {
        return $task->update([
            'title'         => $data['title'],
            'description'   => $data['description'],
            'status'        => $data['status'],
            'due_date'      => $data['due_date']
        ]);
    }

    public function delete(Task $task)
    {
        $task->delete();
    }
}
