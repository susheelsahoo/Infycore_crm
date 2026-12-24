<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Requests\Users\UserIndexRequest;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    public function index(UserIndexRequest $request): View
    {
        $filters = $request->validated();
        $users = User::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, fn ($query, string $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('is_active', $status === 'active'))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'admins' => User::where('role', 'admin')->where('is_active', true)->count(),
        ];

        return view('users.index', compact('users', 'counts', 'filters'));
    }

    public function create(): View
    {
        $managers = User::query()->where('role', 'manager')->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('users.create', compact('managers'));
    }

    public function store(StoreUserRequest $request, UserManagementService $service): RedirectResponse
    {
        $user = $service->create($request->user(), $request->validated());
        $service->recordPasswordSetupLinkRequest($request->user(), $user);

        $message = $this->requestPasswordSetupLink($user->email)
            ? 'User created. A password setup link was requested for their email.'
            : 'User created, but the setup email could not be sent. Check mail settings and try again.';

        return redirect()->route('users.index')->with('status', $message);
    }

    public function edit(User $user): View
    {
        $managers = User::query()->where('role', 'manager')->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('users.edit', compact('user', 'managers'));
    }

    public function update(UpdateUserRequest $request, User $user, UserManagementService $service): RedirectResponse
    {
        $service->update($request->user(), $user, $request->validated());

        return redirect()->route('users.index')->with('status', 'User account updated.');
    }

    public function sendPasswordSetupLink(Request $request, User $user, UserManagementService $service): RedirectResponse
    {
        $service->recordPasswordSetupLinkRequest($request->user(), $user);

        $message = $this->requestPasswordSetupLink($user->email)
            ? 'A password setup link was requested for '.$user->email.'.'
            : 'The setup email could not be sent. Check mail settings and try again.';

        return redirect()->route('users.index')->with('status', $message);
    }

    private function requestPasswordSetupLink(string $email): bool
    {
        try {
            return Password::sendResetLink(['email' => $email]) === Password::RESET_LINK_SENT;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
