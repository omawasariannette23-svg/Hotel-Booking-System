
@extends('layouts.app')

@section('title', 'Add Staff Account')

@section('content')

<div class="page-container">

    <div class="staff-create-page">

        <div class="staff-create-header">
            <h1>Add Staff Account</h1>
            <p>Create a new account for a hotel staff member.</p>
        </div>

        @if($errors->any())
            <div class="staff-alert staff-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.staff.store') }}" method="POST">

            @csrf

            <div class="staff-form-group">
                <label for="first_name">First Name</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name') }}"
                    placeholder="Enter first name"
                    required
                >
            </div>

            <div class="staff-form-group">
                <label for="last_name">Last Name</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    placeholder="Enter last name"
                    required
                >
            </div>

            <div class="staff-form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter email address"
                    required
                >
            </div>

            <div class="staff-form-group">
                <label for="password">Password</label>

                <div class="staff-password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >

                    <button
                        type="button"
                        class="staff-password-toggle"
                        onclick="toggleStaffPassword('password', this)"
                        aria-label="Show password"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="staff-form-group">
                <label for="password_confirmation">Confirm Password</label>

                <div class="staff-password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm password"
                        required
                    >

                    <button
                        type="button"
                        class="staff-password-toggle"
                        onclick="toggleStaffPassword('password_confirmation', this)"
                        aria-label="Show password"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="staff-form-actions">

                <button type="submit" class="create-staff-btn">
                    Create Staff Account
                </button>

                <a href="{{ route('admin.staff.index') }}" class="cancel-staff-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<script>
    function toggleStaffPassword(inputId, button) {

        const passwordInput = document.getElementById(inputId);

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        button.setAttribute(
            'aria-label',
            isHidden ? 'Hide password' : 'Show password'
        );
    }
</script>

@endsection
