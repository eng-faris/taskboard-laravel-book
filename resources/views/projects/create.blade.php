@extends('layouts.app')

@section('title', 'New project')

@section('content')
    <h1>New project</h1>
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <p><label>Name <input type="text" name="name" value="{{ old('name') }}" required></label></p>
        <p><label>Description <textarea name="description">{{ old('description') }}</textarea></label></p>
        <button type="submit">Create</button>
    </form>
@endsection
