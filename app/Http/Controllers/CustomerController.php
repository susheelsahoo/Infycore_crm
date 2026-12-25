<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customers\ArchiveCustomerRequest;
use App\Http\Requests\Customers\CustomerIndexRequest;
use App\Http\Requests\Customers\StoreCustomerRequest;
use App\Http\Requests\Customers\StoreCustomerAddressRequest;
use App\Http\Requests\Customers\UpdateCustomerRequest;
use App\Models\Customer;
use App\Queries\VisibleCustomers;
use App\Services\CustomerManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(CustomerIndexRequest $request, VisibleCustomers $visibleCustomers): View
    {
        $actor = $request->user();
        $filters = $request->validated();
        $with = ['createdBy:id,name'];

        if ($actor->role === 'admin') {
            $with[] = 'activeAssignments.executive:id,name,email';
        } elseif ($actor->role === 'manager') {
            $with['activeAssignments'] = fn ($assignments) => $assignments
                ->whereHas('executive', fn ($executives) => $executives->where('manager_id', $actor->id))
                ->with('executive:id,name,email');
        } else {
            $with['activeAssignments'] = fn ($assignments) => $assignments
                ->where('executive_id', $actor->id)
                ->with('executive:id,name,email');
        }

        $query = $visibleCustomers->forUser($actor)
            ->with($with)
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        $countsQuery = $visibleCustomers->forUser($actor);
        $counts = [
            'active' => (clone $countsQuery)->where('status', 'active')->count(),
            'archived' => (clone $countsQuery)->where('status', 'archived')->count(),
        ];

        $customers = $query->paginate(12)->withQueryString();

        return view('customers.index', compact('customers', 'counts', 'filters'));
    }

    public function create(Request $request, CustomerManagementService $service): View
    {
        Gate::authorize('create', Customer::class);
        $executives = $service->availableExecutives($request->user());

        return view('customers.create', compact('executives'));
    }

    public function store(StoreCustomerRequest $request, CustomerManagementService $service): RedirectResponse
    {
        $customer = $service->create($request->user(), $request->validated());

        $status = $request->user()->role === 'executive'
            ? 'Customer created and assigned to you.'
            : 'Customer created.';

        return redirect()->route('customers.show', $customer)->with('status', $status);
    }

    public function show(Request $request, Customer $customer): View
    {
        Gate::authorize('view', $customer);

        $actor = $request->user();
        $customer->load('createdBy:id,name');

        if ($actor->role === 'admin') {
            $customer->load([
                'addresses',
                'paymentMethods',
                'activeAssignments.executive:id,name,email',
                'assignments.executive:id,name,email',
                'assignments.assignedBy:id,name',
            ]);
        } elseif ($actor->role === 'manager') {
            $customer->load(['addresses', 'paymentMethods']);
            $customer->load(['activeAssignments' => fn ($query) => $query
                ->whereHas('executive', fn ($executives) => $executives->where('manager_id', $actor->id))
                ->with('executive:id,name,email')]);
        } else {
            $customer->load(['activeAssignments' => fn ($query) => $query
                ->where('executive_id', $actor->id)
                ->with('executive:id,name,email')]);
        }

        return view('customers.show', compact('customer'));
    }

    public function storeAddress(StoreCustomerAddressRequest $request, Customer $customer, CustomerManagementService $service): RedirectResponse
    {
        $service->addAddress($customer, $request->validated());

        return redirect()->route('customers.show', $customer)->with('status', 'Customer address added.');
    }

    public function edit(Request $request, Customer $customer, CustomerManagementService $service): View
    {
        Gate::authorize('update', $customer);
        $actor = $request->user();
        $executives = $service->availableExecutives($actor);

        if ($actor->role === 'manager') {
            $customer->load(['addresses', 'paymentMethods', 'activeAssignments' => fn ($query) => $query
                ->whereHas('executive', fn ($executives) => $executives->where('manager_id', $actor->id))
                ->with('executive:id,name')]);
        } else {
            $customer->load(['addresses', 'paymentMethods', 'activeAssignments.executive:id,name']);
        }

        return view('customers.edit', compact('customer', 'executives'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer, CustomerManagementService $service): RedirectResponse
    {
        $customer = $service->update($request->user(), $customer, $request->validated());

        return redirect()->route('customers.show', $customer)->with('status', 'Customer details updated.');
    }

    public function archive(ArchiveCustomerRequest $request, Customer $customer, CustomerManagementService $service): RedirectResponse
    {
        $service->archive($request->user(), $customer, $request->validated('reason'));

        return redirect()->route('customers.show', $customer)->with('status', 'Customer archived.');
    }

    public function restore(ArchiveCustomerRequest $request, Customer $customer, CustomerManagementService $service): RedirectResponse
    {
        $service->restore($request->user(), $customer, $request->validated('reason'));

        return redirect()->route('customers.show', $customer)->with('status', 'Customer restored.');
    }
}
