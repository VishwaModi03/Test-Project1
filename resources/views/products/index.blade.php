<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
<div>

<h2>Product List</h2>

<input type="text" id="search" placeholder="Search product..." autocomplete="off">
<br><br>

<table border="1" width="50%">
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Image</th>
        </tr>
    </thead>

    <tbody id="productTable">
        {{-- Initial load (ALL records) --}}
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td><img src="{{asset('storage/products/'.$product->image)}}" alt="Product Image"></td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('products.create') }}">Add New Product</a>

</div>

<script>
$(document).ready(function () {

    $('#search').on('keyup', function () {
        let query = $(this).val();

        $.ajax({
            url: "{{ route('products.search') }}",
            type: "GET",
            data: { query: query },
            success: function (data) {
                let html = '';

                if (data.length > 0) {
                    $.each(data, function (index, product) {
                        html += `<tr>
                            <td>${product.name}</td>
                            <td>${product.price}</td>
                            <td>${product.quantity}</td>
                        </tr>`;
                    });
                } else {
                    html = `<tr>
                        <td colspan="3">No records found</td>
                    </tr>`;
                }

                $('#productTable').html(html);
            }
        });
    });

});
</script>
</body>
