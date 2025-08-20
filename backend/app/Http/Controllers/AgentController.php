<?php

namespace App\Http\Controllers;

use App\Models\AgentTimeTracking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class AgentController extends Controller
{
    public function checkIn(Request $request)
    {
        $timeTracking = AgentTimeTracking::create([
            'agent_id' => $request->user()->id,
            'check_in' => now(),
        ]);

        return response()->json($timeTracking);
    }

    public function checkOut(Request $request)
    {
        $timeTracking = AgentTimeTracking::where('agent_id', $request->user()->id)
            ->whereNull('check_out')
            ->latest()
            ->first();

        if ($timeTracking) {
            $timeTracking->update(['check_out' => now()]);
            return response()->json($timeTracking);
        }

        return response()->json(['message' => 'No active check-in found'], 404);
    }

    public function getActiveAgents()
    {
        $activeAgents = AgentTimeTracking::with('agent')
            ->whereNull('check_out')
            ->get();

        return response()->json($activeAgents);
    }

    public function index()
    {
        // Fetch all users
        $users = User::all();
        return response()->json(['success' => true, 'users' => $users]);
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:serveur,caissier,livreur',
        ]);

        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return response()->json(['success' => true, 'message' => 'User created successfully', 'user' => $user], 201);
    }

    public function update(Request $request, User $user)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:serveur,caissier,livreur',
        ]);

        // Update the user
        $user->update($validated);

        return response()->json(['message' => 'User updated successfully', 'user' => $user]);
    }

    public function destroy(User $user)
    {
        // Delete the user
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}