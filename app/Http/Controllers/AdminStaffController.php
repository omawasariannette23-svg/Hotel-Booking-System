<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class AdminStaffController extends Controller
{
    // View all staff accounts
    public function index()
    {
        $staff = User::where('role', 'staff')
            ->orderBy('last_name')
            ->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    // Show the create staff account form
    public function create()
    {
        return view('admin.staff.create');
    }

    // Save a new staff account
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $staff = new User();

        $staff->first_name = $validated['first_name'];
        $staff->last_name = $validated['last_name'];
        $staff->email = $validated['email'];
        $staff->password = Hash::make($validated['password']);
        $staff->role = 'staff';

        $staff->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff account created successfully!');
    }

    // Delete a staff account
    public function destroy($id)
    {
        $staff = User::where('role', 'staff')
            ->findOrFail($id);

        if ($staff->id === Auth::id()) {
            return back()->with(
                'error',
                'You cannot delete your own account.'
            );
        }

        try {
            $staff->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'This staff account cannot be deleted because it has related records.'
            );
        }

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff account deleted successfully!');
    }
}


