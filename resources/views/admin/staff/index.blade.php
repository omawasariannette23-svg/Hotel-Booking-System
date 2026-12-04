
@extends('layouts.app')

@section('title', 'Manage Staff Accounts')

@section('content')

<div class="page-container">

    <div class="staff-management-page">

        <div class="staff-page-header">

            <div>
                <h1>Manage Staff Accounts</h1>
                <p>View and manage the hotel's registered staff members.</p>
            </div>

            <a href="{{ route('admin.staff.create') }}" class="add-staff-btn">
                + Add Staff Account
            </a>

        </div>

        @if(session('success'))
            <div class="staff-alert staff-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="staff-alert staff-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="staff-table-container">

            <table class="staff-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($staff as $member)

                        <tr>
                            <td class="staff-name">
                                {{ $member->first_name }}
                                {{ $member->last_name }}
                            </td>

                            <td>{{ $member->email }}</td>

                            <td>
                                <span class="staff-role">
                                    {{ ucfirst($member->role) }}
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.staff.destroy', $member->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this staff account?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-staff-btn">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="staff-empty">
                                No staff accounts registered yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="staff-pagination">
            {{ $staff->links() }}
        </div>

        <a href="{{ route('admin.dashboard') }}" class="staff-back-link">
            ← Back to Dashboard
        </a>

    </div>

</div>

@endsection
