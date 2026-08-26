<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Product Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background: linear-gradient(135deg, #f5f0ff 0%, #faf9ff 50%, #f3edff 100%);
            min-height: 100vh;
            color: #2d2540;
        }

        .main-container {
            max-width: 1200px;
        }

        /* HEADER */

        h1 {
            color: #3b2463;
            letter-spacing: -0.5px;
        }

        .text-muted {
            color: #81758f !important;
        }

        /* CARDS */

        .card {
            border: none;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 35px rgba(91, 55, 135, 0.10);
        }

        /* BUTTONS */

        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: #7c3aed;
            border-color: #7c3aed;
        }

        .btn-primary:hover {
            background: #6d28d9;
            border-color: #6d28d9;
            transform: translateY(-1px);
        }

        .btn-success {
            background: #8b5cf6;
            border-color: #8b5cf6;
        }

        .btn-success:hover {
            background: #7c3aed;
            border-color: #7c3aed;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #dc4c8a;
            border-color: #dc4c8a;
        }

        .btn-danger:hover {
            background: #c83b78;
            border-color: #c83b78;
        }

        .btn-secondary {
            background: #6b5b7b;
            border-color: #6b5b7b;
        }

        /* SEARCH */

        .search-box {
            max-width: 450px;
        }

        .form-control {
            border: 1px solid #ddd3ed;
            border-radius: 10px 0 0 10px;
            padding: 10px 14px;
            color: #3b2463;
            background: #fff;
        }

        .form-control:focus {
            border-color: #9b6bea;
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.12);
        }

        /* TABLE */

        .table {
            margin-bottom: 0;
        }

        .table thead {
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead th {
            background: #4c2875 !important;
            color: white;
            border: none;
            padding: 15px 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .table tbody td {
            padding: 14px 12px;
            border-color: #eee8f5;
            color: #443950;
        }

        .table-hover tbody tr:hover {
            background-color: #faf7ff;
        }

        /* PRODUCT IMAGE */

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #eee5fa;
        }

        .no-image {
            width: 60px;
            height: 60px;
            background: #f0eafa;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 11px;
            color: #857894;
        }

        /* PRODUCT NAME */

        .table strong {
            color: #3d2854;
        }

        /* BADGES */

        .badge {
            border-radius: 20px;
            padding: 7px 12px;
            font-weight: 500;
        }

        .badge.bg-secondary {
            background: #eee6fa !important;
            color: #6d3fa0;
        }

        .badge.bg-success {
            background: #e6f7ee !important;
            color: #238653;
        }

        .badge.bg-danger {
            background: #fde9f0 !important;
            color: #c23d6d;
        }

        /* ALERTS */

        .alert {
            border: none;
            border-radius: 12px;
        }

        .alert-success {
            background: #eaf8f0;
            color: #24764b;
        }

        .alert-info {
            background: #f0eaff;
            color: #65439a;
        }

        /* ACTION BUTTONS */

        td .btn-sm {
            padding: 7px 11px;
            margin-right: 3px;
        }

        /* MOBILE */

        @media (max-width: 768px) {

            .container {
                padding-left: 15px;
                padding-right: 15px;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: stretch !important;
                gap: 15px;
            }

            .search-box {
                max-width: 100%;
                width: 100%;
            }

            .card {
                padding: 20px !important;
            }

            h1 {
                font-size: 28px;
            }

        }

    </style>

</head>


<body>

<div class="container main-container mt-5 mb-5">


    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold mb-1">
                Product Management
            </h1>

            <p class="text-muted mb-0">
                Manage your products and inventory.
            </p>

        </div>


        <a
            href="{{ route('products.create') }}"
            class="btn btn-success">

            + Add Product

        </a>

    </div>



    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif



    <!-- PRODUCT CARD -->

    <div class="card p-4">


        <!-- TITLE + SEARCH -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="mb-0">
                Product List
            </h4>


            <!-- SEARCH FORM -->

            <form
                action="{{ route('products.index') }}"
                method="GET"
                class="search-box">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search product..."
                        value="{{ $search ?? '' }}">


                    <button
                        type="submit"
                        class="btn btn-primary">

                        🔍 Search

                    </button>


                    @if(!empty($search))

                        <a
                            href="{{ route('products.index') }}"
                            class="btn btn-outline-secondary">

                            Clear

                        </a>

                    @endif

                </div>

            </form>

        </div>



        <!-- SEARCH RESULT MESSAGE -->

        @if(!empty($search))

            <div class="alert alert-info">

                Search results for:

                <strong>
                    "{{ $search }}"
                </strong>

                —

                {{ $products->count() }} result(s) found.

            </div>

        @endif



        <!-- PRODUCT TABLE -->

        <div class="table-responsive">

            <table class="table table-hover align-middle">


                <thead class="table-dark">

                    <tr>

                        <th>Image</th>

                        <th>Product Name</th>

                        <th>Category</th>

                        <th>Price</th>

                        <th>Stock</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>



                <tbody>


                    @forelse($products as $product)


                    <tr>


                        <!-- IMAGE -->

                        <td>

                            @if($product->image)

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    class="product-image">

                            @else

                                <div class="no-image">
                                    No Image
                                </div>

                            @endif

                        </td>



                        <!-- NAME -->

                        <td>

                            <strong>
                                {{ $product->name }}
                            </strong>

                        </td>



                        <!-- CATEGORY -->

                        <td>

                            <span class="badge bg-secondary">

                                {{ $product->category }}

                            </span>

                        </td>



                        <!-- PRICE -->

                        <td>

                            ₱{{ number_format($product->price, 2) }}

                        </td>



                        <!-- STOCK -->

                        <td>

                            {{ $product->stock }}

                        </td>



                        <!-- STATUS -->

                        <td>

                            @if($product->status === 'Available')

                                <span class="badge bg-success">
                                    Available
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Out of Stock
                                </span>

                            @endif

                        </td>



                        <!-- ACTIONS -->

                        <td>


                            <!-- EDIT -->

                            <a
                                href="{{ route('products.edit', $product->id) }}"
                                class="btn btn-sm btn-primary">

                                ✏️ Edit

                            </a>



                            <!-- DELETE -->

                            <form
                                action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">

                                @csrf

                                @method('DELETE')


                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger">

                                    🗑️ Delete

                                </button>

                            </form>


                        </td>


                    </tr>


                    @empty


                    <tr>

                        <td
                            colspan="7"
                            class="text-center py-5">

                            @if(!empty($search))

                                <h5 class="text-muted">
                                    No products found
                                </h5>

                                <p class="text-muted">
                                    Try searching for another product.
                                </p>

                                <a
                                    href="{{ route('products.index') }}"
                                    class="btn btn-secondary">

                                    Clear Search

                                </a>

                            @else

                                <h5 class="text-muted">
                                    No products available
                                </h5>

                                <a
                                    href="{{ route('products.create') }}"
                                    class="btn btn-success">

                                    + Add Product

                                </a>

                            @endif

                        </td>

                    </tr>


                    @endforelse


                </tbody>

            </table>

        </div>


    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>