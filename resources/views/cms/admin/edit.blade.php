@extends('cms.parent')

@section('title', 'Edit City')

@section('main-title', 'Edit City')

@section('sub-title', 'edit City')

@section('styles')
<style>
    .form-card {
        background: #ffffff;
        border-radius: 16px;
        border: 2px solid #0d6efd;
        padding: 2rem 2.5rem 2.5rem;
        width: 100%;
        max-width: 100%;
        box-shadow: 0 8px 32px rgba(13, 110, 253, 0.08);
    }

    .form-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        background: #0d6efd;
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 6px;
        margin-bottom: 1.8rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 0.88rem;
        color: #333;
        margin-bottom: 0.4rem;
        font-weight: 400;
    }

    .form-group input,
    .form-group select {
        padding: 0.55rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 0.92rem;
        color: #333;
        background: #fff;
        transition: border-color 0.2s;
        appearance: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }

    .form-group input.is-invalid,
    .form-group select.is-invalid {
        border-color: #dc3545;
    }

    .input-wrapper {
        position: relative;
    }

    .input-prefix {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 0.92rem;
        pointer-events: none;
    }

    .input-wrapper input {
        padding-left: 1.8rem;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.8rem;
        margin-top: 0.3rem;
    }

    .form-check {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin: 1.2rem 0 1.6rem;
    }

    .form-check input[type="checkbox"] {
        margin-top: 3px;
        width: 15px;
        height: 15px;
        cursor: pointer;
        accent-color: #0d6efd;
    }

    .form-check label {
        font-size: 0.88rem;
        color: #333;
        cursor: pointer;
    }

    .check-wrapper {
        display: flex;
        flex-direction: column;
    }

    .btn-submit {
        background: #0d6efd;
        color: #fff;
        border: none;
        padding: 0.65rem 1.8rem;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
    }

    .btn-submit:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .alert-danger {
        background: #fff5f5;
        border: 1px solid #dc3545;
        border-radius: 8px;
        padding: 0.8rem 1rem;
        margin-bottom: 1.2rem;
        font-size: 0.85rem;
        color: #dc3545;
    }

    .alert-danger ul {
        padding-left: 1.2rem;
    }
</style>
@endsection

@section('content')

<div class="form-card">
    <div class="form-title">Edit Data of City</div>

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cities.store') }}" method="POST" novalidate>
        @csrf

        {{-- Row 1: First name & Last name --}}
        <div class="form-row">
            <div class="form-group">
                <label for="city_name"> City Name</label>
                <input
                    type="text"
                    id="city_name"
                    name="city_name"
                    value="{{ $city->city_name }}"
                    class="{{ $errors->has('city_name') ? 'is-invalid' : '' }}"
                    placeholder="Mark"
                >
                @error('city_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="code">City Code</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ $city->code }}"
                    class="{{ $errors->has('code') ? 'is-invalid' : '' }}"
                    placeholder="City Code"
                >
                @error('code')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Row 2: Username & City --}}
        <div class="form-row">
            

            
        </div>

        {{-- Row 3: State & Zip --}}
        

        {{-- Checkbox: Terms --}}
        <div class="form-check">
            <input
                type="checkbox"
                id="terms"
                name="terms"
                {{ old('terms') ? 'checked' : '' }}
            >
            <div class="check-wrapper">
                <label for="terms">Agree to terms and conditions</label>
                @error('terms')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="button" class="btn-submit" onclick="performUpdate('{{ $city->id }}')">Update City</button>
        
        <button type="button" class="btn-submit" onclick="window.location.href='{{ route('cities.index') }}'">Cancel</button>
    </form>
</div>

@endsection

@section('scripts')
<script>    
    function performUpdate(id) {
        let formData = new FormData();
        formData.append('city_name', document.getElementById('city_name').value);
        formData.append('code', document.getElementById('code').value);
        storeRoute('/dashboard/cities_update/' + id, formData);
            };
</script>
@endsection