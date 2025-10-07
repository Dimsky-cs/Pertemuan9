<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create New Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <x-auth-session-status class="mb-4" :status="session('success')" />

                    <form action="{{ route('product.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
                            <input type="text" id="product_name" name="product_name" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
                            <select id="unit" name="unit" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" required>
                                <option value="" disabled selected>Select a unit</option>
                                <option value="kg">Kilogram (kg)</option>
                                <option value="ltr">Liter (ltr)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="box">Box</option>
                            </select>
                        </div>
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                            <input type="text" id="type" name="type" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label for="information" class="block text-sm font-medium text-gray-700">Information</label>
                            <textarea id="information" name="information" rows="3" class="block w-full p-2 mt-1 border border-gray-300 rounded-md"></textarea>
                        </div>
                        <div>
                            <label for="qty" class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input type="number" id="qty" name="qty" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label for="producer" class="block text-sm font-medium text-gray-700">Producer</label>
                            <input type="text" id="producer" name="producer" class="block w-full p-2 mt-1 border border-gray-300 rounded-md" required>
                        </div>

                        <button type="submit" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                            Submit
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
