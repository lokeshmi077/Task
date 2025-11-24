<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>

<body style="font-family:Arial; max-width:600px; margin:auto; padding:20px;">

<h2>Edit Product</h2>

<form action="{{ url('/admin/products/'.$product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Name</label><br>
    <input type="text" name="name" value="{{ $product->name }}" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @if($product->category_id == $c->id) selected @endif>
                {{ $c->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Color</label><br>
    <select name="color_id" required>
        @foreach($colors as $c)
            <option value="{{ $c->id }}" @if($product->color_id == $c->id) selected @endif>
                {{ $c->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Size</label><br>
    <select name="size_id" required>
        @foreach($sizes as $s)
            <option value="{{ $s->id }}" @if($product->size_id == $s->id) selected @endif>
                {{ $s->name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Qty</label><br>
    <input type="number" name="qty" value="{{ $product->qty }}" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required><br><br>

    <label>Current Image</label><br>
    <img src="{{ asset('storage/products/'.$product->image) }}" width="80"><br><br>

    <label>Change Image (optional)</label><br>
    <input type="file" name="image" accept="image/*"><br><br>

    <button type="submit" style="padding:10px 20px; background:black; color:white;">Update</button>
</form>

</body>
</html>
