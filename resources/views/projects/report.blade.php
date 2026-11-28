@extends('layouts.app')

@section('title', 'Admin report')

@section('content')
    <h1>All projects</h1>
    <ul>
        @foreach ($projects as $project)
            <li>{{ $project->name }} by {{ $project->owner->name }} ({{ $project->tasks_count }} tasks)</li>
        @endforeach
    </ul>
@endsection
