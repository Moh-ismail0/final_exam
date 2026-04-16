@extends('cms.parent')

@section('title', 'Tasks')
@section('main-title', 'Tasks')
@section('sub-title', 'All Tasks')

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h3 class="card-title">All Tasks</h3>
                <div>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Task
                    </a>
                    <a href="{{ route('tasks.trashed') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-trash"></i> Trashed
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Category</th>
                            <th>Owner</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr id="task-{{ $task->id }}">
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                <span class="badge badge-{{ $task->status == 'completed' ? 'success' : 'warning' }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $task->category->color ?? 'primary' }}">
                                    {{ $task->category->name ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $task->user->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-success btn-sm">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="performDestroy({{ $task->id }}, this)">Delete</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No tasks yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function performDestroy(id, reference) {
        confirmDestroy('/dashboard/tasks/' + id, reference);
    }
</script>
@endsection
