<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Product</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background: #f4f6f9;
        }

        .container {
            max-width: 800px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

    </style>

</head>


<body>

<div class="container mt-5 mb-5">

    <div class="card p-4">


        <h2 class="fw-bold">
            Edit Product
        </h2>

        <p class="text-muted">
            Update product information.
        </p>


        <form
            action="{{ route('products.update', $product->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')


            <!-- NAME -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Product Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ $product->name }}"
                    required>

            </div>


            <!-- CATEGORY -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    class="form-control"
                    value="{{ $product->category }}"
                    required>

            </div>


            <!-- PRICE -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Price
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        ₱
                    </span>

                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        class="form-control"
                        value="{{ $product->price }}"
                        required>

                </div>

            </div>


            <!-- STOCK -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Stock Quantity
                </label>

                <input
                    type="number"
                    name="stock"
                    min="0"
                    class="form-control"
                    value="{{ $product->stock }}"
                    required>

            </div>


            <!-- STATUS -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Status
                </label>

                <select
                    name="status"
                    class="form-select"
                    required>

                    <option
                        value="Available"
                        {{ $product->status === 'Available' ? 'selected' : '' }}>

                        Available

                    </option>


                    <option
                        value="Out of Stock"
                        {{ $product->status === 'Out of Stock' ? 'selected' : '' }}>

                        Out of Stock

                    </option>

                </select>

            </div>


            <!-- IMAGE -->

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Product Image
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/*">

            </div>


            <!-- BUTTONS -->

            <button
                type="submit"
                class="btn btn-primary">

                💾 Update Product

            </button>


            <a
                href="{{ route('products.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

</body>

</html>