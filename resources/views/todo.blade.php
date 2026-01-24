@extends('layout')
@section('content')
    <div class="container d-flex justify-content-center">
        <div class="col-md-8">
            <div class="card mb-3 card-hover-shadow-2x">

                <!-- Header -->
                <div class="card-header">
                    <h5 class="align-center mb-0">
                        <i class="fa fa-tasks"></i> Task Lists
                    </h5>
                </div>

                <!-- Body -->
                <div class="scroll-area-sm">
                    <ul class="list-group list-group-flush">
                        @foreach ($tasks as $task)
                            <li class="list-group-item d-flex align-items-center">
                                <span class="todo-indicator bg-warning mr-2"></span>

                                <!-- Checkbox -->
                                <div class="custom-control custom-checkbox mr-3">
                                    <input type="checkbox" class="custom-control-input" id="{{ $task->id }}">
                                    <label class="custom-control-label" for="task1"></label>
                                </div>

                                <!-- Task Info -->
                                <div class="flex-grow-1">
                                    <div class="font-weight-bold">
                                        {{ $task->titel }} <br>
                                        <span class="badge bg-pill bg-info ms-2">New</span>

                                    </div>
                                    <small class="text-muted">{{ $task->description }}</small><br>
                                    <small class="text-muted">{{ $task->created_at }}</small>
                                </div>

                                <!-- Actions -->
                                <div class="d-flex gap-1">
                                    <form action="{{ route('delete.task', $task->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="btn btn-outline-success btn-sm"onclick="window.location='{{ route('add.task') }}'">
                                            <i class="fa fa-check"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('delete.task', $task->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    <button class="btn btn-outline-primary btn-sm"
                                        onclick="window.location='{{ route('edit.task', $task->id) }}'">
                                        <i class="fa fa-edit"></i>
                                    </button>

                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Footer -->
                <div class="card-footer text-right">
                    <button class="btn btn-primary btn-sm" onclick="window.location='{{ route('add.task') }}'">
                        Add Task
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection
