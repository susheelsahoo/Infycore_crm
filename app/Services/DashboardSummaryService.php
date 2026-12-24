<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Queries\VisibleCustomers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardSummaryService
{
    public function __construct(private readonly VisibleCustomers $visibleCustomers) {}

    /** @return array<string, mixed> */
    public function forUser(User $user): array
    {
        $visible = $this->visibleCustomers->forUser($user);
        $customersCount = (clone $visible)->count();
        $activeCustomersCount = (clone $visible)->where('status', 'active')->count();
        $unassignedCustomersCount = (clone $visible)->where('status', 'active')->whereDoesntHave('activeAssignments')->count();

        $metrics = [
            ['label' => $user->role === 'executive' ? 'My customers' : 'Customers', 'value' => $customersCount, 'hint' => 'Records you can access', 'tone' => 'blue', 'icon' => 'people'],
            ['label' => 'Active customers', 'value' => $activeCustomersCount, 'hint' => 'Currently active', 'tone' => 'green', 'icon' => 'check'],
        ];

        if ($user->role === 'admin') {
            $metrics[] = ['label' => 'Awaiting assignment', 'value' => $unassignedCustomersCount, 'hint' => 'No active executive assigned', 'tone' => 'amber', 'icon' => 'clock'];
            $metrics[] = ['label' => 'Active team members', 'value' => User::query()->where('is_active', true)->count(), 'hint' => 'Across all roles', 'tone' => 'violet', 'icon' => 'team'];
            $teamCount = User::query()->where('is_active', true)->where('role', 'manager')->count();
            $teamCaption = 'Managers';
        } elseif ($user->role === 'manager') {
            $metrics[] = ['label' => 'Awaiting assignment', 'value' => $unassignedCustomersCount, 'hint' => 'Created by you or your team', 'tone' => 'amber', 'icon' => 'clock'];
            $directReportsCount = $user->directReports()->where('is_active', true)->count();
            $metrics[] = ['label' => 'Active executives', 'value' => $directReportsCount, 'hint' => 'Your direct reports', 'tone' => 'violet', 'icon' => 'team'];
            $teamCount = $directReportsCount;
            $teamCaption = 'Active direct reports';
        } else {
            $pendingSubmittedCount = Customer::query()->where('created_by', $user->id)
                ->whereDoesntHave('activeAssignments')->where('status', 'active')->count();
            $metrics[] = ['label' => 'Awaiting assignment', 'value' => $pendingSubmittedCount, 'hint' => 'Customers you submitted', 'tone' => 'amber', 'icon' => 'clock'];
            $metrics[] = ['label' => 'Added this month', 'value' => (clone $visible)->where('created_at', '>=', now()->startOfMonth())->count(), 'hint' => 'New assigned customers', 'tone' => 'violet', 'icon' => 'spark'];
            $teamCount = null;
            $teamCaption = null;
        }

        $recentCustomers = (clone $visible)->where('status', 'active')
            ->withCount(['activeAssignments' => fn ($query) => $query->when(
                $user->role === 'executive',
                fn ($assignments) => $assignments->where('executive_id', $user->id),
            )])
            ->orderByDesc('updated_at')->limit(6)->get(['id', 'name', 'email', 'phone', 'status', 'created_at']);

        $customerActivity = $this->monthlyCustomerActivity($visible);
        $maximumActivity = max(1, $customerActivity->max('count'));

        return [
            'metrics' => $metrics,
            'recentCustomers' => $recentCustomers,
            'customerActivity' => $customerActivity->map(fn (array $month): array => [
                ...$month,
                'height' => max(8, (int) round(($month['count'] / $maximumActivity) * 100)),
            ]),
            'unassignedCustomersCount' => $unassignedCustomersCount,
            'teamCount' => $teamCount,
            'teamCaption' => $teamCaption,
            'roleIntro' => match ($user->role) {
                'admin' => 'A clear view of customer activity and workspace access.',
                'manager' => 'Keep track of your team’s customers and assignments.',
                default => 'Your assigned customers and recent activity, all in one place.',
            },
        ];
    }

    /** @param Builder<Customer> $query
     * @return Collection<int, array{label: string, count: int}>
     */
    private function monthlyCustomerActivity($query): Collection
    {
        $currentMonth = now()->startOfMonth();
        $firstMonth = $currentMonth->copy()->subMonths(5);
        $counts = (clone $query)->where('created_at', '>=', $firstMonth)
            ->where('created_at', '<', $currentMonth->copy()->addMonth())
            ->get(['created_at'])
            ->countBy(fn (Customer $customer): string => $customer->created_at->format('Y-m'));

        return collect(range(5, 0))->map(function (int $monthsAgo) use ($currentMonth, $counts): array {
            $month = $currentMonth->copy()->subMonths($monthsAgo);
            $key = $month->format('Y-m');

            return ['label' => $month->format('M'), 'count' => (int) ($counts[$key] ?? 0)];
        });
    }
}
