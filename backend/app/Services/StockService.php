<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Adjust stock level
     */
    public function adjustStock(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        string $reason,
        $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($product, $warehouse, $quantity, $reason, $userId) {
            // Get or create stock level
            $stockLevel = StockLevel::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'variant_id' => null,
                ],
                [
                    'quantity_available' => 0,
                    'quantity_reserved' => 0,
                ]
            );

            // Update stock level
            $stockLevel->increment('quantity_available', $quantity);

            // Create stock movement
            return StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => abs($quantity),
                'type' => $quantity > 0 ? 'in' : 'out',
                'reason' => $reason,
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * Transfer stock between warehouses
     */
    public function transferStock(
        Product $product,
        Warehouse $fromWarehouse,
        Warehouse $toWarehouse,
        int $quantity,
        $userId = null
    ): array {
        return DB::transaction(function () use ($product, $fromWarehouse, $toWarehouse, $quantity, $userId) {
            // Decrease from source
            $this->adjustStock($product, $fromWarehouse, -$quantity, 'Transfer out', $userId);

            // Increase in destination
            $this->adjustStock($product, $toWarehouse, $quantity, 'Transfer in', $userId);

            // Create transfer movement
            $movement = StockMovement::create([
                'product_id' => $product->id,
                'from_warehouse_id' => $fromWarehouse->id,
                'to_warehouse_id' => $toWarehouse->id,
                'warehouse_id' => $fromWarehouse->id,
                'quantity' => $quantity,
                'type' => 'transfer',
                'reason' => "Transfer from {$fromWarehouse->name} to {$toWarehouse->name}",
                'created_by' => $userId,
            ]);

            return [
                'movement' => $movement,
                'from_level' => $fromWarehouse->stockLevels()->where('product_id', $product->id)->first(),
                'to_level' => $toWarehouse->stockLevels()->where('product_id', $product->id)->first(),
            ];
        });
    }

    /**
     * Reserve stock for an order
     */
    public function reserveStock(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        $orderId = null,
        $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($product, $warehouse, $quantity, $orderId, $userId) {
            $stockLevel = StockLevel::where([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'variant_id' => null,
            ])->firstOrFail();

            if ($stockLevel->quantity_available < $quantity) {
                throw new \Exception('Insufficient stock available');
            }

            // Move from available to reserved
            $stockLevel->decrement('quantity_available', $quantity);
            $stockLevel->increment('quantity_reserved', $quantity);

            // Create movement
            return StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => $quantity,
                'type' => 'reservation',
                'reference_type' => 'order',
                'reference_id' => $orderId,
                'reason' => 'Reserved for order',
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * Release reserved stock
     */
    public function releaseStock(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        $orderId = null,
        $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($product, $warehouse, $quantity, $orderId, $userId) {
            $stockLevel = StockLevel::where([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'variant_id' => null,
            ])->firstOrFail();

            if ($stockLevel->quantity_reserved < $quantity) {
                throw new \Exception('Insufficient reserved stock');
            }

            // Move from reserved back to available
            $stockLevel->decrement('quantity_reserved', $quantity);
            $stockLevel->increment('quantity_available', $quantity);

            // Create movement
            return StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => $quantity,
                'type' => 'release',
                'reference_type' => 'order',
                'reference_id' => $orderId,
                'reason' => 'Released from order',
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts()
    {
        return Product::whereHas('stockLevels', function ($query) {
            $query->whereRaw('quantity_available <= products.low_stock_threshold');
        })
        ->with('stockLevels.warehouse')
        ->get();
    }

    /**
     * Get stock alerts
     */
    public function getStockAlerts()
    {
        return StockLevel::with(['product', 'warehouse'])
            ->whereHas('product', function ($query) {
                $query->where('track_stock', true);
            })
            ->whereRaw('quantity_available <= (SELECT low_stock_threshold FROM products WHERE products.id = stock_levels.product_id)')
            ->get();
    }
}
