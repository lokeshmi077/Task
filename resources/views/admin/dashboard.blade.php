<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>

<body style="font-family: Arial; padding:20px">

    <h2>Welcome to Admin Dashboard</h2>

    <p>You are successfully logged in!</p>

    <div style="margin-top:20px;">
        <a href="{{ url('/admin/products') }}">Manage Products</a> |
        <a href="{{ url('/admin/categories') }}">Manage Categories</a> |
        <a href="{{ url('/admin/logout') }}">Logout</a>
    </div>

</body>
</html>
