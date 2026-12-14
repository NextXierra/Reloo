<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Authenticated customer order history list.
 */
#[Layout('layouts.store')]
#[Title('Pesanan Saya')]
class OrderHistoryPage extends Component
{
    use WithPagination;

    #[Url(as: 'status', except: '')]
    public string $status = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function render()
    {
        $query = Auth::user()->orders()
            ->with(['items.product.media', 'payment', 'shipment'])
            ->latest('id');

        if ($this->status !== '' && $this->status !== OrderStatus::Paid->value && OrderStatus::tryFrom($this->status) !== null) {
            $query->where('status', $this->status);
        }

        return view('livewire.order-history-page', [
            'orders' => $query->paginate(10),
            'statuses' => OrderStatus::cases(),
        ]);
    }
}
