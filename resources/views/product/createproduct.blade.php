<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-5 shadow-lg p-5 bg-white rounded-3">
        <form method="post" action="{{ route('product.store') }}">
            @csrf
            <h1 class="text-center mb-4 text-success h2">CREATE PRODUCT INFORMATION</h1>
            <div class="mb-3">
                <label for="productname">Product Name</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-box-seam"></i>
                    </span>
                    <input type="text" class="form-control" name="productname" id="productname"
                        placeholder="Enter your productname" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="price">Price</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-coin"></i>
                    </span>
                    <input type="text" class="form-control" name="price" id="price" placeholder="Enter your price"
                        required>
                </div>

            </div>
            <div class="mb-3">
                <label for="quantity">Quantity</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-boxes"></i>
                    </span>
                    <input type="text" class="form-control" name="quantity" id="quantity"
                        placeholder="Enter your quantity" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="description">Description</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-chat-right-text" size="24"></i>
                    </span>
                    <textarea class="form-control" name="description" id="description"
                        placeholder="Enter your description" required></textarea>
                </div>

            </div>
            <div class="mb-3">
                <label for="categoryname">Category Name</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-tags"></i>
                    </span>
                    <select class="form-select" name="catid" id="categoryname" required>
                        <option value="" selected>Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->categoryid }}" {{old('categoryid') == $category->categoryid ? 'selected' : ''}}>{{ $category->categoryname }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-success w-50 me-2">Submit</button>
                <a href="" type="reset" class="btn btn-danger w-50 me-2">Clear</a>
                <a href="{{ route('product.list') }}" type="button" class="btn btn-info">GO</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>