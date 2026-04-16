@extends('cms.parent')

@section('title', 'Create Admin')
@section('main-title', 'Create Admin')
@section('sub-title', 'Add New Admin Account')

@section('styles')
<style>
    .form-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        padding: 2rem;
        max-width: 600px; /* جعلنا النموذج أصغر لأنه يحتوي حقلين فقط */
        margin: 0 auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .form-group {
        margin-bottom: 1.5rem;
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #444;
    }

    .form-group input {
        padding: 0.6rem 0.8rem;
        border: 1px solid #ced4da;
        border-radius: 6px;
        outline: none;
    }

    .form-group input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .btn-container {
        display: flex;
        gap: 10px;
        margin-top: 1rem;
    }

    .btn-submit {
        background: #0d6efd;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-cancel {
        background: #6c757d;
        color: white;
        text-decoration: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        text-align: center;
    }
</style>
@endsection

@section('content')
<div class="form-card">
    <h4 class="mb-4">Admin Login Credentials</h4>

    <form id="create-form">
        @csrf

        {{-- حقل الإيميل --}}
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="example@admin.com">
        </div>

        {{-- حقل كلمة المرور --}}
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Min. 6 characters">
        </div>

        <div class="btn-container">
            <button type="button" onclick="performStore()" class="btn-submit">Save Admin</button>
            <a href="{{ route('admins.index') }}" class="btn-cancel">Back</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function performStore() {

        let formData = new FormData();
        formData.append('first_name', document.getElementById('first_name').value);
        formData.append('last_name', document.getElementById('last_name').value);
        formData.append('city_id', document.getElementById('city_id').value);
        formData.append('email', document.getElementById('email').value);
        formData.append('password', document.getElementById('password').value);
        formData.append('address', document.getElementById('address').value);
        formData.append('mobile', document.getElementById('mobile').value);
        formData.append('gender', document.getElementById('gender').value);
        formData.append('status', document.getElementById('status').value);
        formData.append('image', document.getElementById('image').value);
        formData.append('date', document.getElementById('date').value);
        store('/dashboard/admins', formData);
    }
</script>
@endsection
