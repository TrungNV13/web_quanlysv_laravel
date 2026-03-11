<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tin nhắn nhận được</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 800px;
        margin: 50px auto;
        padding: 20px;
        position: relative;
    }

    h1 {
        text-align: center;
        color: #343a40;
        margin-bottom: 30px;
    }

    .back-link {
        position: absolute;
        top: 25px;
        right: 30px;
        padding: 8px 16px;
        background-color: #3490dc;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }
    .back-link:hover {
        background-color: #2779bd;
    }

    .message-card {
        background-color: #fff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        position: relative;
    }

    .message-card b {
        color: #495057;
    }

    .delete-btn {
        margin-top: 10px;
        padding: 8px 14px;
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .delete-btn:hover {
        background-color: #c82333;
    }

    @media (max-width: 600px) {
        .container {
            padding: 15px;
            margin: 40px 10px;
        }
        .back-link {
            padding: 6px 12px;
            font-size: 13px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <a href="{{ route('dashboard') }}" class="back-link">⬅ Quay lại</a>
    <h1>Tin nhắn nhận được</h1>

    @foreach($messages as $msg)
        <div class="message-card">
            <p><b>Người gửi:</b> {{ $msg->sender->name }}</p>
            <p><b>Nội dung:</b> {{ $msg->content }}</p>
            <p><b>Thời gian:</b> {{ $msg->created_at }}</p>

            <form action="{{ route('message.destroy', $msg->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa tin nhắn này?')">Xóa</button>
            </form>
        </div>
    @endforeach
</div>
</body>
</html>
