@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
    <h2>All Tasks</h2>
    <p class="page-description">Complete overview of all tasks sorted by date.</p>

    @include('partials.task-table', ['showCreatedAt' => true])
@endsection
