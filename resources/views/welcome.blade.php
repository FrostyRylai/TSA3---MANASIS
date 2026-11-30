@extends('layouts.app')

@section('title', "Today's Tasks")

@section('content')
    <h2>Today's Tasks ({{ $today->format('F j, Y') }})</h2>
    <p class="page-description">Here are your tasks scheduled specifically for today.</p>

    @include('partials.task-table', ['showCreatedAt' => false])
@endsection
