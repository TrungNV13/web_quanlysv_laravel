<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Giải đố</title>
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
        margin-bottom: 25px;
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

    .hint {
        background-color: #e9f7ef;
        border-left: 5px solid #28a745;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #155724;
    }

    .error-msg {
        background-color: #f8d7da;
        border-left: 5px solid #dc3545;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #721c24;
    }

    input[type="text"] {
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
        input[type="text"], button {
            font-size: 14px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <a href="{{ url()->previous() }}" class="back-link">⬅ Quay lại</a>

    <h2>Giải đố</h2>

    <div class="hint">
        <b>Gợi ý:</b> {{ $challenge->hint }}
    </div>

    @if(session('error'))
        <div class="error-msg">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('challenges.answer', $challenge->id) }}" method="POST">
        @csrf
        <input type="text" name="answer" placeholder="Nhập đáp án..." required>
        <button type="submit">Trả lời</button>
    </form>
</div>
</body>
</html>
