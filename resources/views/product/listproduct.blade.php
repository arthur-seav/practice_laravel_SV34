<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/3.1.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css">
</head>

<body>
    <div class="container">
        <h2 class="text-primary mt-4 "><i class="bi bi-boxes text-danger me-4"></i>List Product Information</h2>
        <a href="{{ route('product.store') }}" class="btn btn-primary"><i class="bi bi-patch-plus me-3"></i>Create</a>
        <table id="example" class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price($)</th>
                    <th>Quantities</th>
                    <th>Amount</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($product as $listproduct)
                    <tr>
                        <td>{{ $listproduct->productid}}</td>
                        <td>{{ $listproduct->productname}}</td>
                        <td>${{ number_format($listproduct->price, 2)}}</td>
                        <td>{{ $listproduct->quantity}}</td>
                        <td>${{ number_format($listproduct->amount, 2)}}</td>
                        <td>{{ $listproduct->description ?? 'N/A' }}</td>
                        <td>{{ $listproduct->category->categoryname}}</td>
                        <td>
                            <a href="{{ route('product.edit', $listproduct->productid) }}" class="btn btn-primary"><i
                                    class="bi bi-pencil-square"></i>Edit</a>
                            <a href="{{ route('product.delete', $listproduct->productid) }}" class="btn btn-danger"><i
                                    class="bi bi-trash-square"></i>Delete</a>
                        </td>
                    </tr>

                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price($)</th>
                    <th>Quantities</th>
                    <th>Amount</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </tfoot>
        </table>
    </div>



</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.bootstrap5.min.js"></script>
<script>new DataTable('#example');</script>

</html>