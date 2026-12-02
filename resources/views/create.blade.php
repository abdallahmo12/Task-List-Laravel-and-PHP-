@extends('layouts.app');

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

@section('title','Create Task');


@section('content')
{{-- {{ $errors }} --}}
<form action={{ route('tasks.store') }} method="POST">
    @csrf
    <div style="margin-bottom: 20px;">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" />
        @error('title')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>


    <div style="margin-bottom: 20px;">
        <label for="description">Description</label>
        <textarea type="text" name="description" id="description" rows="3"></textarea>
        @error('description')
            <p class="error-message">{{ $message }}</p>
        @enderror
    </div>

    <div style="margin-bottom: 20px;">
        <label for="long_description">Long Description</label>
        <textarea name="long_description" id="long_description" rows="5"></textarea>
    </div>


    <button type="submit">Create</button>
</form>


@endsection