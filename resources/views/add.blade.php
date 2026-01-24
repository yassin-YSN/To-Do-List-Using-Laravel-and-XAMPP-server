@extends('layout')
@section('content')
    <form action="{{ route('add.task.store') }}" method="post">
        @csrf
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">

                    <form id="todoForm" class="card shadow-sm p-4">
                        <h5 class="mb-3 text-center">Add New Task</h5>

                        <div class="mb-3">
                            <label for="todo-title" class="form-label">Task</label>
                            <input type="text" id="todo-title" name="titel" class="form-control"
                                placeholder="What will you do today?" required>
                        </div>

                        <div class="mb-3">
                            <label for="todo-description" class="form-label">Description</label>
                            <input type="text" id="todo-description" name="description" class="form-control"
                                placeholder="Add description (optional)">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                ➕ Add Task
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </form>
@endsection
