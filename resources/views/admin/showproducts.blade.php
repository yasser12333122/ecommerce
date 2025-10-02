<x-layout>
    <x-nav></x-nav>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        table {
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            text-align: left;
        }

        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #76d461; /* theme green */
            color: #fff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .s1 {
            margin-top: 100px;
        }

        .edit {
            text-decoration: none;
            color: #76d461;
            font-weight: bold;
        }

        .edit1 {
            text-decoration: none;
            color: #c30606;
            font-weight: bold;
        }

.storage-badge {
    display: inline-block;
    padding: 5px 10px;
    margin: 2px;
    border-radius: 5px;
    background-color: #76d461;
    color: white;
    font-weight: bold;
    font-size: 0.9em;
}

    </style>

    <h1>ALL Store Products</h1>
    <section class="s1">
        <table>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Category</th>
                <th>Image</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Colors</th>
                <th>Storages</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="Image" width="80">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>

                    {{-- Colors --}}
                    <td>
                        @php
        $colors = json_decode($product->color, true) ?? [];
    @endphp
    @foreach ($colors as $color)
        <span class="color-badge">{{ $color }}</span>
    @endforeach
</td>
                    </td>

                    <td>
                        @php
                            $storages = json_decode($product->storage, true) ?? [];
                        @endphp
                        {{ implode(', ', $storages) }}
                    </td>

                    <td><a href="{{ route('editproductpage', $product->id) }}" class="edit">Edit</a></td>
                    <td><a href="{{ route('deleteproduct', $product->id) }}" class="edit1">Delete</a></td>
                </tr>
            @endforeach
        </table>
    </section>
</x-layout>
