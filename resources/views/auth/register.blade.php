@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <p><label>Name <input type="text" name="name" value="{{ old('name') }}" required></label></p>
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Password <input type="password" name="password" required></label></p>
        <p><label>Confirm password <input type="password" name="password_confirmation" required></label></p>
        <button type="submit">Register</button>
    </form>
@endsection
