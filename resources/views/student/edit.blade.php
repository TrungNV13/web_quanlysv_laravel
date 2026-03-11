<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chỉnh sửa thông tin cá nhân</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 500px;
        margin: 80px auto;
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #343a40;
        margin-bottom: 25px;
    }

    .success-msg {
        background-color: #e9f7ef;
        border-left: 5px solid #38c172;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #155724;
        font-weight: 500;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #495057;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 16px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    button, a {
        padding: 12px 18px;
        border-radius: 6px;
        font-size: 16px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        text-align: center;
    }

    button {
        background-color: #38c172;
        color: white;
    }
    button:hover {
        background-color: #2f9e5a;
    }

    a {
        background-color: #6c757d;
        color: white;
    }
    a:hover {
        background-color: #5a6268;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
            margin: 40px 10px;
        }
        button, a {
            width: 100%;
            text-align: center;
        }
        .form-actions {
            flex-direction: column;
        }
    }
</style>
</head>
<body>
<div class="container">
    <h1>Chỉnh sửa thông tin cá nhân</h1>

    @if(session('success'))
        <div class="success-msg">{{ session('success') }}</div>
    @endif

    <form action="{{ route('student.update') }}" method="POST">
        @csrf

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $user->phone }}">

        <label>Mật khẩu mới (nếu muốn đổi):</label>
        <input type="password" name="password">

        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a href="{{ route('dashboard') }}">Quay lại</a>
        </div>
    </form>
</div>
</body>
</html>
