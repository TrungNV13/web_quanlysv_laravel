<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa thông tin sinh viên</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .back-link {
        display: inline-block;
        margin: 30px auto 0 auto;
        padding: 10px 18px;
        background-color: #6c757d;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.3s, transform 0.2s;
    }

    .back-link:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
    }

    .container {
        max-width: 500px;
        margin: 40px auto 80px;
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

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #495057;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #38c172;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #2f9e5a;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
            margin: 40px 10px;
        }
        button, .back-link {
            font-size: 14px;
        }
    }
</style>
</head>
<body>

<div style="text-align: center;">
    <a href="{{ route('dashboard') }}" class="back-link">⬅ Quay lại</a>
</div>

<div class="container">
    <h1>Sửa thông tin sinh viên</h1>

    <form action="{{ route('teacher.update', $user->id) }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ $user->name }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $user->email }}" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $user->phone }}">

        <label>Password mới (nếu muốn đổi):</label>
        <input type="password" name="password">

        <button type="submit">Cập nhật</button>
    </form>
</div>

</body>
</html>
