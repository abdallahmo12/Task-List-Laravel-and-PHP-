@extends('layouts.app')

@section('styles')
    .error-message{
        color: red;
        font-size: 0.8rem;
    }
    .success-message{
        color: green;
        font-size: 0.8rem;
    }
@endsection

@section('title','Edit Task')


@section('content')
{{-- {{ $errors }} --}}
<form action={{ route('tasks.update', ['id' => $task->id]) }} method="POST">
    @csrf
    @method('PUT')
    <div style="margin-bottom: 20px;">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ $task->title }}" />
        @error('title')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>


    <div style="margin-bottom: 20px;">
        <label for="description">Description</label>
        <textarea type="text" name="description" id="description" rows="3">{{ $task->description }}</textarea>
        @error('description')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div style="margin-bottom: 20px;">
        <label for="long_description">Long Description</label>
        <textarea name="long_description" id="long_description" rows="5"> {{ $task->long_description }} </textarea>
    </div>


    <div>
        <button type="submit">Edit</button>
    </div>
</form>


@endsection