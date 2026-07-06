<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function create(array $payload): Order
    {
        return DB::transaction(function () use ($payload) {
            $order = Order::create([
                'user_id' => $payload['user_id'] ?? null,
                'order_number' => $payload['order_number'] ?? $this->generateOrderNumber(),
                'order_date' => $payload['order_date'] ?? now()->toDateString(),
                'total_amount' => 0,
                'notes' => $payload['notes'] ?? null,
                'status' => 'submitted',
            ]);

            $totalAmount = 0;

            foreach ($payload['items'] as $row) {
                $item = Item::query()->lockForUpdate()->findOrFail($row['item_id']);
                $quantity = (int) $row['quantity'];
                $unitPrice = (int) $item->sale_price;
                $subtotal = $quantity * $unitPrice;
                $totalAmount += $subtotal;

                $order->items()->create([
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update([
                'total_amount' => $totalAmount,
            ]);

            return $order->fresh(['items', 'user']);
        });
    }

    public function transition(Order $order, string $status): Order
    {
        return DB::transaction(function () use ($order, $status) {
            $order->loadMissing('items');

            if ($status === 'fulfilled') {
                foreach ($order->items as $row) {
                    $item = Item::query()->lockForUpdate()->findOrFail($row->item_id);

                    if ($item->stock_quantity < $row->quantity) {
                        throw ValidationException::withMessages([
                            'status' => "Stok untuk {$item->name} tidak mencukupi.",
                        ]);
                    }

                    $this->inventoryService->decreaseStock($item, $row->quantity, [
                        'user_id' => $order->user_id,
                        'movement_type' => 'order',
                        'reference_type' => Order::class,
                        'reference_id' => $order->id,
                        'notes' => $order->notes,
                    ]);
                }
            }

            $order->update([
                'status' => $status,
            ]);

            return $order->fresh(['items', 'user']);
        });
    }

    private function generateOrderNumber(): string
    {
        return 'PO-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
