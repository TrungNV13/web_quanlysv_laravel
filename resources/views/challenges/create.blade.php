<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tạo Challenge</title>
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
        position: relative;
    }

    h2 {
        text-align: center;
        color: #343a40;
        font-size: 28px;
        margin-bottom: 30px;
    }

    .back-link {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 10px 16px;
        background-color: #6c757d;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }
    .back-link:hover {
        background-color: #5a6268;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #495057;
    }

    input[type="text"],
    input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background-color: #0056b3;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
            margin: 40px 10px;
        }
        h2 {
            font-size: 24px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <a href="{{ url()->previous() }}" class="back-link">⬅ Quay lại</a>

    <h2>Tạo Challenge</h2>

    <form action="{{ route('challenges.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Gợi ý:</label>
        <input type="text" name="hint" required>

        <label>File TXT (tên file = đáp án):</label>
        <input type="file" name="file" required>

        <button type="submit">Tạo</button>
    </form>
</div>
</body>
</html>
