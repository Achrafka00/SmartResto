<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Events\OrderStatusChanged;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Order::with(['items.product', 'agent'])->latest();

            // Apply filters
            if ($request->status) {
                $query->where('status', $request->status);
            }
            if ($request->type) {
                $query->where('type', $request->type);
            }
            if ($request->payment_status) {
                $query->where('payment_status', $request->payment_status);
            }
            if ($request->date) {
                $query->whereDate('created_at', $request->date);
            }

            $orders = $query->paginate($request->per_page ?? 10);

            return response()->json($orders);
        } catch (\Exception $e) {
            Log::error('Failed to fetch orders: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch orders'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:dine-in,takeaway,delivery',
                'table_id' => 'required_if:type,dine-in|nullable|integer',
                'customerName' => 'nullable|string',
                'customerPhone' => 'nullable|string',
                'customerAddress' => 'nullable|string',
                'items' => 'required|array|min:1',
                'items.*.productId' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'notes' => 'nullable|string'
            ], [
                'type.required' => 'Le type de commande est requis.',
                'tableNumber.required_if' => 'Le numéro de table est requis pour les commandes sur place.',
                'items.required' => 'Au moins un article est requis.',
                'items.*.productId.required' => 'Un produit valide est requis pour chaque article.',
                'items.*.productId.exists' => 'Le produit sélectionné n\'existe pas.',
                'items.*.quantity.required' => 'La quantité est requise pour chaque article.',
                'items.*.quantity.min' => 'La quantité doit être au moins de 1.'
            ]);

            // Create the order
            $order = new Order([
                'table_id' => $validated['table_id'] ?? null,
                'customer_name' => $validated['customerName'] ?? null,
                'customer_phone' => $validated['customerPhone'] ?? null,
                'customer_address' => $validated['customerAddress'] ?? null,
                'type' => $validated['type'],
                'status' => 'pending',
                'payment_status' => 'pending',
                'agent_id' => Auth::id(),
                'notes' => $validated['notes'] ?? null
            ]);

            $order->save();

            // Add items to the order
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['productId']);
                $order->items()->create([
                    'product_id' => $item['productId'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);
            }

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order->fresh(['items.product'])
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order)
    {
        try {
            $order->load(['items.product', 'agent']);

            Log::info('Order details requested:', ['order_id' => $order->id]);

            return response()->json([
                'success' => true,
                'order' => $order
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch order:', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch order'
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,preparing,ready,delivered,cancelled'
            ]);

            $order->update(['status' => $validated['status']]);

            event(new OrderStatusChanged($order));

            return response()->json([
                'message' => 'Order status updated successfully',
                'order' => $order->fresh(['items.product', 'agent'])
            ]);
        } catch (\Exception $e) {
            Log::error('Status update failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update status'], 500);
        }
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        try {
            $validated = $request->validate([
                'payment_status' => 'required|in:pending,paid,refunded'
            ]);

            $order->update(['payment_status' => $validated['payment_status']]);

            return response()->json([
                'message' => 'Payment status updated successfully',
                'order' => $order->fresh(['items.product', 'agent'])
            ]);
        } catch (\Exception $e) {
            Log::error('Payment status update failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update payment status'], 500);
        }
    }

    public function destroy(Order $order)
    {
        try {
            if ($order->payment_status !== 'pending') {
                return response()->json([
                    'message' => 'Cannot delete a processed order'
                ], 400);
            }

            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
                $order->items()->delete();
                $order->delete();
            });

            return response()->json(['message' => 'Order deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Order deletion failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete order'], 500);
        }
    }
}