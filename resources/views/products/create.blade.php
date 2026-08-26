<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Product</title>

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

        <div class="mb-4">

            <h2 class="fw-bold">
                Add Product
            </h2>

            <p class="text-muted">
                Add a new product to your inventory.
            </p>

        </div>


        <form
            action="{{ route('products.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf


            <!-- Product Name -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Product Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter product name"
                    required>

            </div>


            <!-- Category -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    class="form-control"
                    placeholder="Example: Electronics"
                    required>

            </div>


            <!-- Price -->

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
                        placeholder="0.00"
                        required>

                </div>

            </div>


            <!-- Stock -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Stock Quantity
                </label>

                <input
                    type="number"
                    name="stock"
                    min="0"
                    class="form-control"
                    placeholder="Enter stock quantity"
                    required>

            </div>


            <!-- Status -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Status
                </label>

                <select
                    name="status"
                    class="form-select"
                    required>

                    <option value="Available">
                        Available
                    </option>

                    <option value="Out of Stock">
                        Out of Stock
                    </option>

                </select>

            </div>


            <!-- Image -->

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Product Image
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/*">

                <small class="text-muted">
                    Upload a product image.
                </small>

            </div>


            <!-- Buttons -->

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success">

                    Add Product

                </button>


                <a
                    href="{{ route('products.index') }}"
                    class="btn btn-secondary">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>