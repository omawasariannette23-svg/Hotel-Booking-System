@extends('layouts.app')

@section('title', 'Change Password | L’Arikabel Hotel')

@section('content')

    <style>
        .password-container {
            max-width: 550px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .password-container h2 {
            color: #183b56;
            font-family: Georgia, serif;
            margin-bottom: 10px;
        }

        .password-description {
            color: #777;
            margin-bottom: 25px;
        }

        .password-group {
            margin-bottom: 20px;
        }

        .password-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #183b56;
        }

        .password-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .password-group input:focus {
            outline: none;
            border-color: #183b56;
        }

        .password-error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        .password-success {
            background: #e8f5e9;
            color: #256b35;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .password-button {
            width: 100%;
            padding: 13px;
            background: #183b56;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .password-button:hover {
            background: #24516d;
        }

        .password-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #183b56;
            text-decoration: none;
        }
    </style>

    <div class="password-container">

        <h2>Change Password</h2>

        <p class="password-description">
            Update your account password to keep your account secure.
        </p>

        @if (session('success'))
            <div class="password-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('account.password.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="password-group">
                <label for="current_password">Current Password</label>

                <input type="password" id="current_password" name="current_password" required>

                @error('current_password')
                    <p class="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="password-group">
                <label for="password">New Password</label>

                <input type="password" id="password" name="password" required>

                @error('password')
                    <p class="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="password-group">
                <label for="password_confirmation">Confirm New Password</label>

                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="password-button">
                UPDATE PASSWORD
            </button>

        </form>

        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="password-back">
            Back to Dashboard
        </a>

    </div>

@endsection