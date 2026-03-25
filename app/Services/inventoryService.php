<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * InventoryService — Final Version
 * ════════════════════════════════════════════════════════════════════════════
 *
 * YOUR CHECKOUT CONTROLLER already does stock deduction atomically:
 *   processOrderItems() → product_storage.current_quantity decremented inline
 *
 * THEREFORE:
 *   ❌ deductStock()     — REMOVED. Would cause double-deduction if called.
 *   ✅ syncProductQuantity() — called after checkout decrement & after restore
 *   ✅ restoreStock()    — called when admin cancels an order
 *   ✅ confirmSale()     — optional, called when order is delivered
 *   ✅ checkAvailability() — optional pre-checkout availability guard
 *
 * CALL MAP:
 *   checkoutController::processOrderItems()  → syncProductQuantities() [ADD THIS]
 *   OrdersController::cancelOrderBtn         → restoreStock()          [ADD THIS]
 *   OrdersController::markDeliveredBtn       → confirmSale()           [OPTIONAL]
 */
class InventoryService
{
    // =========================================================================
    // PUBLIC: syncProductQuantities()
    // =========================================================================
    // Recalculates products.quantity = SUM(product_storage.current_quantity)
    // so the admin datatable shows real available stock.
    //
    // WHERE TO CALL:
    //   Inside checkoutController::processOrderItems(), after the order_items insert:
    //
    //     $productIds = $normalCartItems->pluck('product_id')->filter()->unique()->toArray();
    //     app(\App\Services\InventoryService::class)->syncProductQuantities($productIds);
    //
    // =========================================================================
    public function syncProductQuantities(array $productIds): void
    {
        foreach (array_unique(array_filter($productIds)) as $productId) {
            $totalStock = (int) DB::table('product_storage')
                ->where('product_id', $productId)
                ->where('status', 1)
                ->sum('current_quantity');

            DB::table('products')
                ->where('id', $productId)
                ->update([
                    'quantity'   => $totalStock,
                    'updated_at' => Carbon::now(),
                ]);

            Log::info('InventoryService: synced product.quantity', [
                'product_id'   => $productId,
                'new_quantity' => $totalStock,
            ]);
        }
    }

    // =========================================================================
    // PUBLIC: restoreStock()
    // =========================================================================
    // Restores product_storage.current_quantity when an order is cancelled.
    // Works for both normal items and combo items.
    // Safe to call — logs warnings but never throws, never blocks cancellation.
    //
    // WHERE TO CALL:
    //   Inside OrdersController::changeOrderStatus(), in the 'cancelOrderBtn' case:
    //
    //     $restoreResult = app(\App\Services\InventoryService::class)
    //         ->restoreStock((int) $request->order_id);
    //     if (!$restoreResult['success']) {
    //         Log::warning('cancelOrderBtn: stock restore failed', $restoreResult);
    //     }
    //
    // =========================================================================
    public function restoreStock(int $orderId): array
    {
        try {
            DB::beginTransaction();

            $orderItems = DB::table('order_items')
                ->where('order_id', $orderId)
                ->where('status', 1)       // ✅ Match confirmSale() — only restore active items
                ->get();

            $productIds = [];

            foreach ($orderItems as $item) {

                // ── Combo: restore each product inside the combo ───────────────
                if ($item->is_combo && $item->combo_id) {
                    $comboProducts = DB::table('combo_products')
                        ->where('combo_id', $item->combo_id)
                        ->get();

                    foreach ($comboProducts as $cp) {
                        $totalQty = (int)$cp->quantity * (int)$item->quantity;

                        // ✅ Match checkout's exact WHERE conditions (product_id + status only)
                        // checkoutController::processOrderItems() combo decrement uses:
                        //   ->where('product_id', $cp->product_id)->where('status', 1)
                        // Restore must use the same filters to hit the same rows.
                        DB::table('product_storage')
                            ->where('product_id', $cp->product_id)
                            ->where('status', 1)
                            ->update([
                                'current_quantity'  => DB::raw("current_quantity + {$totalQty}"),
                                'reserved_quantity' => DB::raw("GREATEST(0, reserved_quantity - {$totalQty})"),
                                'updated_at'        => Carbon::now(),
                            ]);

                        $productIds[] = $cp->product_id;
                    }
                    continue;
                }

                // ── Normal product ─────────────────────────────────────────────
                if (!$item->product_id || !$item->variant_id) {
                    Log::warning('InventoryService::restoreStock — missing product_id/variant_id', [
                        'order_id' => $orderId,
                        'item_id'  => $item->id,
                    ]);
                    continue;
                }

                $sizeId = $this->getSizeId($item->product_id, $item->size);

                if (!$sizeId) {
                    // Don't block cancellation — just skip stock restore for this item
                    Log::warning('InventoryService::restoreStock — size not found, skipping', [
                        'order_id'   => $orderId,
                        'product_id' => $item->product_id,
                        'size'       => $item->size,
                    ]);
                    continue;
                }

                $stock = DB::table('product_storage')
                    ->where('product_id', $item->product_id)
                    ->where('variant_id', $item->variant_id)
                    ->where('size_id', $sizeId)
                    ->where('status', 1)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    $restoreReserved = min((int)$stock->reserved_quantity, (int)$item->quantity);

                    DB::table('product_storage')
                        ->where('id', $stock->id)
                        ->update([
                            'current_quantity'  => DB::raw("current_quantity + {$item->quantity}"),
                            'reserved_quantity' => DB::raw("GREATEST(0, reserved_quantity - {$restoreReserved})"),
                            'updated_at'        => Carbon::now(),
                        ]);

                    Log::info('InventoryService::restoreStock — restored', [
                        'order_id'     => $orderId,
                        'product_id'   => $item->product_id,
                        'variant_id'   => $item->variant_id,
                        'size'         => $item->size,
                        'qty_restored' => $item->quantity,
                    ]);
                }

                $productIds[] = $item->product_id;
            }

            // Re-sync products.quantity for all affected products
            $this->syncProductQuantities($productIds);

            DB::commit();
            return ['success' => true];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('InventoryService::restoreStock — exception', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =========================================================================
    // PUBLIC: confirmSale()   [OPTIONAL]
    // =========================================================================
    // Clears reserved_quantity when an order is delivered.
    // Stock was already deducted at checkout — this just tidies the reserved column.
    //
    // WHERE TO CALL:
    //   Inside OrdersController::changeOrderStatus(), in the 'markDeliveredBtn' case:
    //
    //     app(\App\Services\InventoryService::class)->confirmSale((int) $request->order_id);
    //
    // =========================================================================
    public function confirmSale(int $orderId): void
    {
        try {
            $orderItems = DB::table('order_items')
                ->where('order_id', $orderId)
                ->get();

            foreach ($orderItems as $item) {
                if ($item->is_combo || !$item->product_id || !$item->variant_id) {
                    continue;
                }

                $sizeId = $this->getSizeId($item->product_id, $item->size);
                if (!$sizeId) continue;

                DB::table('product_storage')
                    ->where('product_id', $item->product_id)
                    ->where('variant_id', $item->variant_id)
                    ->where('size_id', $sizeId)
                    ->where('status', 1)
                    ->update([
                        'reserved_quantity' => DB::raw("GREATEST(0, reserved_quantity - {$item->quantity})"),
                        'updated_at'        => Carbon::now(),
                    ]);
            }
        } catch (\Exception $e) {
            Log::error('InventoryService::confirmSale — exception', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    // =========================================================================
    // PUBLIC: checkAvailability()   [OPTIONAL — extra safety guard]
    // =========================================================================
    // Call this in checkoutController::processCODOrder() / completeRazorpayOrder()
    // BEFORE creating the order, as an extra guard against race conditions.
    // Note: processOrderItems() already does an atomic check, so this is
    // an optional early-exit to give a friendlier error message.
    //
    // WHERE TO CALL:
    //   At the start of processCODOrder() and completeRazorpayOrder():
    //
    //     $check = app(\App\Services\InventoryService::class)
    //         ->checkAvailability($normalCartItems->toArray());
    //     if (!$check['available']) {
    //         return response()->json(['error' => true, 'message' => $check['message']]);
    //     }
    //
    // =========================================================================
    public function checkAvailability(array $cartItems): array
    {
        foreach ($cartItems as $cartItem) {
            $cartItem = (object) $cartItem; // support both array and object

            if (!empty($cartItem->is_combo)) continue;
            if (!isset($cartItem->product_id) || !isset($cartItem->variant_id)) continue;

            $sizeId = $this->getSizeId($cartItem->product_id, $cartItem->size ?? null);
            if (!$sizeId) {
                return [
                    'available' => false,
                    'message'   => "Size '{$cartItem->size}' not found for this product.",
                ];
            }

            $stock = DB::table('product_storage')
                ->where('product_id', $cartItem->product_id)
                ->where('variant_id', $cartItem->variant_id)
                ->where('size_id', $sizeId)
                ->where('status', 1)
                ->first();

            $requestedQty = $cartItem->cart_quantity ?? $cartItem->quantity ?? 1;
            $available    = $stock->current_quantity ?? 0;

            if (!$stock || $available < $requestedQty) {
                return [
                    'available' => false,
                    'message'   => "Only {$available} unit(s) left for the selected size/color. Please update your cart.",
                ];
            }
        }

        return ['available' => true];
    }

    // =========================================================================
    // PRIVATE: getSizeId()
    // =========================================================================
    // Resolves a size label (e.g. "M", "XL", "42") to sizes.id
    // via the product → subCategory → size_type_id chain.
    // =========================================================================
    private function getSizeId(int $productId, ?string $sizeLabel): ?int
    {
        if (!$sizeLabel) return null;

        $subCategoryId = DB::table('products')
            ->where('id', $productId)
            ->value('subCategory');

        if (!$subCategoryId) return null;

        $sizeTypeId = DB::table('subCategory')
            ->where('id', $subCategoryId)
            ->value('size_type_id');

        if (!$sizeTypeId) return null;

        return DB::table('sizes')
            ->where('size', $sizeLabel)
            ->where('size_type_id', $sizeTypeId)
            ->where('status', 1)
            ->value('id');
    }
}