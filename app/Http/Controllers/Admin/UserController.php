<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Activity;
use App\Support\AdminAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $role = is_string($request->query('role')) ? $request->query('role') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $users = User::query()
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
            ))
            ->when(array_key_exists($role, AdminAccess::ROLES), fn($query) => $query->where('role', $role))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn($query) => $query->where('is_active', false))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'status' => $status,
            'roles' => AdminAccess::ROLES,
            'total' => User::count(),
            'matrix' => $this->matrix(),
        ]);
    }

    public function create(): View
    {
        $user = new User();
        $user->forceFill(['role' => 'editor', 'is_active' => true]);

        return view('admin.users.form', ['user' => $user, 'roles' => AdminAccess::ROLES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = new User();
        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ])->save();

        Activity::log('user_created', "Created admin user {$user->email} ({$user->role})", $user, ['role' => $user->role]);

        return redirect()->route('admin.users.edit', $user)->with('success', 'User created. Share the password with them safely and ask them to change it from "My Account".');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'roles' => AdminAccess::ROLES]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        $active = $request->boolean('is_active');
        $isSelf = $request->user()->id === $user->id;

        // You can never lock yourself out.
        if ($isSelf && ($data['role'] !== $user->role || ! $active)) {
            throw ValidationException::withMessages([
                'role' => 'You cannot change your own role or deactivate your own account. Ask another Super Admin to do it.',
            ]);
        }

        // There must always be one active Super Admin left.
        $losesSuperAdmin = $user->role === 'super_admin' && $user->is_active
            && ($data['role'] !== 'super_admin' || ! $active);

        if ($losesSuperAdmin && User::where('role', 'super_admin')->where('is_active', true)->where('id', '!=', $user->id)->doesntExist()) {
            throw ValidationException::withMessages(['role' => 'There must always be at least one active Super Admin.']);
        }

        $oldRole = $user->role;
        $wasActive = (bool) $user->is_active;

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'is_active' => $active,
        ]);

        $passwordChanged = filled($data['password'] ?? null);

        if ($passwordChanged) {
            $user->password = Hash::make($data['password']);
            $user->setRememberToken(Str::random(60));
        }

        $user->save();

        // A new password or a deactivation signs the person out everywhere, right away.
        if ($passwordChanged || ($wasActive && ! $active)) {
            $this->endSessions($user);
        }

        Activity::log('user_updated', "Updated admin user {$user->email}", $user);

        if ($oldRole !== $user->role) {
            Activity::log('user_role_changed', "Changed role of {$user->email} from {$oldRole} to {$user->role}", $user, ['from' => $oldRole, 'to' => $user->role]);
        }
        if ($wasActive && ! $active) {
            Activity::log('user_deactivated', "Deactivated admin user {$user->email}", $user);
        } elseif (! $wasActive && $active) {
            Activity::log('user_reactivated', "Reactivated admin user {$user->email}", $user);
        }
        if ($passwordChanged) {
            Activity::log('user_password_reset', "Reset the password of {$user->email}", $user);
        }

        return redirect()->route('admin.users.edit', $user)->with('success', 'User saved.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'role' => ['required', Rule::in(array_keys(AdminAccess::ROLES))],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(12)->letters()->numbers()],
        ], [
            'email.unique' => 'Another user already has this email address.',
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + - and brackets only).',
            'role.in' => 'Please choose one of the listed roles.',
            'password.required' => 'Please set a password for the new user.',
            'password.confirmed' => 'The two passwords do not match.',
            'password.min' => 'The password must be at least 12 characters.',
            'password.letters' => 'The password must contain letters.',
            'password.numbers' => 'The password must contain numbers.',
        ]);

        return $data;
    }

    private function endSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }

    /** Which role can open which module, for the reference table. */
    private function matrix(): array
    {
        $rows = [];

        foreach (AdminAccess::MODULES as $key => $module) {
            if ($key === 'dashboard') {
                continue;
            }

            $access = [];
            foreach (array_keys(AdminAccess::ROLES) as $role) {
                $access[$role] = AdminAccess::allows($role, $key);
            }

            $rows[] = ['label' => $module['label'], 'access' => $access];
        }

        return $rows;
    }
}
