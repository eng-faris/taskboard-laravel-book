@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <h1>{{ $project->name }}</h1>
    <p>{{ $project->description }}</p>

    <h2>Tasks</h2>
    <ul>
        @foreach ($tasks as $task)
            <li>
                {{ $task->title }} [{{ $task->status }}]
                @foreach ($task->tags as $tag)
                    <em>#{{ $tag->name }}</em>
                @endforeach
                <ul>
                    @foreach ($task->subtasks as $sub)
                        <li class="sub">{{ $sub->title }} [{{ $sub->status }}]</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>

    <h3>Add a task</h3>
    <form method="POST" action="{{ route('tasks.store', $project) }}">
        @csrf
        <p><label>Title <input type="text" name="title" value="{{ old('title') }}" required></label></p>
        <button type="submit">Add</button>
    </form>

    <form method="POST" action="{{ route('projects.digest', $project) }}">
        @csrf
        <button type="submit">Email me a digest</button>
    </form>
@endsection
