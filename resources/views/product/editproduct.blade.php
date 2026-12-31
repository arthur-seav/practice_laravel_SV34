<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT PRODUCT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h3 class="mb-0">
                            <i class="bi bi-pencil-square"></i>
                            EDIT PRODUCT INFORMATION
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form
                            action="{{ route('product.update', $product->productid) }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                            <!-- PRODUCT ID -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Product ID
                                </label>
                                <input type="text" class="form-control bg-light" value="{{ $product->productid }}"
                                    readonly>
                            </div>
                            <!-- PRODUCT NAME -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Product Name
                                </label>
                                <input type="text" name="productname" class="form-control"
                                    value="{{ old('productname', $product->productname) }}"
                                    required>
                            </div>
                            <!-- PRICE -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Price ($)
                                </label>
                                <input type="number" name="price" class="form-control" min="0" step="0.01"
                                    value="{{ old('price', $product->price) }}"
                                    required>
                            </div>
                            <!-- QUANTITY -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Quantity
                                </label>
                                <input type="number" name="quantity" class="form-control" min="0"
                                    value="{{ old('quantity', $product->quantity) }}"
                                    required>
                            </div>
                            <!-- CATEGORY -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Category
                                </label>
                                <select name="catid" class="form-select" required>
                                    <option value="">
                                        -- Select Category --
                                    </option>
                                    @foreach ($category as $categorys)
                                        <option value="{{ $categorys->categoryid }}"
                                            {{ old('catid', $product->catid) == $categorys->categoryid ? 'selected' : '' }}>
                                            {{ $categorys->categoryname }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- DESCRIPTION -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Description
                                </label>
                                <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                            </div>
                            <!-- BUTTONS -->
                            <div class="d-flex gap-2">
                                <a href="{{ route('product.list') }}" class="btn btn-secondary w-50">
                                    <i class="bi bi-arrow-left"></i>
                                    Back
                                </a>
                                <button type="submit" class="btn btn-primary w-50">
                                    <i class="bi bi-check-circle"></i>
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>