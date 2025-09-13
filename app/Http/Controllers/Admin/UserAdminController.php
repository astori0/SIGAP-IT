<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAdminController extends Controller
{
    public function index(Request $r) {
        $users = User::query()
          ->when($r->term, fn($q)=>$q->where(fn($w)=>$w
                ->where('name','like','%'.$r->term.'%')
                ->orWhere('email','like','%'.$r->term.'%')))
          ->when($r->role, fn($q)=>$q->where('role',$r->role))
          ->when($r->active !== null, fn($q)=>$q->where('is_active', (int)$r->active))
          ->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create() {
        $user = new User();
        return view('admin.users.create', compact('user'));
    }

    public function store(UserStoreRequest $req) {
        $data = $req->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = (bool)($data['is_active'] ?? true);
        User::create($data);
        return redirect()->route('admin.users.index')->with('ok','Akun dibuat.');
    }

    public function edit(User $user) {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserUpdateRequest $req, User $user) {
        // hindari menonaktifkan diri sendiri
        if ($req->user()->id === $user->id && $req->filled('is_active') && !$req->boolean('is_active')) {
            return back()->withErrors(['is_active'=>'Tidak bisa menonaktifkan akun sendiri.'])->withInput();
        }

        $data = $req->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = (bool)($data['is_active'] ?? $user->is_active);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('ok','Akun diperbarui.');
    }

    public function destroy(Request $req, User $user) {
        if ($req->user()->id === $user->id) return back()->withErrors(['delete'=>'Tidak bisa menghapus akun sendiri.']);
        $user->delete();
        return redirect()->route('admin.users.index')->with('ok','Akun dihapus.');
    }

    public function resetPassword(Request $req, User $user) {
        if ($req->user()->id === $user->id) return back()->withErrors(['reset'=>'Tidak bisa reset password akun sendiri.']);
        $new = Str::password(12); // Laravel 10
        $user->update(['password'=>Hash::make($new)]);
        return back()->with('ok', "Password baru untuk {$user->email}: $new");
    }
}

