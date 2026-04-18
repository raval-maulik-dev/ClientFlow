@use('App\Enums\ProductStatus')
<x-app-layout>
    <x-slot name="title">Add Product</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Products
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Add product</h1>
            <p class="mt-1 text-sm text-dim">Add a new product to your catalogue.</p>
        </div>

        {{-- Form --}}
        <div class="bg-surface border border-line rounded-md p-6">
            <form method="POST" action="{{ route('products.store') }}" class="flex flex-col gap-5"
                  enctype="multipart/form-data"
                  x-data="{
                      loading: false,
                      name: '{{ old('name') }}',
                      imagePreview: null,
                      get slug() { return this.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); }
                  }"
                  @submit="loading = true">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <x-label for="name" value="Name *" />
                    <x-input id="name" type="text" name="name" :value="old('name')" required autofocus
                             placeholder="e.g. Premium Widget"
                             x-model="name" />
                    <x-input-error for="name" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="slug" value="Slug *" />
                        <x-input id="slug" type="text" name="slug" :value="old('slug')" required
                                 placeholder="e.g. premium-widget"
                                 x-bind:value="'{{ old('slug') }}' || slug" />
                        <x-input-error for="slug" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="sku" value="SKU" />
                        <x-input id="sku" type="text" name="sku" :value="old('sku')" placeholder="e.g. WDG-001" />
                        <x-input-error for="sku" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="image" value="Product image" />
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 rounded-md border border-line bg-subtle flex items-center justify-center overflow-hidden"
                             style="width: 80px; height: 80px;">
                            <template x-if="imagePreview">
                                <img :src="imagePreview" alt="Preview"
                                     style="width: 80px; height: 80px; object-fit: cover; display: block;" />
                            </template>
                            <template x-if="!imagePreview">
                                <svg class="w-6 h-6 text-dim/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </template>
                        </div>
                        <div class="flex-1 flex flex-col gap-1.5">
                            <input id="image" type="file" name="image" accept="image/*"
                                   class="block w-full text-sm text-dim file:mr-3 file:py-1.5 file:px-3 file:rounded-sm file:border file:border-line file:text-xs file:font-medium file:bg-subtle file:text-ink hover:file:bg-canvas transition-colors"
                                   @change="imagePreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" />
                            <p class="text-xs text-dim">JPG, PNG, GIF or WebP — max 2 MB</p>
                        </div>
                    </div>
                    <x-input-error for="image" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="description" value="Description" />
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Brief product description..."
                        class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('description') }}</textarea>
                    <x-input-error for="description" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="price" value="Price *" />
                        <x-input id="price" type="number" name="price" :value="old('price', '0.00')" required
                                 min="0" step="0.01" placeholder="0.00" />
                        <x-input-error for="price" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="status" value="Status *" />
                        <select id="status" name="status"
                                class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                            @foreach (ProductStatus::cases() as $case)
                                <option value="{{ $case->value }}" @selected(old('status', ProductStatus::Draft->value) === $case->value)>{{ $case->label() }}</option>
                            @endforeach
                        </select>
                        <x-input-error for="status" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="sort_order" value="Sort order" />
                    <x-input id="sort_order" type="number" name="sort_order" :value="old('sort_order', 0)" min="0" />
                    <x-input-error for="sort_order" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button :disabled="false" x-bind:disabled="loading" x-text="loading ? 'Saving…' : 'Save product'">Save product</x-button>
                    <a href="{{ route('products.index') }}"
                       class="text-sm text-dim hover:text-ink transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
