<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ResetUserPasswordRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\District;
use App\Models\Lgu;
use App\Models\Office;
use App\Models\Province;
use App\Models\Role;
use App\Models\User;
use App\Services\User\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {
    }

    public function index(
        Request $request
    ): View {
        $this->authorize('viewAny', User::class);

        $query = User::query()
            ->with([
                'office',
                'role',
                'province',
                'district',
                'lgu',
            ]);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('username', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->integer('role')) {
            $query->where('role_id', $roleId);
        }

        if ($officeId = $request->integer('office')) {
            $query->where('office_id', $officeId);
        }

        if ($status = $request->input('status')) {
            if (in_array($status, [
                AccountStatus::ACTIVE->value,
                AccountStatus::INACTIVE->value,
            ], true)) {
                $query->where('status', $status);
            }
        }

        $users = $query
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,

            'roles' => Role::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'offices' => Office::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view(
            'admin.users.create',
            $this->formData()
        );
    }

    public function store(
        StoreUserRequest $request
    ): RedirectResponse {
        $user = $this->userService->create(
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('admin.users.edit', $user)
            ->with(
                'success',
                'User account created successfully.'
            );
    }

    public function edit(
        User $user
    ): View {
        $this->authorize('update', $user);

        return view(
            'admin.users.edit',
            [
                ...$this->formData(),
                'user' => $user,
            ]
        );
    }

    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        $this->userService->update(
            $user,
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('admin.users.edit', $user)
            ->with(
                'success',
                'User account updated successfully.'
            );
    }

    public function activate(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorize('deactivate', $user);

        $this->userService->setStatus(
            $user,
            AccountStatus::ACTIVE->value,
            $request->user()
        );

        return back()->with(
            'success',
            'User account activated.'
        );
    }

    public function deactivate(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorize('deactivate', $user);

        $this->userService->setStatus(
            $user,
            AccountStatus::INACTIVE->value,
            $request->user()
        );

        return back()->with(
            'success',
            'User account deactivated.'
        );
    }

    public function resetPassword(
        ResetUserPasswordRequest $request,
        User $user
    ): RedirectResponse {
        $this->userService->resetPassword(
            $user,
            $request->validated('password'),
            $request->user()
        );

        return back()->with(
            'success',
            'User password reset successfully.'
        );
    }

    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->authorize('delete', $user);

        $this->userService->delete(
            $user,
            $request->user()
        );

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User account removed.'
            );
    }

    private function formData(): array
    {
        return [
            'roles' => Role::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'offices' => Office::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'provinces' => Province::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'districts' => District::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'lgus' => Lgu::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ];
    }
}