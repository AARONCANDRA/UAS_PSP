<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function create(array $payload): Sale
    {
        return DB::transaction(function () use ($payload) {
            $sale = Sale::create([
                'user_id' => $payload['user_id'] ?? null,
                'sale_number' => $payload['sale_number'] ?? $this->generateSaleNumber(),
                'sale_date' => $payload['sale_date'] ?? now()->toDateString(),
                'total_amount' => 0,
                'notes' => $payload['notes'] ?? null,
                'status' => 'confirmed',
            ]);

            $totalAmount = 0;

            foreach ($payload['items'] as $row) {
                $item = Item::query()->lockForUpdate()->findOrFail($row['item_id']);
                $quantity = (int) $row['quantity'];
                $unitPrice = (int) $row['unit_price'];

                if ($item->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok untuk {$item->name} tidak mencukupi.",
                    ]);
                }

                $subtotal = $quantity * $unitPrice;
                $totalAmount += $subtotal;

                $sale->items()->create([
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $this->inventoryService->decreaseStock($item, $quantity, [
                    'user_id' => $sale->user_id,
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'notes' => $payload['notes'] ?? null,
                ]);
            }

            $sale->update([
                'total_amount' => $totalAmount,
            ]);

            return $sale->fresh(['items', 'user']);
        });
    }

    private function generateSaleNumber(): string
    {
        return 'SL-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
