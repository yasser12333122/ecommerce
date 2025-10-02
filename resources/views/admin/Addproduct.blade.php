<x-layout>
    <x-nav></x-nav>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #ffffff;
        }

        .login-container {
            background: #14213d;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            margin: 120px auto;
            color: white;
            text-align: center;
        }

        .login-container h1 {
            margin-bottom: 25px;
        }

        .btn-warning-custom {
            background-color: #fca311;
            border: none;
            color: white;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }

        .btn-warning-custom:hover {
            background-color: #e5a500;
        }
    </style>

    <div class="login-container">
        <h1>Add Product</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('addproduct') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Product Name -->
            <div class="mb-3 text-start">
                <input type="text" name="name" class="form-control" placeholder="Enter your product name" required>
                @error('name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 text-start">
                <textarea name="description" class="form-control" placeholder="Description" rows="4"></textarea>
            </div>

            <div class="mb-3 text-start">
                 <input type="number" name="price" class="form-control" placeholder="Price" step="0.01" min="0">
                @error('price')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 text-start">
                 <input type="number" name="sale" class="form-control" placeholder="old Price" step="0.01" min="0">
                @error('sale')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>



            <div class="mb-3 text-start">
                <input type="file" name="MainImage" class="form-control">
                @error('MainImage')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Additional Images -->
            <div class="mb-3 text-start">
                <input type="file" name="images[]" class="form-control" multiple>
                @error('images')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 text-start">
    <input type="text" name="colors" class="form-control" placeholder="Enter colors (comma separated)">
    @error('colors')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3 text-start">
    <input type="text" name="storages" class="form-control" placeholder="Enter storages (comma separated)">
    @error('storages')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
</div>


            <!-- Stock -->
            <div class="mb-3 text-start">
                <input type="number" name="stock" class="form-control" placeholder="Stock">
                @error('stock')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-4 text-start">
                <select name="category_id" class="form-select">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-warning btn-warning-custom w-100">ADD</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-layout>
