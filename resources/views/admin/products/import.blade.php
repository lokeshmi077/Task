<!DOCTYPE html>
<html>
<head>
    <title>Import Products</title>
</head>
<body style="font-family: Arial; padding: 30px;">

<h2>Import Products</h2>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<form action="{{ url('/admin/products/import') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Select Excel File:</label>
    <input type="file" name="file" required>

    <button type="submit">Import</button>
</form>

</body>
</html>
