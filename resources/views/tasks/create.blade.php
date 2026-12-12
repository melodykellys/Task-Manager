@extends('layouts.app')

@section('title', 'Create Task — Task Manager')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Create New Task</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="title">Task Title <span class="text-danger">*</span></label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Task Description <small class="text-muted">(optional)</small></label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Task Status <span class="text-danger">*</span></label>
                <select id="status"
                        name="status"
                        class="form-control @error('status') is-invalid @enderror"
                        required>
                    <option value="Pending" @selected(old('status', 'Pending') === 'Pending')>Pending</option>
                    <option value="Completed" @selected(old('status') === 'Completed')>Completed</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>        

            <button type="submit" class="btn btn-primary">Save Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection