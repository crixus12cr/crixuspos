<div class="flex h-screen bg-gray-100 dark:bg-neutral-900 font-sans antialiased text-gray-800 dark:text-gray-100" 
     x-data="{
        showChangeAlert: false, 
        changeAmount: 0,
        showMissingAlert: false,
        missingAmount: 0,
        showExactAlert: false,
        showConfirmRemove: false,
        itemToRemove: null,
        itemToRemoveName: ''
     }"
     x-on:show-change.window="
        changeAmount = $event.detail.change; 
        showChangeAlert = true; 
        showMissingAlert = false;
        showExactAlert = false;
        setTimeout(() => showChangeAlert = false, 5000)"
     x-on:show-missing.window="
        missingAmount = $event.detail.missing; 
        showMissingAlert = true; 
        showChangeAlert = false;
        showExactAlert = false;
        setTimeout(() => showMissingAlert = false, 5000)"
     x-on:show-exact-payment.window="
        showExactAlert = true; 
        showChangeAlert = false;
        showMissingAlert = false;
        setTimeout(() => showExactAlert = false, 3000)"
     x-on:clear-payment-notifications.window="
        showChangeAlert = false;
        showMissingAlert = false;
        showExactAlert = false;"
     x-on:confirm-remove-item.window="
        itemToRemove = $event.detail.itemId;
        itemToRemoveName = $event.detail.itemName;
        showConfirmRemove = true;
     ">
    
    {{-- Modal de confirmación para eliminar --}}
    <div x-show="showConfirmRemove" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-2xl max-w-md w-full p-6" @click.outside="showConfirmRemove = false">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 mb-4">
                    <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">¿Eliminar producto?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    ¿Estás seguro de que quieres eliminar "<span x-text="itemToRemoveName"></span>" del carrito?
                </p>
                <div class="flex justify-center space-x-3">
                    <button @click="showConfirmRemove = false" 
                            class="px-4 py-2 bg-gray-300 dark:bg-neutral-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-400 dark:hover:bg-neutral-600 transition-colors">
                        Cancelar
                    </button>
                    <button @click="
                        $wire.confirmRemoveItem(itemToRemove);
                        showConfirmRemove = false;
                    " 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        Sí, eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerta de cambio --}}
    <div x-show="showChangeAlert && {{ $this->hasItemsInCart ? 'true' : 'false' }}" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-4 right-4 z-50">
        <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-800 dark:text-green-300 px-6 py-4 rounded-lg shadow-lg">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-green-500 dark:text-green-400 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M10 20a10 10 0 1 1 0-20 10 10 0 0 1 0 20zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm1-11v2h2v2h-2v2H9v-2H7v-2h2V7h2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-lg">Cambio a devolver</p>
                    <p class="text-2xl font-bold" x-text="'$ ' + parseFloat(changeAmount).toFixed(2)"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerta de falta de dinero --}}
    <div x-show="showMissingAlert && {{ $this->hasItemsInCart ? 'true' : 'false' }}" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-4 right-4 z-50">
        <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-800 dark:text-red-300 px-6 py-4 rounded-lg shadow-lg">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-red-500 dark:text-red-400 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M10 20a10 10 0 1 1 0-20 10 10 0 0 1 0 20zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm1-8v4h-2v-4H6V8h8v2h-3z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-lg">Falta dinero</p>
                    <p class="text-2xl font-bold" x-text="'$ ' + parseFloat(missingAmount).toFixed(2)"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerta de pago exacto --}}
    <div x-show="showExactAlert && {{ $this->hasItemsInCart ? 'true' : 'false' }}" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-4 right-4 z-50">
        <div class="bg-blue-100 dark:bg-blue-900 border border-blue-400 dark:border-blue-700 text-blue-800 dark:text-blue-300 px-6 py-4 rounded-lg shadow-lg">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-blue-500 dark:text-blue-400 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M10 20a10 10 0 1 1 0-20 10 10 0 0 1 0 20zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm1-11v2h2v2h-2v2H9v-2H7v-2h2V7h2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-lg">Pago exacto</p>
                    <p class="text-xl">No hay cambio</p>
                </div>
            </div>
        </div>
    </div>

    {{-- IZQUIERDA: Catálogo --}}
    <div class="w-2/3 p-6 flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Productos</h2>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                <span class="font-semibold">{{ count($cart) }}</span> productos en carrito
            </div>
        </div>

        <div class="flex-shrink-0 mb-6">
            {{-- CAMBIO IMPORTANTE: Usar wire:model.live para filtrado en tiempo real --}}
            <input wire:model.live.debounce.300ms="search" 
                   type="text" 
                   placeholder="🔍 Buscar productos por nombre o SKU..."
                   class="w-full px-5 py-4 text-lg border border-blue-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors dark:bg-neutral-800 dark:border-blue-700 dark:text-gray-100">
        </div>

        {{-- Catálogo responsive --}}
        <div class="flex-grow overflow-y-auto pr-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($this->filteredItems as $item)
                    <div class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg overflow-hidden transition-all duration-200 transform hover:scale-105 hover:shadow-xl border border-gray-200 dark:border-neutral-700">
                        <div class="p-4">
                            <div class="w-full h-32 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-neutral-700 dark:to-neutral-800 rounded-lg mb-3 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-4xl mb-2">📦</div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Producto</span>
                                </div>
                            </div>
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $item->name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">SKU: {{ $item->sku }}</p>
                            <div class="flex justify-between items-center mt-3">
                                <p class="text-lg font-bold text-blue-600 dark:text-blue-400">$ {{ number_format($item->price, 2) }}</p>
                                <span class="text-sm px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 rounded-full">
                                    Stock: {{ $item->inventory->quantity }}
                                </span>
                            </div>
                        </div>

                        <button wire:click="addToCart({{ $item->id }})" 
                                wire:loading.attr="disabled"
                                class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold transition-all duration-200 hover:from-indigo-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="addToCart({{ $item->id }})">➕ Agregar</span>
                            <span wire:loading wire:target="addToCart({{ $item->id }})">⌛ Agregando...</span>
                        </button>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl mb-4">📭</div>
                        <p class="text-xl text-gray-500 dark:text-gray-400">No se encontraron productos</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">
                            @if($search)
                                No hay resultados para "{{ $search }}"
                            @else
                                Intenta con otros términos de búsqueda
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- DERECHA: Checkout mejorado --}}
    <div class="w-1/3 bg-white dark:bg-neutral-800 border-l dark:border-neutral-700 flex flex-col shadow-2xl">
        {{-- Header del checkout --}}
        <div class="p-6 border-b dark:border-neutral-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-neutral-800 dark:to-neutral-900">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Checkout</h2>
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-semibold">{{ count($cart) }}</span> items en carrito
                </div>
                @if($this->hasItemsInCart)
                    <div class="text-lg font-bold text-blue-600 dark:text-blue-400">
                        Total: ${{ number_format($this->total, 2) }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Lista de productos en carrito --}}
        <div class="flex-grow overflow-y-auto p-4">
            @forelse($cart as $cartItem)
                <div class="mb-4 bg-gray-50 dark:bg-neutral-700 rounded-xl shadow-sm overflow-hidden transition-all duration-200 hover:shadow-md">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 dark:text-gray-100">{{ $cartItem['name'] }}</h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">SKU: {{ $cartItem['sku'] }}</p>
                                <p class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                                    ${{ number_format($cartItem['price'], 2) }} c/u
                                </p>
                            </div>
                            <button wire:click="removeFromCart({{ $cartItem['id'] }})" 
                                    class="p-2 text-red-500 hover:text-red-700 dark:hover:text-red-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="flex items-center justify-between mt-3">
                            {{-- Contador de cantidad mejorado --}}
                            <div class="flex items-center space-x-2">
                                <button wire:click="decrementQuantity({{ $cartItem['id'] }})"
                                        :disabled="{{ $cartItem['quantity'] <= 1 ? 'true' : 'false' }}"
                                        :class="{
                                            'bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800': {{ $cartItem['quantity'] }} > 1,
                                            'bg-gray-200 dark:bg-neutral-700 text-gray-400 dark:text-gray-500 cursor-not-allowed': {{ $cartItem['quantity'] }} <= 1
                                        }"
                                        class="w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                    </svg>
                                </button>

                                <div class="relative">
                                    <input type="number" 
                                           min="1" 
                                           wire:change="updateQuantity({{ $cartItem['id'] }}, $event.target.value)"
                                           value="{{ $cartItem['quantity'] }}"
                                           class="py-2 px-4 w-20 text-center border border-gray-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           @blur="if($event.target.value < 1) $event.target.value = 1">
                                    <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs px-2 py-0.5 rounded-full">
                                        Cantidad
                                    </div>
                                </div>

                                <button wire:click="incrementQuantity({{ $cartItem['id'] }})"
                                        class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 flex items-center justify-center hover:bg-green-200 dark:hover:bg-green-800 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                            </div>

                            {{-- Total por producto --}}
                            <div class="text-right">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Subtotal</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                    ${{ number_format($cartItem['price'] * $cartItem['quantity'], 2) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">🛒</div>
                    <p class="text-xl text-gray-500 dark:text-gray-400">Tu carrito está vacío</p>
                    <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">Agrega productos desde el catálogo</p>
                </div>
            @endforelse
        </div>

        {{-- Resumen y pago - SOLO SI HAY PRODUCTOS --}}
        @if($this->hasItemsInCart)
            <div class="p-6 border-t dark:border-neutral-700 bg-gradient-to-t from-gray-50 to-white dark:from-neutral-900 dark:to-neutral-800">
                {{-- Selección de cliente y método de pago --}}
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            👤 Cliente <span class="text-xs text-gray-500">(Opcional)</span>
                        </label>
                        <select wire:model="customer_id" 
                                class="w-full px-4 py-3 border border-gray-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            <option value="">Sin cliente (venta general)</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">💳 Método de pago</label>
                        <select wire:model="payment_method_id" 
                                class="w-full px-4 py-3 border border-gray-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" @if($loop->first) selected @endif>{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Totales --}}
                <div class="space-y-3 mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">${{ number_format($this->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-lg">
                        <span class="font-bold text-gray-800 dark:text-gray-200">Total a pagar:</span>
                        <span class="font-bold text-blue-600 dark:text-blue-400 text-xl">${{ number_format($this->total, 2) }}</span>
                    </div>
                </div>

                {{-- Monto pagado y cambio --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">💰 Monto pagado</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-500">$</span>
                        <input type="text" 
                               wire:model="paid_amount"
                               wire:change="updatePaidAmount($event.target.value)"
                               placeholder="0.00"
                               class="w-full pl-8 pr-4 py-3 text-lg border border-gray-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               inputmode="decimal">
                    </div>
                    
                    {{-- Botón de pago exacto --}}
                    <button wire:click="payExactAmount"
                            class="w-full mt-3 px-4 py-3 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-800 transition-colors flex items-center justify-center gap-2 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Pago exacto
                    </button>
                </div>

                {{-- Información de pago --}}
                @if($this->change > 0)
                    <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl animate-pulse">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-green-800 dark:text-green-300">✅ Cambio a devolver:</span>
                            <span class="text-2xl font-bold text-green-800 dark:text-green-300">${{ number_format($this->change, 2) }}</span>
                        </div>
                    </div>
                @elseif($this->missingAmount > 0)
                    <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl animate-pulse">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-red-800 dark:text-red-300">❌ Falta dinero:</span>
                            <span class="text-2xl font-bold text-red-800 dark:text-red-300">${{ number_format($this->missingAmount, 2) }}</span>
                        </div>
                    </div>
                @elseif($this->paid_amount && floatval($this->paid_amount) == floatval($this->total))
                    <div class="mb-6 p-4 bg-blue-100 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-xl">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-blue-800 dark:text-blue-300">✓ Pago exacto</span>
                            <span class="text-xl font-bold text-blue-800 dark:text-blue-300">No hay cambio</span>
                        </div>
                    </div>
                @endif

                {{-- Botones de acción simplificados --}}
                <div class="space-y-3">
                    @php
                        $canCheckout = $this->canCheckout;
                    @endphp
                    
                    <button wire:click="checkout" 
                            wire:loading.attr="disabled"
                            @if(!$canCheckout) disabled @endif
                            class="w-full py-4 text-white font-bold text-lg rounded-xl transition-all duration-200 shadow-lg @if($canCheckout) bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 hover:shadow-xl disabled:opacity-50 @else bg-gray-400 dark:bg-neutral-700 cursor-not-allowed @endif">
                        <span wire:loading.remove wire:target="checkout">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Completar venta
                        </span>
                        <span wire:loading wire:target="checkout">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Procesando...
                        </span>
                    </button>

                    <div class="grid grid-cols-2 gap-3">
                        <button wire:click="savePendingSale" 
                                wire:loading.attr="disabled"
                                class="py-3 bg-yellow-500 text-white font-bold rounded-xl hover:bg-yellow-600 disabled:opacity-50 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                            </svg>
                            Guardar pendiente
                        </button>
                        <button wire:click="cancelSale" 
                                class="py-3 bg-red-500 text-white font-bold rounded-xl hover:bg-red-600 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancelar venta
                        </button>
                    </div>
                </div>

                {{-- Ventas pendientes --}}
                @if(!empty($pendingSales))
                    <div class="mt-6 pt-6 border-t dark:border-neutral-700">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-3">📋 Ventas pendientes</h3>
                        <div class="space-y-2 max-h-40 overflow-y-auto">
                            @foreach($pendingSales as $p)
                                <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-neutral-700 rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-600 transition-colors">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ date('H:i', strtotime($p['created_at'])) }} - {{ $p['item_count'] }} items
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Subtotal: ${{ number_format($p['subtotal'], 2) }}
                                        </div>
                                    </div>
                                    <button wire:click="loadPendingSale('{{ $p['id'] }}')" 
                                            class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        Cargar
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @else
            {{-- Mensaje cuando no hay productos en el carrito --}}
            <div class="flex-1 flex items-center justify-center p-6">
                <div class="text-center">
                    <div class="text-8xl mb-4">📋</div>
                    <p class="text-xl text-gray-600 dark:text-gray-400">Selecciona productos</p>
                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                        Agrega productos desde el catálogo para ver<br>
                        las opciones de pago y calcular el cambio
                    </p>
                </div>
            </div>
        @endif
    </div>

    {{-- Script para Alpine.js --}}
    <script>
        document.addEventListener('livewire:init', () => {
            // Auto-focus en el campo de búsqueda al cargar
            setTimeout(() => {
                const searchInput = document.querySelector('input[placeholder*="Buscar productos"]');
                if (searchInput) searchInput.focus();
            }, 100);
        });
    </script>
</div>