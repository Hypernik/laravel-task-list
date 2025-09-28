@extends('layouts.app')
@section('title','Hello this is the task list page')

@section('content')
    <div>
        @forelse ($tasks as $task)
            <div>
                <a href="{{ route('tasks.show', ['id' => $task->id]) }}">{{ $task->title }}</a>
            </div>
        @empty
            <div>There are no tasks</div>
        @endforelse
    </div>
@endsection

{{-- @foreach ( $tasks as $task)
    <div>
        <a href="/tasks/{{ $task->id }}">{{ $task->title }}</a>
        <p>{{ $task->description }}</p>
    </div>
@endforeach --}}