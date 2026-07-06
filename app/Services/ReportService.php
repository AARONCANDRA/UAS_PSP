<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class ReportService
{
    /**
     * @return array{sales: Collection<int, Sale>, total: int, from: ?string, to: ?string}
     */
    public function salesBetween(?string $from = null, ?string $to = null): array
    {
        $query = Sale::query()->with(['items.item', 'user'])->orderBy('sale_date');

        if ($from) {
            $query->whereDate('sale_date', '>=', Carbon::parse($from)->toDateString());
        }

        if ($to) {
            $query->whereDate('sale_date', '<=', Carbon::parse($to)->toDateString());
        }

        $sales = $query->get();

        return [
            'sales' => $sales,
            'total' => (int) $sales->sum('total_amount'),
            'from' => $from,
            'to' => $to,
        ];
    }
}
