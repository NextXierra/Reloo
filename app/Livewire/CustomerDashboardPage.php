<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.store')]
#[Title('Ringkasan akun')]
class CustomerDashboardPage extends Component
{
    public function render(): View
    {
        $user = Auth::user();

        $totalOrders = $user->orders()->count();
        $pendingOrders = $user->orders()
            ->where('status', OrderStatus::PendingPayment)
            ->count();
        $savedAddresses = $user->addresses()->count();

        $recentOrders = $user->orders()
            ->with(['items', 'payment', 'shipment'])
            ->latest()
            ->take(5)
            ->get();

        $defaultAddress = $user->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->first();

        return view('livewire.customer-dashboard-page', [
            'user' => $user,
            'isAdmin' => $user->hasRole('admin'),
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'savedAddresses' => $savedAddresses,
            'recentOrders' => $recentOrders,
            'defaultAddress' => $defaultAddress,
        ]);
    }
}
