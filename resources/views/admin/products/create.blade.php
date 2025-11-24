<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>

<body style="font-family:Arial; max-width:600px; margin:auto; padding:20px;">

<h2>Add Product</h2>

<form action="{{ url('/admin/products') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Name</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <option value="">Select</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select><br><br>

    <label>Color</label><br>
    <select name="color_id" required>
        <option value="">Select</option>
        @foreach($colors as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select><br><br>

    <label>Size</label><br>
    <select name="size_id" required>
        <option value="">Select</option>
        @foreach($sizes as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select><br><br>

    <label>Qty</label><br>
    <input type="number" name="qty" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Image (JPG/PNG)</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>

    <button type="submit" style="padding:10px 20px; background:black; color:white;">Save</button>
</form>

</body>
</html>
