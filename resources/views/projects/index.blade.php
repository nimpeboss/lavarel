@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h2>Projects</h2>

    @forelse ($projects as $project)
        <div style="margin-bottom: 1rem;">
            <strong>{{ $project->name }}</strong><br>
            <small>{{ $project->description }}</small><br>
            @can('update', $project)
                <a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
            @endcan

            @can('delete', $project)
            <form method="POST" action="{{ route('projects.destroy', $project) }}" style="display: inline">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
            @endcan
        </div>
    @empty
        <p>No projects yet.</p>
    @endforelse
@endsection
