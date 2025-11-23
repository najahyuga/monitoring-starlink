<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

// use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function viewLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $username = $request->input('username');
            $password = $request->input('password');

            Log::debug('Login attempt received.', ['username' => $username]);

            // Cari user by username
            $user = User::where('username', $username)->first();

            if ($user) {
                Log::debug('User found.', ['id' => $user->id, 'username' => $user->username]);

                $storedPassword = $user['password'];

                $salt = hash('sha256', '1234567890abcdefb1234567890abcdefb1234567890abcdefb1234567890abcdef');
                $inputPasswordHash = $salt . bin2hex(hash_pbkdf2('sha512', $password, $salt, 100000, 64, true));
                Log::debug('Password hash compare.', ['input_hash' => $inputPasswordHash, 'stored_hash' => $storedPassword]);

                Log::debug('Password hash generated for input.');

                if (hash_equals($storedPassword, $inputPasswordHash)) {
                    Log::debug('Password match success.');

                    $allowedRoles = [env('SUPERUSER'), env('ADMINROLES'), env('USERROLES')];
                    $rolesArray = explode(',', str_replace(['{', '}'], '', $user['roles']));

                    if (array_intersect($allowedRoles, $rolesArray)) {
                        Log::debug('User roles validated.', ['roles' => $rolesArray]);

                        session([
                            'id' => $user->id,
                            'username' => $user->username,
                            'email' => $user->email,
                            'roles' => $rolesArray,
                            'role' => $user->role,
                            'isLoggedIn' => true
                        ]);

                        Auth::loginUsingId($user->id);

                        Log::info('User login success.', ['id' => $user->id, 'username' => $user->username]);

                        return redirect()->route('index')->with('success', 'Login Berhasil');
                    } else {
                        Log::warning('Role not allowed for login.', ['roles' => $rolesArray, 'allowed' => $allowedRoles]);
                        return redirect('/')->with('error', 'Role tidak diizinkan untuk login.');
                    }
                } else {
                    Log::warning('Password mismatch for user.', ['username' => $username]);
                    return redirect('/')->with('error', 'Username atau password salah.');
                }
            } else {
                Log::warning('Username not found.', ['username' => $username]);
                return redirect('/')->with('error', 'Username atau password salah.');
            }
        }
        return view('auth.login');
    }

    public function logout(Request $request)
    {
        // Menghapus semua data session
        session()->flush();

        // Menampilkan SweetAlert dan mengarahkan kembali ke halaman login
        return redirect('/')->with('success', 'Anda Berhasil Keluar!');
    }

    public function viewRegistration()
    {
        try {
            $rolesToCheck = [
                env('SUPERUSER'),
                env('ADMINROLES'),
                env('USERROLES'),
            ];

            $users = User::all()->filter(function ($user) use ($rolesToCheck) {
                // filter untuk adminpayslip@gmail.com
                if ($user->email === 'adminpayslip@gmail.com' && $user->username === 'admin') {
                    return false;
                }

                // Handle null roles
                if ($user->roles === null) {
                    return false;
                }

                // Convert roles to array
                if (is_string($user->roles)) {
                    $rolesString = trim($user->roles, '{}');
                    $userRoles = array_map('trim', explode(',', $rolesString));
                } else {
                    $userRoles = (array)$user->roles; // Pastikan selalu array
                }

                return count(array_intersect($rolesToCheck, $userRoles)) > 0;
            });

            return view('registrasi.index', compact('users'));
        } catch (\Throwable $th) {
            Log::error('Gagal ambil user untuk manajemen akun Starlink', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);

            return back()->with('error', 'Gagal menampilkan data user.');
        }
    }

    public function storeUser(Request $request)
    {
        // Ambil roles yang diperbolehkan dari .env
        $allowedRoles = [
            env('SUPERUSER'),
            env('ADMINROLES'),
            env('USERROLES'),
        ];

        // Step 1: Validasi input
        $validator = Validator::make($request->all(), [
            'username'  => 'required|string|max:255',
            // 'email' => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'roles'     => 'required|string',
        ], [
            'username.required'     => 'Username wajib diisi.',
            // 'email.required' => 'Email wajib diisi.',
            // 'email.unique' => 'Email sudah digunakan.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'roles.required'        => 'Roles wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Step 2: Validasi roles yang dipilih harus ada di allowedRoles
        if (!in_array($request->roles, $allowedRoles)) {
            return redirect()->back()->withErrors(['roles' => 'Role yang dipilih tidak valid.'])->withInput();
        }

        $salt = hash('sha256', '1234567890abcdefb1234567890abcdefb1234567890abcdefb1234567890abcdef');
        $passwordHash = $salt . bin2hex(hash_pbkdf2('sha512', $request->password, $salt, 100000, 64, true));
        Log::debug('Password hashed for store.', ['hashed_password' => $passwordHash]);

        DB::beginTransaction();
        try {
            User::create([
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => $passwordHash,
                'roles'     => '{' . $request->roles . '}',
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Tambah user error: ' . $e->getMessage());

            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan, coba lagi nanti.']);
        }
    }

    public function updateManagementUsers(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $allowedRoles = [
            env('SUPERUSER'),
            env('ADMINROLES'),
            env('USERROLES'),
        ];

        // Validasi data
        $validator = Validator::make($request->all(), [
            'username'  => 'required|string|max:255',
            'password'  => 'nullable|string|min:8|confirmed',
            'roles'     => 'required|string',
        ], [
            'username.required'     => 'Username wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'roles.required'        => 'Roles wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Validasi roles yang dikirim harus termasuk di allowedRoles
        if (!in_array($request->roles, $allowedRoles)) {
            return redirect()->back()->withErrors(['roles' => 'Role yang dipilih tidak valid.'])->withInput();
        }

        try {
            DB::beginTransaction();

            $user->username = $request->username;

            // Ambil semua roles user sekarang
            $existingRoles = is_string($user->roles)
                ? explode(',', trim($user->roles, '{}'))
                : (array) $user->roles;

            // Bersihkan semua spasi dari roles
            $existingRoles = array_map('trim', $existingRoles);

            // Buat array baru, hapus role dari allowedRoles yang lama (jika ada)
            $filteredRoles = array_filter($existingRoles, function ($role) use ($allowedRoles) {
                return !in_array($role, $allowedRoles);
            });

            // Tambahkan role baru dari request
            $filteredRoles[] = $request->roles;

            // Hilangkan duplikat (jaga-jaga)
            $finalRoles = array_unique($filteredRoles);

            // Simpan ulang roles dengan format string {role1,role2}
            $user->roles = '{' . implode(',', $finalRoles) . '}';

            // Cek jika password diisi, baru update
            if (!empty($request->password)) {
                $salt = hash('sha256', '1234567890abcdefb1234567890abcdefb1234567890abcdefb1234567890abcdef');
                $passwordHash = $salt . bin2hex(hash_pbkdf2('sha512', $request->password, $salt, 100000, 64, true));
                $user->password = $passwordHash;

                Log::debug('Password updated for user.', ['user_id' => $user->id]);
            }

            $user->save();

            DB::commit();

            return redirect()->back()->with('success', 'User berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update user error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan, coba lagi nanti.']);
        }
    }
}
