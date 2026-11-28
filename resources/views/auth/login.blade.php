@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Password <input type="password" name="password" required></label></p>
        <p><label><input type="checkbox" name="remember" value="1"> Remember me</label></p>
        <button type="submit">Log in</button>
    </form>
    <p><a href="{{ route('register') }}">Create an account</a></p>
@endsection
