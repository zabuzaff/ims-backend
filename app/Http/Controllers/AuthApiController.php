<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthApiController extends BaseApiController
{
    public function register(Request $request)
    {
        try {
            DB::beginTransaction();
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            DB::commit();

            return $this->success($user, 'User successfully registered!');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage());
        }
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $user = User::where('email', $request->input('email'))->first();

            if (!$user || !Hash::check($request->input('password'), $user->password)) {
                return $this->error('Invalid credentials', 401, [
                    'email' => ['These credentials do not match our records.'],
                ]);
            }

            $token = $user->createToken('api')->plainTextToken;

            return $this->success([
                'user' => $this->formatUser($user),
                'token' => $token,
            ], 'Login successful.');
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function me(Request $request)
    {
        return $this->success([
            'user' => $this->formatUser($request->user()),
        ], 'User fetched successfully.');
    }

    public function logout(Request $request)
    {
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return $this->success([], 'Logged out');
    }

    public function changePassword(Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'password' => 'required|string|min:8',
                'new_password' => 'required|string|min:8',
            ]);

            $user = User::findOrFail(auth()->user()->id);

            if (!Hash::check($request->password, $user->password)) {
                return $this->error('Invalid password');
            }

            $user->update([
                'password' => $request->new_password,
            ]);

            DB::commit();

            return $this->success([], 'Password updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage());
        }
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }
}
