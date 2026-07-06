<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseService
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function create(array $payload): Purchase
    {
        return DB::transaction(function () use ($payload) {
            $purchase = Purchase::create([
                'user_id' => $payload['user_id'] ?? null,
                'purchase_number' => $payload['purchase_number'] ?? $this->generatePurchaseNumber(),
                'purchase_date' => $payload['purchase_date'] ?? now()->toDateString(),
                'supplier_name' => $payload['supplier_name'] ?? 'Supplier',
                'total_amount' => 0,
                'notes' => $payload['notes'] ?? null,
                'status' => 'confirmed',
            ]);

            $totalAmount = 0;

            foreach ($payload['items'] as $row) {
                $item = Item::query()->lockForUpdate()->findOrFail($row['item_id']);
                $quantity = (int) $row['quantity'];
                $unitPrice = (int) $row['unit_price'];
                $subtotal = $quantity * $unitPrice;
                $totalAmount += $subtotal;

                $purchase->items()->create([
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $this->inventoryService->increaseStock($item, $quantity, [
                    'user_id' => $purchase->user_id,
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'notes' => $payload['notes'] ?? null,
                ]);
            }

            $purchase->update([
                'total_amount' => $totalAmount,
            ]);

            return $purchase->fresh(['items', 'user']);
        });
    }

    private function generatePurchaseNumber(): string
    {
        return 'PB-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
