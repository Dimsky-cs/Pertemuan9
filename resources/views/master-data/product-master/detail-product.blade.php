<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product Detail') }} [cite: 246]
        </h2>
    </x-slot>

    <div class="container mx-auto p-4"> [cite: 249]
        <div class="overflow-x-auto rounded-lg bg-white p-6 shadow-md"> [cite: 250]
            [cite: 251]
            <a href="{{ route('product.index') }}" class="text-blue-500 hover:underline">
                << Back</a> [cite: 252]

                    <div class="mt-4"> [cite: 253]
                        <h3 class="mb-4 text-2xl font-semibold">{{ $product->product_name }}</h3> [cite: 254]
                        <p><strong>ID:</strong> {{ $product->id }}</p> [cite: 255]
                        <p><strong>Unit:</strong> {{ $product->unit }}</p> [cite: 256]
                        <p><strong>Type:</strong> {{ $product->type }}</p> [cite: 257]
                        <p><strong>Information:</strong> {{ $product->information }}</p> [cite: 259]
                        <p><strong>Quantity:</strong> {{ $product->qty }}</p> [cite: 260]
                        <p><strong>Producer:</strong> {{ $product->producer }}</p> [cite: 261]
                    </div>
        </div>
    </div>
</x-app-layout>
