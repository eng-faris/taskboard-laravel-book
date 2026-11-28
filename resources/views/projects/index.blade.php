@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1>Projects</h1>
    <p><a href="{{ route('projects.create') }}">New project</a></p>
    <ul>
        @forelse ($projects as $project)
            <li>
                <a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                ({{ $project->tasks_count }} tasks)
            </li>
        @empty
            <li>No projects yet.</li>
        @endforelse
    </ul>
@endsection
