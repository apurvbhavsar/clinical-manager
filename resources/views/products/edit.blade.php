<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Product') }}
            </h2>
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back to Products
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('products.update', $product) }}" id="product-form">
                        @csrf
                        @method('PUT')

                        <!-- Category -->
                        <div class="mb-4">
                            <label for="category" class="block font-medium text-sm text-gray-700">Category <span
                                    class="text-red-500">*</span></label>
                            <select id="category" name="category"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category => $subcategories)
                                    <option value="{{ $category }}"
                                        {{ old('category', $product->category) == $category ? 'selected' : '' }}>
                                        {{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subcategory -->
                        <div class="mb-4">
                            <label for="subcategory" class="block font-medium text-sm text-gray-700">Subcategory <span
                                    class="text-red-500">*</span></label>
                            <select id="subcategory" name="subcategory"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">Select Subcategory</option>
                            </select>
                            @error('subcategory')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="block font-medium text-sm text-gray-700">Product Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $product->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required maxlength="255">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <label for="price" class="block font-medium text-sm text-gray-700">Price <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="price" name="price"
                                value="{{ old('price', $product->price) }}" step="0.01" min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                            @error('price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="mb-4">
                            <label for="quantity" class="block font-medium text-sm text-gray-700">Quantity <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="quantity" name="quantity"
                                value="{{ old('quantity', $product->quantity) }}" min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                            @error('quantity')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block font-medium text-sm text-gray-700">Status <span
                                    class="text-red-500">*</span></label>
                            <select id="status" name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="active"
                                    {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive"
                                    {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Category/Subcategory dynamic dropdown
                const categories = @json($categories);
                const oldSubcategory = "{{ old('subcategory', $product->subcategory) }}";
                const categorySelect = document.getElementById('category');
                const subcategorySelect = document.getElementById('subcategory');

                function updateSubcategories() {
                    const category = categorySelect.value;

                    // Clear existing options
                    subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';

                    // Add new options
                    if (category && categories[category]) {
                        categories[category].forEach(function(subcategory) {
                            const option = document.createElement('option');
                            option.value = subcategory;
                            option.textContent = subcategory;
                            if (oldSubcategory && oldSubcategory === subcategory) {
                                option.selected = true;
                            }
                            subcategorySelect.appendChild(option);
                        });
                    }
                }

                // Add event listener for category change
                categorySelect.addEventListener('change', updateSubcategories);

                // Trigger on page load
                updateSubcategories();

                // Form Validation
                const validator = new FormValidator('#product-form', {
                    category: [{
                        type: 'required',
                        message: 'Please select a category.'
                    }],
                    subcategory: [{
                        type: 'required',
                        message: 'Please select a subcategory.'
                    }],
                    name: [{
                            type: 'required',
                            message: 'Product name is required.'
                        },
                        {
                            type: 'minLength',
                            min: 2,
                            message: 'Product name must be at least 2 characters.'
                        },
                        {
                            type: 'maxLength',
                            max: 255,
                            message: 'Product name must not exceed 255 characters.'
                        }
                    ],
                    price: [{
                            type: 'required',
                            message: 'Price is required.'
                        },
                        {
                            type: 'numeric',
                            message: 'Price must be a valid number.'
                        },
                        {
                            type: 'min',
                            value: 0,
                            message: 'Price cannot be negative.'
                        },
                        {
                            type: 'max',
                            value: 9999999.99,
                            message: 'Price must not exceed 9,999,999.99.'
                        }
                    ],
                    quantity: [{
                            type: 'required',
                            message: 'Quantity is required.'
                        },
                        {
                            type: 'integer',
                            message: 'Quantity must be a whole number.'
                        },
                        {
                            type: 'min',
                            value: 0,
                            message: 'Quantity cannot be negative.'
                        }
                    ],
                    status: [{
                        type: 'required',
                        message: 'Please select a status.'
                    }]
                });
            });
        </script>
    @endpush
</x-app-layout>
