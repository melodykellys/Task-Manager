@extends('layouts.app')

@section('title', 'Tasks — Task Manager')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center">
        <h4 class="mb-2 mb-md-0">Tasks</h4>
        <form method="GET" action="{{ route('tasks.index') }}" class="form-inline">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2 mb-2 mb-sm-0" placeholder="Search by title...">
            <select name="status" class="form-control form-control-sm mr-2 mb-2 mb-sm-0">
                <option value="">All Statuses</option>
                <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
                <option value="Completed" @selected(request('status') === 'Completed')>Completed</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary mr-1">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-dark">Reset</a>
        </form>
    </div>

    <div class="card-body p-0">
        @if ($tasks->isEmpty())
            <div class="p-4 text-center text-muted">
                No tasks found. <a href="{{ route('tasks.create') }}">Create your first task</a>.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>Title</th>
                            <th>Created</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            @php $isCompleted = $task->status === 'Completed'; @endphp
                            <tr class="{{ $isCompleted ? 'table-success' : '' }}">
                                <td>
                                    <div class="font-weight-bold {{ $isCompleted ? 'text-muted' : '' }}" style="{{ $isCompleted ? 'text-decoration: line-through;' : '' }}">
                                        {{ $task->title }}
                                    </div>
                                    @if ($task->description)
                                        <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($task->description, 100) }}</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $task->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge badge-{{ $isCompleted ? 'success' : 'warning' }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <form action="{{ route('tasks.toggle-status', $task) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $isCompleted ? 'warning' : 'success' }}">
                                            Mark {{ $isCompleted ? 'Pending' : 'Completed' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger delete-task-btn"
                                            data-toggle="modal"
                                            data-target="#deleteTaskModal"
                                            data-action="{{ route('tasks.destroy', $task) }}"
                                            data-title="{{ $task->title }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($tasks->hasPages())
        <div class="card-footer bg-white">
            {{ $tasks->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteTaskModal" tabindex="-1" role="dialog" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteTaskModalLabel">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteTaskTitle">this task</strong>? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteTaskForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Task</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.delete-task-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('deleteTaskTitle').textContent = this.getAttribute('data-title');
            document.getElementById('deleteTaskForm').setAttribute('action', this.getAttribute('data-action'));
        });
    });
</script>
@endsection