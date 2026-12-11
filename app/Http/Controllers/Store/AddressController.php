<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreUserAddressRequest;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AddressController extends Controller
{
    public function store(StoreUserAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $isDefault = $request->boolean('is_default') || $user->addresses()->doesntExist();

        DB::transaction(function () use ($user, $validated, $isDefault): void {
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Shipping address added.');
    }

    public function update(StoreUserAddressRequest $request, UserAddress $address): RedirectResponse
    {
        Gate::authorize('update', $address);

        $user = $request->user();
        $validated = $request->validated();
        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($user, $address, $validated, $isDefault): void {
            if ($isDefault) {
                $user->addresses()
                    ->whereKeyNot($address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Shipping address updated.');
    }

    public function setDefault(UserAddress $address): RedirectResponse
    {
        Gate::authorize('update', $address);

        DB::transaction(function () use ($address): void {
            $address->user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Default shipping address updated.');
    }

    public function destroy(UserAddress $address): RedirectResponse
    {
        Gate::authorize('delete', $address);

        $wasDefault = $address->is_default;
        $user = $address->user;

        DB::transaction(function () use ($address, $wasDefault, $user): void {
            $address->delete();

            if ($wasDefault) {
                $nextAddress = $user->addresses()->latest('id')->first();
                if ($nextAddress !== null) {
                    $nextAddress->update(['is_default' => true]);
                }
            }
        });

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Shipping address removed.');
    }
}
