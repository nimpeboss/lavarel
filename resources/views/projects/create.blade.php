@extends('layouts.app')

@section('title', 'Created Project')

@section('content')
    <h2>Create Project</h2>

    <form action="{{ route('projects.store') }}" method="Post">
        @csrf

        <x-input name="name" label="Project Name"/>
        <x-input name="description" label="Description" />
        
        <button type="submit">Create</button>
    </form>
@endsection
