<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Product List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="GET" action="{{ route('product.index') }}" class="mb-4 flex items-center">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                            class="border p-2 rounded-lg w-1/4">
                        <button type="submit"
                            class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600">Cari</button>

                    </form>
                    <a href="{{ route('product.create') }}"
                        class="inline-block bg-indigo-500 text-white font-bold py-2 px-4 rounded hover:bg-indigo-600 mb-4">Add
                        New Product</a>

                    @if (session('success'))
                        <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500">{{ session('success') }}</div>
                    @elseif(session('error'))
                        <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500">{{ session('error') }}</div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                @php
                                    function sortHeader($column, $label, $currentSortBy, $currentSortDirection)
                                    {
                                        $nextDirection =
                                            $currentSortBy === $column && $currentSortDirection === 'asc'
                                                ? 'desc'
                                                : 'asc';
                                        $linkUrl = route('product.index', [
                                            'sort_by' => $column,
                                            'sort_direction' => $nextDirection,
                                        ]);

                                        // Tampilkan panah aktif (↑/↓)
                                        $arrow = '';
                                        if ($currentSortBy === $column) {
                                            $arrow =
                                                $currentSortDirection === 'asc'
                                                    ? '<span class="text-blue-600 font-bold">↑</span>'
                                                    : '<span class="text-blue-600 font-bold">↓</span>';
                                        } else {
                                            // Panah pasif (↑↓)
                                            $arrow = '<span class="text-gray-400">↑↓</span>';
                                        }

                                        return '
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="' .
                                            $linkUrl .
                                            '" class="hover:text-blue-600 flex items-center gap-1">
                            ' .
                                            $label .
                                            '
                            ' .
                                            $arrow .
                                            '
                        </a>
                    </th>
                ';
                                    }
                                @endphp

                                {!! sortHeader('id', 'ID', $sortBy, $sortDirection) !!}
                                {!! sortHeader('product_name', 'Product Name', $sortBy, $sortDirection) !!}
                                {!! sortHeader('unit', 'Unit', $sortBy, $sortDirection) !!}
                                {!! sortHeader('type', 'Type', $sortBy, $sortDirection) !!}
                                {!! sortHeader('information', 'Information', $sortBy, $sortDirection) !!}
                                {!! sortHeader('qty', 'Qty', $sortBy, $sortDirection) !!}
                                {!! sortHeader('producer', 'Producer', $sortBy, $sortDirection) !!}

                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr class="bg-white">
                                    {{-- ID --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->id }}</td>

                                    {{-- Product Name (Link ke Detail) --}}
                                    <td class="px-6 py-4 whitespace-nowrap border hover:text-blue-500 hover:underline">
                                        <a href="{{ route('product.detail', $product->id) }}">
                                            {{ $product->product_name }}
                                        </a>
                                    </td>

                                    {{-- Unit --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->unit }}</td>

                                    {{-- Type --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->type }}</td>

                                    {{-- Information --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->information }}</td>

                                    {{-- Qty --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->qty }}</td>

                                    {{-- Producer --}}
                                    <td class="px-6 py-4 whitespace-nowrap border">{{ $product->producer }}</td>

                                    {{-- Aksi (Edit & Hapus) --}}
                                    <td class="px-6 py-4 whitespace-nowrap border text-sm font-medium">
                                        <a href="{{ route('product.edit', $product->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                        <button class="text-red-600 hover:text-red-900"
                                            onclick="confirmDelete('{{ route('product.destroy', $product->id) }}')">Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                {{-- Pesan Jika Data Kosong --}}
                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-4 whitespace-nowrap border text-center text-red-600 font-bold">
                                        No products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $products->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                let form = document.createElement('form');
                form.action = deleteUrl;
                form.method = 'POST';
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    <script>
        // Cek jika ada pesan sukses dari session
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 2000, // Pop-up hilang setelah 2 detik
                showConfirmButton: false
            });
        @endif

        // Cek jika ada pesan error dari session (misal dari delete gagal)
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session('error') }}',
            });
        @endif

        // Cek jika ada error validasi (ketika create/update gagal)
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops... Validation Error!',
                html: `{!! implode('<br>', $errors->all()) !!}` // Tampilkan semua error validasi
            });
        @endif
    </script>
</x-app-layout>
