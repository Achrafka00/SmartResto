<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required_without_all:badge_id,qr_code|email',
                'password' => 'required_with:email',
                'badge_id' => 'required_without_all:email,qr_code',
                'qr_code' => 'required_without_all:email,badge_id',
            ]);

            $user = null;

            if (isset($credentials['email'])) {
                if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
                    $user = Auth::user();
                }
            } elseif (isset($credentials['badge_id'])) {
                $user = User::where('badge_id', $credentials['badge_id'])
                    ->where('is_active', true)
                    ->first();
            } elseif (isset($credentials['qr_code'])) {
                $user = User::where('qr_code', $credentials['qr_code'])
                    ->where('is_active', true)
                    ->first();
            }

            if (!$user || !$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials or inactive account'
                ], 401);
            }

            // Update last login
            $user->update([
                'last_login' => Carbon::now()
            ]);

            // Create new token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'last_login' => $user->last_login
                ],
                'token' => $token,
                'permissions' => $this->getPermissions($user)
            ]);

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during login'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during logout'
            ], 500);
        }
    }

    public function user(Request $request)
    {
        try {
            $user = $request->user();
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'last_login' => $user->last_login
                ],
                'permissions' => $this->getPermissions($user)
            ]);
        } catch (\Exception $e) {
            Log::error('User fetch error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching user data'
            ], 500);
        }
    }

    private function getPermissions($user)
    {
        $permissions = [];
        
        switch ($user->role) {
            case 'admin':
                $permissions = [
                    'manage_users',
                    'manage_products',
                    'manage_categories',
                    'manage_orders',
                    'view_dashboard',
                    'manage_settings'
                ];
                break;
            case 'cashier':
                $permissions = [
                    'manage_orders',
                    'view_dashboard',
                    'process_payments'
                ];
                break;
            case 'waiter':
                $permissions = [
                    'create_orders',
                    'view_orders',
                    'update_orders'
                ];
                break;
            case 'kitchen':
                $permissions = [
                    'view_orders',
                    'update_order_status'
                ];
                break;
            case 'delivery':
                $permissions = [
                    'view_orders',
                    'update_delivery_status'
                ];
                break;
        }

        return $permissions;
    }
}