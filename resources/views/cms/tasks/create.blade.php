@extends('cms.parent')

@section('title', 'Add Task')
@section('main-title', 'Add Task')
@section('sub-title', 'Add Task')

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Add New Task</h3>
            </div>
            <div class="card-body">
                <div id="error_alert" hidden>
                    <ul id="error_messages_ul" class="text-danger"></ul>
                </div>

                <form id="create_form">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" id="title" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="description" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select id="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select id="category_id" class="form-control">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Owner</label>
                        <select id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="button" class="btn btn-primary" onclick="submitForm()">Add Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function submitForm() {
    let formData = new FormData();
    formData.append('title', document.getElementById('title').value);
    formData.append('description', document.getElementById('description').value);
    formData.append('status', document.getElementById('status').value);
    formData.append('category_id', document.getElementById('category_id').value);
    formData.append('user_id', document.getElementById('user_id').value);

    axios.post('/dashboard/tasks', formData)
        .then(function(response) {
            window.location = response.data.redirect;
        })
        .catch(function(error) {
            if (error.response.data.errors) {
                let messages = Object.values(error.response.data.errors).flat().join('\n');
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: messages,
                });
            }
        });
}
</script>
@endsection
