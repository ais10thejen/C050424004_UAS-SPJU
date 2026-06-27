<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Handle authenticating mobile requests.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'data' => $validator->errors(),
                'message' => 'Validation error.'
            ], 422);
        }

        $identifier = $request->input('identifier');
        $password = $request->input('password');

        // 1. Check Mahasiswa (Student) table first
        $mahasiswa = Mahasiswa::where('nim', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if ($mahasiswa && Hash::check($password, $mahasiswa->password)) {
            $token = $mahasiswa->createToken('mahasiswa-token')->plainTextToken;
            return response()->json([
                'success' => true,
                'data' => [
                    'token' => $token,
                    'role' => 'mahasiswa',
                    'user' => [
                        'id' => $mahasiswa->id,
                        'nama' => $mahasiswa->nama,
                        'nim' => $mahasiswa->nim,
                        'email' => $mahasiswa->email,
                        'no_hp' => $mahasiswa->no_hp,
                    ]
                ],
                'message' => 'Login successful.'
            ]);
        }

        // 2. Check Dosen (Lecturer) table next
        $dosen = Dosen::where('nidn', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if ($dosen && Hash::check($password, $dosen->password)) {
            $token = $dosen->createToken('dosen-token')->plainTextToken;
            return response()->json([
                'success' => true,
                'data' => [
                    'token' => $token,
                    'role' => 'dosen',
                    'user' => [
                        'id' => $dosen->id,
                        'nama' => $dosen->nama,
                        'nidn' => $dosen->nidn,
                        'email' => $dosen->email,
                        'no_hp' => $dosen->no_hp,
                    ]
                ],
                'message' => 'Login successful.'
            ]);
        }

        // 3. Unauthorized
        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Invalid credentials.'
        ], 401);
    }

    /**
     * Handle logging out mobile requests.
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $user->currentAccessToken()->delete();

            $role = $user instanceof Mahasiswa ? 'mahasiswa' : 'dosen';

            return response()->json([
                'success' => true,
                'data' => [
                    'role' => $role
                ],
                'message' => 'Logged out successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'User session not found.'
        ], 401);
    }
}
