<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // function check validasi role admin
    private function checkAdmin()
    {
        // check validasi role admin
        if (auth()->user()->role !== 'admin'){
            abort(response()->json([
                'status' => false,
                'message' => 'Akses hanya untuk admin'
            ], 403));
        }
    }

    // function 'index' => GET /users (tampilkan list semua user yang ada di database)
    public function index()
    {
        // GET /users
        $this->checkAdmin();
        return response()->json([
            'status' => true,
            'data' => User::all()
        ]);
    }

    // function 'store' => POST /users
    public function store(Request $request)
    {
        // POST /users
        // check admin
        $this->checkAdmin();

        // validasi request data yang akan diinput (data user baru) ke database
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        // memasukkan input data ke database kolom user (membuat user baru)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        // response jika data user baru berhasil dibuat dengan kode 201 (request ok)
        return response()->json([
            'status' => true,
            'message' => 'User berhasil dibuat',
            'data' => $user
        ], 201);
    }

    // function 'show' => GET /users/{id} (tampilkan satu user berdasarkan id)
    public function show($id)
    {
        // GET /users/{id}
        // check admin
        $this->checkAdmin();

        // cari user berdasarkan id
        $user = User::find($id);

        // check apakah user ada (404: response jika user tidak ada atau tidak ditemukan)
        if (!$user){
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // response dengan pesan list user jika ditemukan berdasarkan id
        return response()->json([
            'status' => true,
            'data' => $user
        ]);
    }

    // function 'update' => PUT /users/{id} (update data user berdasarkan id)
    public function update(Request $request, $id)
    {
        // PUT /users/{id}
        // check admin
        $this->checkAdmin();

        // cari user berdasarkan id
        $user = User::find($id);
        
        // check apakah user ada (404: response jika user tidak ada atau tidak ditemukan)
        if (!$user){
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // input update data yang diubah untuk dimasukkan ke dalam database 
        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
            'role' => $request->role ?? $user->role
        ]);

        // response dengan pesan jika data sudah berhasil diubah pada database
        return response()->json([
            'status' => true,
            'message' => 'User berhasil diupdate',
            'data' => $user
        ]);
    }

    // function 'destroy' => DELETE /users/{id} (hapus data user berdasarkan id)
    public function destroy($id)
    {
        // DELETE /users/{id}
        // check admin
        $this->checkAdmin();

        // cari user berdasarkan id
        $user = User::find($id);

        // check apakah user ada (404: response jika user tidak ada atau tidak ditemukan)
        if (!$user){
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // hapus data user yang ada di database berdasarkan id yang dipilih
        $user->delete();

        // response dengan pesan jika data user di database sudah dihapus berdasarkan id
        return response()->json([
            'status' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }
}
