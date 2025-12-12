<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Sale;
use Livewire\Component;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\SalesItem;
use App\Models\PaymentMethod;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;

/**
 * Componente POS optimizado.
 */
class POS extends Component
{
    // Datos cargados al iniciar
    public $items;             // colección de ítems disponibles
    public $customers;         // colección de clientes
    public $paymentMethods;    // métodos de pago

    // Buscador
    public $search = '';

    // Carrito: array asociativo [itemId => ['id','name','sku','price','quantity']]
    public $cart = [];

    // Checkout
    public $customer_id = null;
    public $payment_method_id = null;
    public $paid_amount = '';

    // Estado UI
    public $loading = false;
    public $pendingSales = []; // ventas guardadas como pendientes

    // --- MOUNT: carga inicial de datos ---
    public function mount()
    {
        // Cargar items con inventario > 0 y status activo
        $this->loadItems();
        
        // Cargar clientes y métodos de pago
        $this->customers = Customer::orderBy('name')->get();
        $this->paymentMethods = PaymentMethod::orderBy('name')->get();
        
        // Seleccionar automáticamente el primer método de pago
        if ($this->paymentMethods->isNotEmpty()) {
            $this->payment_method_id = $this->paymentMethods->first()->id;
        }
    }
    
    // Método para cargar items con filtro de búsqueda
    private function loadItems()
    {
        $query = Item::whereHas('inventory', fn($q) => $q->where('quantity', '>', 0))
            ->with('inventory')
            ->where('status', 'active');
            
        // Aplicar filtro de búsqueda si existe
        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', $searchTerm)
                  ->orWhere('sku', 'LIKE', $searchTerm);
            });
        }
        
        $this->items = $query->get();
    }
    
    // Este método se ejecuta cuando cambia la propiedad 'search'
    public function updatedSearch($value)
    {
        // Recargar los items con el filtro aplicado
        $this->loadItems();
    }

    // -------------------
    // Computed properties
    // -------------------
    #[Computed]
    public function filteredItems()
    {
        // Ya no necesitamos filtrar aquí porque loadItems() ya lo hace
        return $this->items;
    }

    #[Computed]
    public function subtotal()
    {
        if (empty($this->cart)) return 0;
        return array_reduce($this->cart, fn($carry, $i) => $carry + ($i['price'] * $i['quantity']), 0);
    }

    #[Computed]
    public function total()
    {
        return $this->subtotal;
    }

    #[Computed]
    public function change()
    {
        if (empty($this->cart) || empty($this->paid_amount)) return 0;

        $paid = floatval($this->paid_amount);
        $total = floatval($this->total);

        if ($paid > $total) {
            return $paid - $total;
        }
        return 0;
    }
    
    #[Computed]
    public function missingAmount()
    {
        if (empty($this->cart) || empty($this->paid_amount)) return 0;

        $paid = floatval($this->paid_amount);
        $total = floatval($this->total);

        if ($paid < $total) {
            return $total - $paid;
        }
        return 0;
    }

    #[Computed]
    public function hasItemsInCart()
    {
        return !empty($this->cart);
    }

    #[Computed]
    public function canCheckout()
    {
        if (empty($this->cart)) return false;
        if (!$this->payment_method_id) return false;
        
        $paid = floatval($this->paid_amount);
        $total = floatval($this->total);

        return $paid >= $total;
    }

    // -------------------
    // Carrito mejorado
    // -------------------
    public function addToCart(int $itemId)
    {
        $this->loading = true;
        try {
            $item = Item::find($itemId);

            if (!$item) {
                Notification::make()->title('Ítem no encontrado')->danger()->send();
                return;
            }

            $inventory = Inventory::where('item_id', $itemId)->first();

            if (!$inventory || $inventory->quantity <= 0) {
                Notification::make()->title('Agotado')->danger()->body('Este producto está sin stock.')->send();
                return;
            }

            if (isset($this->cart[$itemId])) {
                $current = $this->cart[$itemId]['quantity'];
                if ($current >= $inventory->quantity) {
                    Notification::make()
                        ->title('Stock insuficiente')
                        ->danger()
                        ->body("No puedes agregar más. Solo hay {$inventory->quantity} en stock.")
                        ->send();
                    return;
                }
                $this->cart[$itemId]['quantity']++;
            } else {
                $this->cart[$itemId] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'sku' => $item->sku,
                    'price' => $item->price,
                    'quantity' => 1,
                ];
            }

            // Establecer automáticamente el pago exacto
            $this->payExactAmount();

            Notification::make()->title('Agregado al carrito')->success()->body("{$item->name} agregado.")->send();
        } finally {
            $this->loading = false;
        }
    }

    public function removeFromCart(int $itemId)
    {
        if (isset($this->cart[$itemId])) {
            $itemName = $this->cart[$itemId]['name'];
            unset($this->cart[$itemId]);

            // Si el carrito queda vacío, resetear montos
            if (empty($this->cart)) {
                $this->resetPaymentFields();
            } else {
                // Recalcular pago exacto si hay productos
                $this->payExactAmount();
            }

            Notification::make()->title('Elemento eliminado')->success()->body("{$itemName} eliminado del carrito.")->send();
        }
    }

    // Resetear campos de pago cuando el carrito se vacía
    public function resetPaymentFields()
    {
        $this->paid_amount = '';
    }

    // Incrementar cantidad de un producto
    public function incrementQuantity(int $itemId)
    {
        if (!isset($this->cart[$itemId])) {
            return;
        }

        $inventory = Inventory::where('item_id', $itemId)->first();

        if (!$inventory) {
            Notification::make()->title('Error de inventario')->danger()->send();
            return;
        }

        $current = $this->cart[$itemId]['quantity'];

        if ($current >= $inventory->quantity) {
            Notification::make()
                ->title('Stock insuficiente')
                ->danger()
                ->body("No puedes agregar más. Solo hay {$inventory->quantity} en stock.")
                ->send();
            return;
        }

        $this->cart[$itemId]['quantity']++;
        
        // Recalcular pago exacto
        $this->payExactAmount();
    }

    // Decrementar cantidad de un producto (NO PERMITE 0)
    public function decrementQuantity(int $itemId)
    {
        if (!isset($this->cart[$itemId])) return;

        $current = $this->cart[$itemId]['quantity'];

        // Si la cantidad es 1, preguntar si quiere eliminar
        if ($current <= 1) {
            // Usar confirmación para eliminar
            $this->dispatch('confirm-remove-item', itemId: $itemId, itemName: $this->cart[$itemId]['name']);
            return;
        }

        $this->cart[$itemId]['quantity']--;
        
        // Recalcular pago exacto
        $this->payExactAmount();
    }

    // Función para eliminar después de confirmación
    public function confirmRemoveItem(int $itemId)
    {
        $this->removeFromCart($itemId);
    }

    // Mantener el método updateQuantity para cambios directos
    public function updateQuantity(int $itemId, $quantity)
    {
        $quantity = max(1, (int)$quantity); // Asegurar mínimo 1

        if (!isset($this->cart[$itemId])) {
            return;
        }

        $inventory = Inventory::where('item_id', $itemId)->first();

        if (!$inventory) {
            Notification::make()->title('Error de inventario')->danger()->send();
            return;
        }

        if ($quantity > $inventory->quantity) {
            Notification::make()
                ->title('Stock insuficiente')
                ->danger()
                ->body("La cantidad solicitada supera el stock ({$inventory->quantity}).")
                ->send();
            $this->cart[$itemId]['quantity'] = $inventory->quantity;
            return;
        }

        $this->cart[$itemId]['quantity'] = $quantity;
        
        // Recalcular pago exacto
        $this->payExactAmount();
    }

    // Actualizar monto pagado
    public function updatePaidAmount($value)
    {
        // Limpiar el valor
        $value = trim($value);

        if ($value === '') {
            $this->paid_amount = '';
            return;
        }

        // Reemplazar comas por puntos y quitar caracteres no numéricos excepto punto
        $value = str_replace(',', '.', $value);
        $value = preg_replace('/[^0-9.]/', '', $value);

        // Convertir a float y formatear
        $floatValue = floatval($value);

        if ($floatValue <= 0) {
            $this->paid_amount = '';
        } else {
            $this->paid_amount = number_format($floatValue, 2, '.', '');
        }

        // Si hay cambio, mostrar notificación
        if ($this->change > 0) {
            $this->dispatch('show-change', change: $this->change);
        }
        
        // Si falta dinero, mostrar notificación
        if ($this->missingAmount > 0) {
            $this->dispatch('show-missing', missing: $this->missingAmount);
        }
    }

    // Calcular pago exacto
    public function payExactAmount()
    {
        if (empty($this->cart)) {
            $this->paid_amount = '';
            return;
        }

        $this->paid_amount = number_format($this->total, 2, '.', '');
        
        // Limpiar notificaciones de cambio/falta
        $this->dispatch('clear-payment-notifications');
        
        // Si el pago es exacto, mostrar notificación
        if (floatval($this->paid_amount) === floatval($this->total)) {
            $this->dispatch('show-exact-payment');
        }
    }

    // -------------------
    // Guardar venta como pendiente
    // -------------------
    public function savePendingSale()
    {
        if (empty($this->cart)) {
            Notification::make()->title('Carrito vacío')->danger()->body('No hay artículos en el carrito.')->send();
            return;
        }

        $pending = [
            'id' => now()->timestamp . rand(100, 999),
            'cart' => $this->cart,
            'customer_id' => $this->customer_id,
            'payment_method_id' => $this->payment_method_id,
            'paid_amount' => $this->paid_amount,
            'subtotal' => $this->subtotal,
            'created_at' => now()->toDateTimeString(),
            'item_count' => count($this->cart),
        ];

        $this->pendingSales[] = $pending;
        $this->cart = [];
        $this->resetPaymentFields();
        $this->customer_id = null; // También reseteamos cliente

        Notification::make()
            ->title('Venta guardada')
            ->success()
            ->body('La venta fue guardada como pendiente.')
            ->send();
    }

    public function loadPendingSale($pendingId)
    {
        $pending = collect($this->pendingSales)->firstWhere('id', $pendingId);
        if (!$pending) {
            Notification::make()->title('Pendiente no encontrado')->danger()->send();
            return;
        }

        $this->cart = $pending['cart'];
        $this->customer_id = $pending['customer_id'];
        $this->payment_method_id = $pending['payment_method_id'];
        $this->paid_amount = $pending['paid_amount'];

        $this->pendingSales = array_values(array_filter($this->pendingSales, fn($p) => $p['id'] !== $pendingId));

        Notification::make()->title('Venta cargada')->success()->send();
    }

    public function cancelSale()
    {
        $this->cart = [];
        $this->customer_id = null;
        $this->resetPaymentFields();

        Notification::make()->title('Venta cancelada')->success()->send();
    }

    // -------------------
    // Checkout
    // -------------------
    public function checkout()
    {
        // Validaciones básicas
        if (empty($this->cart)) {
            Notification::make()->title('Error: carrito vacío')->danger()->body('No hay artículos en el carrito.')->send();
            return;
        }

        if (!$this->payment_method_id) {
            Notification::make()->title('Seleccione método de pago')->danger()->send();
            return;
        }

        $paid = floatval($this->paid_amount);
        $total = floatval($this->total);

        if ($paid < $total) {
            Notification::make()
                ->title('Pago insuficiente')
                ->danger()
                ->body('El monto pagado es menor al total. Faltan $' . number_format($total - $paid, 2))
                ->send();
            return;
        }

        // Iniciar transacción
        DB::beginTransaction();

        try {
            // Primero, verificar stock para todos los items con lock
            $stockIssues = [];
            foreach ($this->cart as $cartItem) {
                $inv = Inventory::where('item_id', $cartItem['id'])->lockForUpdate()->first();

                if (!$inv) {
                    $stockIssues[] = "Producto {$cartItem['name']} no encontrado en inventario";
                } elseif ($inv->quantity < $cartItem['quantity']) {
                    $stockIssues[] = "Stock insuficiente para {$cartItem['name']} (solo hay {$inv->quantity})";
                }
            }

            if (!empty($stockIssues)) {
                throw new \Exception(implode(', ', $stockIssues));
            }

            // Crear la venta
            $sale = Sale::create([
                'total' => $total,
                'paid_amount' => $paid,
                'customer_id' => $this->customer_id,
                'payment_method_id' => $this->payment_method_id,
                'discount' => 0,
                'status' => 'completed',
                'sale_date' => now(),
            ]);

            // Crear items de venta y actualizar inventario
            foreach ($this->cart as $cartItem) {
                // Crear registro en SalesItem
                SalesItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $cartItem['id'],
                    'quantity' => $cartItem['quantity'],
                    'price' => $cartItem['price'],
                    'subtotal' => $cartItem['price'] * $cartItem['quantity'],
                ]);

                // Actualizar inventario
                $inv = Inventory::where('item_id', $cartItem['id'])->first();
                $inv->decrement('quantity', $cartItem['quantity']);
            }

            // Confirmar transacción
            DB::commit();

            // Limpiar carrito y campos
            $cartCopy = $this->cart;
            $totalCopy = $total;
            $paidCopy = $paid;
            $changeCopy = $this->change;

            $this->cart = [];
            $this->customer_id = null;
            $this->resetPaymentFields();

            // Notificación con resumen de venta
            Notification::make()
                ->title('✅ Venta completada exitosamente')
                ->body("Número de venta: #{$sale->id}\n" .
                    "Total: $" . number_format($totalCopy, 2) .
                    "\nPagado: $" . number_format($paidCopy, 2) .
                    "\nCambio: $" . number_format($changeCopy, 2) .
                    "\nProductos vendidos: " . count($cartCopy))
                ->success()
                ->duration(15000)
                ->actions([
                    Action::make('print')
                        ->button()
                        ->label('🖨️ Imprimir recibo')
                        ->url(route('sales.receipt', ['sale' => $sale->id]), shouldOpenInNewTab: true)
                        ->color('primary'),
                ])
                ->send();

            // Log para auditoría
            Log::info('Venta POS completada', [
                'sale_id' => $sale->id,
                'total' => $totalCopy,
                'items_count' => count($cartCopy),
                'payment_method_id' => $this->payment_method_id,
                'customer_id' => $this->customer_id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error al completar venta POS: ' . $e->getMessage(), [
                'cart' => $this->cart,
                'total' => $total,
                'paid_amount' => $paid,
                'customer_id' => $this->customer_id,
                'payment_method_id' => $this->payment_method_id,
                'trace' => $e->getTraceAsString(),
            ]);

            Notification::make()
                ->title('❌ Error en la venta')
                ->body('No se pudo completar la venta. Error: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function render()
    {
        return view('livewire.p-o-s');
    }
}