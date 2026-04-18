<x-app-layout>
    <x-slot name="title">Record Purchase</x-slot>

    <div class="max-w-3xl mx-auto px-6 py-8 flex flex-col gap-6"
         x-data="purchaseForm({{ $products->toJson() }}, {{ $selectedCustomerId ?? 'null' }})">

        {{-- Header --}}
        <div>
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Purchases
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Record purchase</h1>
            <p class="mt-1 text-sm text-dim">Log a sale against a customer.</p>
        </div>

        <form method="POST" action="{{ route('purchases.store') }}" class="flex flex-col gap-6" @submit="loading = true">
            @csrf

            {{-- Details card --}}
            <div class="bg-surface border border-line rounded-md p-6 flex flex-col gap-5">
                <h2 class="font-semibold text-sm">Purchase details</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="customer_id" value="Customer *" />
                        <select id="customer_id" name="customer_id" required
                                class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                            <option value="">Select a customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected(old('customer_id', $selectedCustomerId) == $customer->id)>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error for="customer_id" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="purchased_at" value="Date *" />
                        <x-input id="purchased_at" type="date" name="purchased_at"
                                 :value="old('purchased_at', date('Y-m-d'))" required />
                        <x-input-error for="purchased_at" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="status" value="Status *" />
                        <select id="status" name="status"
                                class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                            <option value="completed" @selected(old('status', 'completed') === 'completed')>Completed</option>
                            <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                            <option value="refunded" @selected(old('status') === 'refunded')>Refunded</option>
                        </select>
                        <x-input-error for="status" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="notes" value="Notes" />
                    <textarea id="notes" name="notes" rows="2"
                              placeholder="Any notes about this purchase..."
                              class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('notes') }}</textarea>
                    <x-input-error for="notes" />
                </div>
            </div>

            {{-- Line items card --}}
            <div class="bg-surface border border-line rounded-md p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-sm">Items</h2>
                    <button type="button" @click="addItem()"
                            class="inline-flex items-center gap-1.5 text-xs text-dim border border-line rounded-sm px-2.5 py-1 hover:text-ink hover:border-ink transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add item
                    </button>
                </div>

                <x-input-error for="items" />

                <div class="flex flex-col gap-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-2 items-end">
                            {{-- Product --}}
                            <div class="col-span-12 sm:col-span-5 flex flex-col gap-1">
                                <label class="text-xs text-dim" x-show="index === 0">Product</label>
                                <select :name="`items[${index}][product_id]`" x-model="item.product_id"
                                        @change="onProductChange(index)"
                                        class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                                    <option value="">Select product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Qty --}}
                            <div class="col-span-4 sm:col-span-2 flex flex-col gap-1">
                                <label class="text-xs text-dim" x-show="index === 0">Qty</label>
                                <input type="number" :name="`items[${index}][quantity]`"
                                       x-model.number="item.quantity"
                                       @input="item.subtotal = (item.quantity * item.unit_price).toFixed(2)"
                                       min="1" placeholder="1"
                                       class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors" />
                            </div>
                            {{-- Unit price --}}
                            <div class="col-span-4 sm:col-span-3 flex flex-col gap-1">
                                <label class="text-xs text-dim" x-show="index === 0">Unit price</label>
                                <input type="number" :name="`items[${index}][unit_price]`"
                                       x-model.number="item.unit_price"
                                       @input="item.subtotal = (item.quantity * item.unit_price).toFixed(2)"
                                       min="0" step="0.01" placeholder="0.00"
                                       class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors" />
                            </div>
                            {{-- Subtotal --}}
                            <div class="col-span-3 sm:col-span-2 flex flex-col gap-1">
                                <label class="text-xs text-dim" x-show="index === 0">Subtotal</label>
                                <div class="px-3 py-2 text-sm text-dim text-right" x-text="Number(item.subtotal).toFixed(2)"></div>
                            </div>
                            {{-- Remove --}}
                            <div class="col-span-1 flex items-center justify-end pb-0.5">
                                <button type="button" @click="removeItem(index)"
                                        x-show="items.length > 1"
                                        class="text-dim hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Total --}}
                <div class="flex justify-end pt-3 border-t border-line">
                    <div class="flex items-center gap-6">
                        <span class="text-sm text-dim">Total</span>
                        <span class="text-lg font-semibold" x-text="total"></span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <x-button x-bind:disabled="loading" x-text="loading ? 'Saving…' : 'Save purchase'">Save purchase</x-button>
                <a href="{{ route('purchases.index') }}" class="text-sm text-dim hover:text-ink transition-colors">Cancel</a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function purchaseForm(products, selectedCustomerId) {
            return {
                loading: false,
                items: [{ product_id: '', quantity: 1, unit_price: 0, subtotal: '0.00' }],
                products: products,

                get total() {
                    return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0).toFixed(2);
                },

                addItem() {
                    this.items.push({ product_id: '', quantity: 1, unit_price: 0, subtotal: '0.00' });
                },

                removeItem(index) {
                    if (this.items.length > 1) this.items.splice(index, 1);
                },

                onProductChange(index) {
                    const product = this.products.find(p => p.id == this.items[index].product_id);
                    if (product) {
                        this.items[index].unit_price = parseFloat(product.price);
                        this.items[index].subtotal = (this.items[index].quantity * this.items[index].unit_price).toFixed(2);
                    }
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
