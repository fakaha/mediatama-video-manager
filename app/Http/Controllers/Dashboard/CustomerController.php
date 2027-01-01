<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::whereHas('role', function ($q) {
            $q->where('name', 'customer');
        });

        if ($request->search) {
            $customers->where(function ($q) use ($request) {
                $q->where('name', 'ILIKE', '%'.$request->search.'%')
                  ->orWhere('email', 'ILIKE', '%'.$request->search.'%');
            });
        }

        $data['customers'] = $customers->latest()->paginate(20);

        return view('pages.dashboard.customer.index', $data);
    }

    public function create()
    {
        return view('pages.dashboard.customer.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $customerRole = Role::where('name', 'customer')->firstOrFail();

        $data = $validator->validated();
        $data['role_id'] = $customerRole->id;
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if ($user) {
            return back()->with('success', 'Customer berhasil ditambahkan');
        }

        return back()->with('error', 'Customer gagal ditambahkan')->withInput();
    }

    public function edit(User $user)
    {
        $data['customer'] = $user;
        return view('pages.dashboard.customer.edit', $data);
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($user->update($data)) {
            return back()->with('success', 'Data customer berhasil diperbarui');
        }

        return back()->with('error', 'Data customer gagal diperbarui')->withInput();
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Customer berhasil dihapus');
    }
}
