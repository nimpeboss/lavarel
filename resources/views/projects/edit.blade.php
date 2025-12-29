@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <h2>Edit Project</h2>

    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')

        <x-input name="name" label="Project Name" :value="$project->name" />
        <x-input name="description" label="Description" :value="$project->description" />

        <button type="submit">update</button>
    </form>
@endsection
