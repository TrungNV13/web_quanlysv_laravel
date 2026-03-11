<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách Challenge</title>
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

    h2 {
        text-align: center;
        color: #343a40;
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

    .challenge-card {
        background-color: #fff;
        padding: 20px 25px;
        margin-bottom: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .challenge-info {
        flex: 1 1 60%;
        color: #495057;
        margin-bottom: 10px;
    }

    .challenge-actions {
        flex: 1 1 35%;
        text-align: right;
    }

    .challenge-actions a,
    .challenge-actions button {
        margin-left: 10px;
        padding: 8px 14px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .play-btn {
        background-color: #007bff;
        color: white;
        border: none;
    }
    .play-btn:hover {
        background-color: #0056b3;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
        border: none;
    }
    .delete-btn:hover {
        background-color: #c82333;
    }

    .create-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background-color: #28a745;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 16px;
        transition: background 0.3s;
    }
    .create-btn:hover {
        background-color: #218838;
    }

    @media (max-width: 600px) {
        .challenge-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .challenge-actions {
            text-align: left;
        }
    }
</style>
</head>
<body>
<div class="container">
    <a href="{{ route('dashboard') }}" class="back-link">⬅ Quay lại</a>
    <h2>Danh sách Challenge</h2>

    @foreach($challenges as $c)
        <div class="challenge-card">
            <div class="challenge-info">
                <strong>Gợi ý:</strong> {{ $c->hint }}<br>
                <strong>Tên file:</strong> {{ basename($c->file_path) }}
            </div>
            <div class="challenge-actions">
                <a href="{{ route('challenges.play', $c->id) }}" class="play-btn">Chơi</a>
                
                @if(substr(auth()->user()->id, 0, 2) === '00')
                    <form action="{{ route('challenges.destroy', $c->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa challenge này?')">Xóa</button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach

    @if(substr(auth()->user()->id, 0, 2) === '00')
        <a href="{{ route('challenges.create') }}" class="create-btn">Tạo challenge mới</a>
    @endif
</div>
</body>
</html>
