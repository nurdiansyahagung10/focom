<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();

        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled)], 'total')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
        ]);
    }

    public function show(User $customer): View
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->load([
            'addresses',
            'orders' => fn ($query) => $query->with('payment')->latest('placed_at'),
        ]);

        return view('admin.customers.show', [
            'customer' => $customer,
        ]);
    }

    public function toggleStatus(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->isCustomer(), 404);

        if ($customer->id === $request->user()?->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $customer->update([
            'is_active' => ! $customer->is_active,
        ]);

        $state = $customer->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Customer account {$customer->name} has been {$state}.");
    }
}
