<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body style="font-family: Arial; max-width:400px; margin:50px auto;">

    <h2>Admin Login</h2>

    @if (session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ url('/admin/login') }}">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Username</label><br>
            <input type="text" name="username" value="{{ old('username') }}" required>
            @error('username') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label>Password</label><br>
            <input type="password" name="password" required>
            @error('password') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Login</button>
    </form>

</body>
</html>
