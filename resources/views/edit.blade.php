@extends('layout')
@section('content')
    <form action="{{route('update.task', $task->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">

                    <div id="todoForm" class="card shadow-sm p-4">
                        <h5 class="mb-3 text-center">Edit Task</h5>

                        <div class="mb-3">
                            <label for="todo-title" class="form-label">Task</label>
                            <input type="text" id="todo-title" name="titel" class="form-control"
                                placeholder="What will you do today?" value="{{$task->titel}}" required>
                        </div>

                        <div class="mb-3">
                            <label for="todo-description" class="form-label">Description</label>
                            <input type="text" id="todo-description" name="description" class="form-control"
                                value="{{$task->description}}">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                Edit Task
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>
@endsection
