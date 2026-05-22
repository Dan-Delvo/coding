@extends('layout')

@section('content')
    <form action="{{ route('tasks.index') }}" method="GET">
        <input
            name="search"
            type="text"
            class="border"
        />

    </form>

    <table class="w-full">
        <thead>
            <tr>
                <td class="border">ID</td>
                <td class="border">Title</td>
                <td class="border">Description</td>
                <td class="border">Status</td>
                <td class="border">Due Date</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
                <tr>
                    <td class="border">{{ $task['id'] }}</td>
                    <td class="border">{{ $task['title'] }}</td>
                    <td class="border">{{ $task['description'] }}</td>
                    <td class="border">{{ $task['status'] }}</td>
                    <td class="border">{{ $task['due_date']}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <form action={{ route('tasks.store') }} method="POST">
        @csrf
        <div class="flex flex-col border rounded">
            <label for="title">Title</label>
            <input
                id="title"
                name="title"
                type="text"
                class="border"
            />
            @error('title')
                <p class="text-red-500">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <input
                id="description"
                name="description"
                type="text"
                class="border"
            />
            @error('description')
                <p class="text-red-500">{{ $message }}</p>
            @enderror

            <label for="status">Status</label>
            <select name="status" class="border">
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}">
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="text-red-500">{{ $message }}</p>
            @enderror


            <label for="due_date">Due Date</label>
            <input
                id="due_date"
                name="due_date"
                type="date"
                class="border"
            />
            @error('due_date')
                <p class="text-red-500">{{ $message }}</p>
            @enderror

            <button type="submit" class="bg-green-500 p-2 rounded">
                Submit
            </button>
        </div>

    </form>

@endsection
