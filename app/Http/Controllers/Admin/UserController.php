<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $query = User::query()->with(['customer', 'admin']);

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::query()->create([
                'name' => $request->string('name')->trim()->value(),
                'email' => strtolower(trim((string) $request->input('email'))),
                'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
                'password' => (string) $request->input('password'),
                'role' => $request->input('role'),
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncProfile($user);

            $this->audit->record('user.created', $user, null, $user->only(['name', 'email', 'role', 'is_active']));

            return $user;
        });

        return back()->with('success', 'Pengguna ' . $user->name . ' dibuat.');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id && $request->input('role') !== 'admin') {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        DB::transaction(function () use ($request, $user) {
            $old = $user->only(['name', 'email', 'role', 'is_active']);

            $data = [
                'name' => $request->string('name')->trim()->value(),
                'email' => strtolower(trim((string) $request->input('email'))),
                'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
                'role' => $request->input('role'),
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $data['password'] = (string) $request->input('password');
            }

            $user->update($data);
            $this->syncProfile($user);

            $this->audit->record('user.updated', $user, $old, $user->only(['name', 'email', 'role', 'is_active']));
        });

        return back()->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        if ($user->customer?->orders()->exists()) {
            $user->update(['is_active' => false]);
            $user->delete();

            return back()->with('success', 'Akun pernah bertransaksi, jadi dinonaktifkan (soft delete).');
        }

        $user->update(['is_active' => false]);
        $user->delete();
        $this->audit->record('user.deleted', $user, ['name' => $user->name], null);

        return back()->with('success', 'Akun dinonaktifkan.');
    }

    private function syncProfile(User $user): void
    {
        if ($user->role === 'admin') {
            Admin::query()->firstOrCreate(['user_id' => $user->id]);
            $user->customer()->delete();
        } else {
            Customer::query()->firstOrCreate(['user_id' => $user->id]);
            $user->admin()->delete();
        }
    }
}
