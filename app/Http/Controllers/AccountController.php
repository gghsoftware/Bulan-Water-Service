<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q', ''));
        $role  = $request->query('role');
        $state = $request->query('status');

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('public_id', 'like', "%{$q}%")
                      ->orWhere('full_name', 'like', "%{$q}%")
                      ->orWhere('first_name', 'like', "%{$q}%")
                      ->orWhere('last_name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('address', 'like', "%{$q}%");
                });
            })
            ->when($role,  fn($q2) => $q2->where('role', $role))
            ->when($state, fn($q3) => $q3->where('status', $state))
            ->orderByRaw("COALESCE(NULLIF(full_name,''), CONCAT(COALESCE(last_name,''), ', ', COALESCE(first_name,'')))")
            ->paginate(15)
            ->withQueryString();

        // Force a safe, relative base for pagination (avoids malformed APP_URL)
        $users->withPath('/admin/accounts');

        return view('admin.manage_accounts', compact('users', 'q', 'role', 'state'));
    }

    public function create()
    {
        return view('admin.create_account');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'public_id' => ['nullable', 'regex:/^\d{4,6}$/', Rule::unique('users','public_id')],
            'full_name' => ['required','string','max:360'],
            'role'      => ['required', Rule::in(['admin','service_worker','user'])],
            'email'     => ['nullable','email:rfc,dns','max:320', Rule::unique('users','email')],
            'password'  => ['required','string','min:8'],
            'phone'     => ['nullable','string','max:32'],
            'address'   => ['nullable','string'],
            'photo'     => ['nullable','image','max:5120'],
        ]);

        $publicId = $data['public_id'] ?? $this->generatePublicId();
        $binId    = pack('H*', str_replace('-', '', (string) Str::uuid()));

        $user = new User();
        $user->id            = $binId;                 // binary(16)
        $user->public_id     = $publicId;              // digits only
        $user->role          = $data['role'];
        $user->status        = 'active';
        $user->email         = $data['email'] ?? null;
        $user->password_hash = Hash::make($data['password']);
        $user->full_name     = $data['full_name'];
        $user->phone         = $data['phone'] ?? null;
        $user->address       = $data['address'] ?? null;
        $user->save();

        if ($request->hasFile('photo')) {
            $request->file('photo')->store('avatars', 'public');
        }

        // Relative redirect to avoid malformed base URL
        return redirect( route('admin.accounts.index', [], false) )
            ->with('success', "Account created: {$user->public_id}");
    }

    public function edit(User $user)
    {
        return view('admin.edit_account', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'public_id' => ['required','regex:/^\d{4,6}$/', Rule::unique('users','public_id')->ignore($user->public_id,'public_id')],
            'full_name' => ['required','string','max:360'],
            'role'      => ['required', Rule::in(['admin','service_worker','user'])],
            'status'    => ['required', Rule::in(['active','inactive'])],
            'email' => ['nullable', 'email:rfc', 'max:320',
            Rule::unique('users','email')->ignore($user->public_id ?? null, 'public_id')
        ],
            'password'  => ['nullable','string','min:8'],
            'phone'     => ['nullable','string','max:32'],
            'address'   => ['nullable','string'],
            'photo'     => ['nullable','image','max:5120'],
        ]);

        $user->public_id = $data['public_id'];
        $user->role      = $data['role'];
        $user->status    = $data['status'];
        $user->email     = $data['email'] ?? null;
        $user->full_name = $data['full_name'];
        $user->phone     = $data['phone'] ?? null;
        $user->address   = $data['address'] ?? null;

        if (!empty($data['password'])) {
            $user->password_hash = Hash::make($data['password']);
        }

        $user->save();

        if ($request->hasFile('photo')) {
            $request->file('photo')->store('avatars','public');
        }

        return redirect(route('admin.accounts.index', [], false))
            ->with('success', "Account updated: {$user->public_id}");
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return redirect( route('admin.accounts.index', [], false) )
            ->with('success', "Status updated for {$user->public_id} ({$user->status}).");
    }

    public function destroy(User $user)
    {
        $pid = $user->public_id;
        $user->delete();

        return redirect( route('admin.accounts.index', [], false) )
            ->with('success', "Deleted account {$pid}.");
    }

    private function generatePublicId(): string
    {
        // unique 4–6 digit ID
        do {
            $id = (string) random_int(1000, 999999);
        } while (User::where('public_id', $id)->exists());
        return $id;
    }
}
