@extends('layouts.app')

@section('title', 'User Profile')

@section('content')
    <h2>User Profile</h2>
    <p class="page-description">Details of the demo user account stored in the system.</p>

    @if($user)
        <div class="info-box">
            <dl class="profile-details">
                <div><dt>ID:</dt><dd>{{ $user->id }}</dd></div>
                <div><dt>Username:</dt><dd>{{ $user->username }}</dd></div>
                <div><dt>Full Name:</dt><dd>{{ $user->full_name }}</dd></div>
                <div><dt>Email:</dt><dd><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></dd></div>
                <div><dt>Created At:</dt><dd>{{ $user->created_at?->format('Y-m-d H:i:s') ?? '-' }}</dd></div>
            </dl>
        </div>
    @else
        <p>No user record found.</p>
    @endif
@endsection
