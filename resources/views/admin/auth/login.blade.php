<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* ដាក់ពណ៌អោយស្អាតជាងមុន */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 40px;
            width: 360px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: bold;
        }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        input {
            width: 100%; padding: 12px; border: 1px solid #ddd;
            border-radius: 8px; outline: none; box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input:focus { border-color: #764ba2; }
        button {
            width: 100%; padding: 12px; background: #764ba2;
            border: none; color: #fff; font-size: 16px; font-weight: bold;
            border-radius: 8px; cursor: pointer; transition: background 0.3s;
        }
        button:hover { background: #5b3a7d; }
        .error { color: #e74c3c; margin-top: 15px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🔐 Admin Access</h2>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit">Login to Dashboard</button>
        </form>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

</body>
</html>