<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TranslationRequest;
use App\Models\UserRole;
use App\Models\UserRoleLookup;
use App\Models\ActivityLog;

class AdminController extends Controller
{
    public function dashboard()
    {
        $allRequests = TranslationRequest::with(['status', 'sourceLang', 'targetLang', 'submitter'])
            ->orderByDesc('created_at')
            ->get();

        $users = UserRole::with('role')->orderBy('employee_id')->get();
        $roles = UserRoleLookup::all();

        $activityLogs = ActivityLog::with('employee')
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        $stats = [
            'pending' => TranslationRequest::where('status_id', 1)->count(),
            'approved' => TranslationRequest::where('status_id', 2)->count(),
            'rejected' => TranslationRequest::where('status_id', 3)->count(),
            'resolved' => TranslationRequest::where('status_id', 4)->count(),
        ];

        return view('admin', [
            'allRequests' => $allRequests,
            'users' => $users,
            'roles' => $roles,
            'activityLogs' => $activityLogs,
            'stats' => $stats,
        ]);
    }

    public function index()
    {
        $requests = TranslationRequest::with(['status', 'submitter'])->get();
        return response()->json($requests);
    }

    public function users()
    {
        $users = UserRole::with('role')->get();
        return response()->json($users);
    }

    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|max:20|unique:user_roles,employee_id',
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:user_roles,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:user_role_lookups,role_id',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        UserRole::create($validated);

        return redirect('/admin')->with('success', 'User created successfully.');
    }

    public function deleteUser($employee_id)
    {
        $user = UserRole::findOrFail($employee_id);
        $user->delete();

        return redirect('/admin')->with('success', 'User deleted successfully.');
    }
}