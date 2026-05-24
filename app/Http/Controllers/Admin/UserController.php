<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // =============================
    // Danh sách user
    // =============================
    public function index(Request $request)
    {
        $query = User::query();

        // Tìm kiếm
        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%')
                  ->orWhere('email', 'like', '%' . $request->keyword . '%');
        }

        $users = $query->latest()->paginate(5);

        return view('admin.users.index', compact('users'));
    }

    // =============================
    // Đổi role
    // =============================
    public function updateRole($id)
    {
        $user = User::findOrFail($id);

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return back()->with('success', 'Đã cập nhật role!');
    }

    // =============================
    // Xóa user
    // =============================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể xóa admin!');
        }

        $user->delete();

        return back()->with('success', 'Xóa user thành công!');
    }
}
