<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;

class InventoryService
{
    public function recordMovement(array $data): StockMovement
    {
        return StockMovement::create($data);
    }

    public function decreaseStock(Item $item, int $quantity, array $context = []): void
    {
        $item->decrement('stock_quantity', $quantity);

        $this->recordMovement([
            'user_id' => $context['user_id'] ?? null,
            'item_id' => $item->id,
            'movement_type' => $context['movement_type'] ?? 'sale',
            'quantity' => $quantity,
            'reference_type' => $context['reference_type'] ?? null,
            'reference_id' => $context['reference_id'] ?? null,
            'notes' => $context['notes'] ?? null,
        ]);
    }

    public function increaseStock(Item $item, int $quantity, array $context = []): void
    {
        $item->increment('stock_quantity', $quantity);

        $this->recordMovement([
            'user_id' => $context['user_id'] ?? null,
            'item_id' => $item->id,
            'movement_type' => 'purchase',
            'quantity' => $quantity,
            'reference_type' => $context['reference_type'] ?? null,
            'reference_id' => $context['reference_id'] ?? null,
            'notes' => $context['notes'] ?? null,
        ]);
    }
}
