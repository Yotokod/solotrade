<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Create a new order
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'buyer_id' => $data['buyer_id'],
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'status' => 'draft',
                'payment_status' => 'pending',
                'currency' => $data['currency'] ?? 'EUR',
                'billing_address' => $data['billing_address'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
            ]);

            if (isset($data['items'])) {
                foreach ($data['items'] as $item) {
                    $this->addItem($order, $item);
                }
            }

            return $order->fresh(['items', 'buyer']);
        });
    }

    /**
     * Add item to order
     */
    public function addItem(Order $order, array $itemData): OrderItem
    {
        $product = \App\Models\Product::findOrFail($itemData['product_id']);
        
        $quantity = $itemData['quantity'];
        $unitPrice = $itemData['unit_price'] ?? $product->price_reseller;
        $taxRate = $itemData['tax_rate'] ?? 20; // 20% TVA default
        
        $subtotal = $quantity * $unitPrice;
        $taxAmount = $subtotal * ($taxRate / 100);
        $total = $subtotal + $taxAmount;

        $item = $order->items()->create([
            'product_id' => $product->id,
            'variant_id' => $itemData['variant_id'] ?? null,
            'sku' => $product->sku,
            'name' => $product->name,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ]);

        $this->recalculateOrderTotal($order);

        return $item;
    }

    /**
     * Recalculate order total
     */
    public function recalculateOrderTotal(Order $order): void
    {
        $subtotal = $order->items->sum(fn($item) => $item->quantity * $item->unit_price);
        $taxAmount = $order->items->sum('tax_amount');
        $total = $subtotal + $taxAmount + $order->shipping_amount - $order->discount_amount;

        $order->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $total,
        ]);
    }

    /**
     * Confirm order and reserve stock
     */
    public function confirmOrder(Order $order): Order
    {
        if ($order->status !== 'draft' && $order->status !== 'pending') {
            throw new \Exception('Order cannot be confirmed in current status');
        }

        return DB::transaction(function () use ($order) {
            // Reserve stock for each item
            foreach ($order->items as $item) {
                if ($item->product->track_stock) {
                    $this->stockService->reserveStock(
                        $item->product,
                        $order->warehouse,
                        $item->quantity,
                        $order->id,
                        auth()->id()
                    );
                }
            }

            $order->update(['status' => 'confirmed']);

            return $order->fresh();
        });
    }

    /**
     * Cancel order and release stock
     */
    public function cancelOrder(Order $order): Order
    {
        if (!$order->canBeCancelled()) {
            throw new \Exception('Order cannot be cancelled in current status');
        }

        return DB::transaction(function () use ($order) {
            // Release reserved stock
            foreach ($order->items as $item) {
                if ($item->product->track_stock) {
                    $this->stockService->releaseStock(
                        $item->product,
                        $order->warehouse,
                        $item->quantity,
                        $order->id,
                        auth()->id()
                    );
                }
            }

            $order->update(['status' => 'cancelled']);

            return $order->fresh();
        });
    }

    /**
     * Generate invoice for order
     */
    public function generateInvoice(Order $order): Invoice
    {
        $invoice = Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => $this->generateInvoiceNumber(),
            'type' => 'invoice',
            'status' => 'draft',
            'amount' => $order->total_amount,
            'amount_due' => $order->total_amount,
            'currency' => $order->currency,
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
        ]);

        return $invoice;
    }

    /**
     * Generate unique invoice number
     */
    protected function generateInvoiceNumber(): string
    {
        return 'INV-' . date('YmdHis') . '-' . rand(1000, 9999);
    }
}
