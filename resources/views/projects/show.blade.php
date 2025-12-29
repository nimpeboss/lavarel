@extends('layouts.app')

@section('title', $project->name)

<h2>{{ $project->name }}</h2>
@if ($project->description)
    <p>{{ $project->description }}</p>
@endif

    <hr>

    <h3>Tasks</h3>

    @error('title')
        <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('projects.tasks.store', $project) }}" style="display: inline">
        @csrf
        <input type="text" name="title" placeholder="New task">
        <button type="submit">Add</button>
    </form>

    @php
        $groupedTasks = $project->tasks
            ->sortBy('created_at')
            ->groupBy('status');
    @endphp

    @foreach (['todo', 'doing', 'done'] as $status)
        <h4>{{ ucfirst($status) }}</h4>

        <ul>
            @forelse ($groupedTasks[$status] ?? [] as $task)
                <li>
                    <strong>{{ $task->title }}</strong>
                    <em class="@if ($task->status==='todo') text-gray-500
                        @elseif($task->status==='doing') text-blue-500
                        @else text-green-500
                    @endif">({{ $task->status }})</em>

                    <!-- Status buttons -->
                    @can('update', $task)
                    @if ($task->status !== 'todo')
                        <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}"
                            style="display: inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="todo">
                            <button type="submit">Todo</button>
                        </form>
                    @endif

                    @if ($task->status !== 'doing')
                        <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="doing">
                            <button type="submit">Doing</button>
                        </form>
                    @endif

                    @if ($task->status !== 'done')
                        <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}"
                            style="display: inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="done">
                            <button type="submit">Done</button>
                        </form>
                    @endif
                    @endcan

                    <!-- Delete -->
                    @can('delete', $task)
                    <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                        style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                    @endcan
                </li>
            @empty
                <li>No tasks</li>
            @endforelse
        </ul>
    @endforeach
