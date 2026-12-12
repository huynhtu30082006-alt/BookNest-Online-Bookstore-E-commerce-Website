<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - BookNest Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F4F7FA] font-sans leading-normal tracking-normal">
    <div class="container mx-auto px-4 py-8 max-w-xl">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Edit Product
            </h1>

            <a href="{{ route('admin.products.index') }}"
               class="bg-[#64748B] hover:bg-[#334155] text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">

            <form action="{{ route('admin.products.update', $product->id) }}" 
                  method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Product Name -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="name">
                        Product Name
                    </label>

                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                           id="name"
                           type="text"
                           name="name"
                           value="{{ old('name', $product->name) }}"
                           required>
                </div>

                <!-- Author -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="author">
                        Author
                    </label>

                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                           id="author"
                           type="text"
                           name="author"
                           value="{{ old('author', $product->author) }}"
                           required>
                </div>

                <!-- Category -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="category_id">
                        Category
                    </label>

                    <select class="shadow border rounded w-full py-2 px-3 text-[#334155]"
                            id="category_id"
                            name="category_id"
                            required>

                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Guest Price -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="guest_price">
                        Guest Price
                    </label>

                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                           id="guest_price"
                           type="number"
                           step="0.01"
                           name="guest_price"
                           value="{{ old('guest_price', $product->guest_price) }}"
                           required>
                </div>

                <!-- Member Price -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="member_price">
                        Member Price (Must be &lt;= Guest Price)
                    </label>

                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                           id="member_price"
                           type="number"
                           step="0.01"
                           name="member_price"
                           value="{{ old('member_price', $product->member_price) }}"
                           required>
                </div>

                <!-- Stock -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="stock">
                        Stock
                    </label>

                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                           id="stock"
                           type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', $product->stock) }}"
                           required>
                </div>

                <!-- Product Status - H5 -->
                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="status">
                        Product Status
                    </label>

                    <select class="shadow border rounded w-full py-2 px-3 text-[#334155]"
                            id="status"
                            name="status"
                            required>

                        <option value="active"
                            {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive"
                            {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                    <p class="text-xs text-[#64748B] mt-2">
                        Inactive products cannot be purchased by customers.
                        Existing order history will be preserved.
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="image">Cover Image</label>
                    @if($product->image_url)
                        <img src="{{ asset($product->image_url) }}" alt="Current cover of {{ $product->name }}"
                            class="h-32 w-auto rounded border mb-2">
                    @endif
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155]"
                        id="image" type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp">
                    <p class="text-xs text-[#64748B] mt-2">Leave empty to keep the current image. JPG, PNG or WEBP, max 2 MB.</p>
                </div>
                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-[#334155] text-sm font-bold mb-2" for="description">
                        Description
                    </label>

                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155] leading-relaxed"
                            id="description"
                            name="description"
                            rows="4"
                            wrap="soft"
                            style="overflow: hidden; resize: none; overflow-wrap: anywhere;">{{ old('description', $product->description) }}</textarea>
                </div>

                <script>
                    const description = document.getElementById('description');

                    function autoResize() {
                        description.style.height = 'auto';
                        description.style.height =
                            (description.scrollHeight + description.offsetHeight - description.clientHeight) + 'px';
                    }

                    description.addEventListener('input', autoResize);
                    window.addEventListener('resize', autoResize);

                    autoResize();
                </script>
                <!-- Submit Button -->
                <div class="flex items-center justify-between">
                    <button class="bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold py-2 px-4 rounded"
                            type="submit">

                        Update Product

                    </button>
                </div>

            </form>
        </div>
    </div>
</body>
</html>