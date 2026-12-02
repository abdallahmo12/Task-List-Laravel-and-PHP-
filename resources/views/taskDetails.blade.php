@extends('layouts.app')

@section('title' , $task->title)

@section('content')

    <p>{{ $task->description }}</p>

    @if($task->long_description)
        <p>{{ $task->long_description }}</p>
    @endif

    <p>{{ $task->createdAt }} </p>
    <p>{{ $task->updatedAt }} </p>

    <div>
        <a href="{{ route('tasks.edit' , ['id' => $task->id ]) }}">
            Edit Task Details
        </a>
    </div>

@endsection
