<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chính xác!</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 800px;
        margin: 80px auto;
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        position: relative;
    }

    h2 {
        text-align: center;
        color: #28a745;
        font-size: 28px;
        margin-bottom: 30px;
    }

    .back-link {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 10px 18px;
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

    pre {
        background-color: #f8f9fa;
        border-left: 5px solid #28a745;
        padding: 20px;
        border-radius: 8px;
        overflow-x: auto;
        white-space: pre-wrap;
        word-wrap: break-word;
        font-size: 16px;
        line-height: 1.5;
        color: #343a40;
    }

    @media (max-width: 600px) {
        .container {
            padding: 20px;
            margin: 40px 10px;
        }
        h2 {
            font-size: 24px;
        }
        .back-link {
            padding: 8px 14px;
            font-size: 13px;
        }
        pre {
            font-size: 14px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <a href="{{ url()->previous() }}" class="back-link">⬅ Quay lại</a>

    <h2>Chính xác!</h2>

    <pre>{{ $content }}</pre>
</div>
</body>
</html>
