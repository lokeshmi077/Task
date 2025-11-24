<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:8px; text-align:center; }
        th { background:#f2f2f2; }
        a.button {
            padding:6px 12px;
            background:black;
            color:white;
            text-decoration:none;
        }
    </style>
</head>
<body style="font-family:Arial; padding:20px;">

<h2>Products</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ url('/admin/products/create') }}" class="button">+ Add Product</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Cat</th>
        <th>Color</th>
        <th>Size</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    @foreach($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->category->name }}</td>
        <td>{{ $p->color->name }}</td>
        <td>{{ $p->size->name }}</td>
        <td>{{ $p->qty }}</td>
        <td>{{ $p->price }}</td>
        <td>
            <img src="{{ asset('storage/products/'.$p->image) }}" width="50">
        </td>
        <td>
            <a href="{{ url('/admin/products/'.$p->id.'/edit') }}">Edit</a>
            
            <form action="{{ url('/admin/products/'.$p->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Delete product?')" style="color:red; border:none; background:none; cursor:pointer;">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
