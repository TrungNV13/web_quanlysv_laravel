<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Dashboard Menu</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .menu-bar {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .menu-bar a, 
    .menu-bar button {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
    }

    .menu-bar a:hover,
    .menu-bar button:hover {
        opacity: 0.85;
        transform: translateY(-2px);
    }
    .dashboard-image {
        width: 250px;
        height: auto;
        display: block;
        margin: 40px auto;
    }

    .btn-edit { background-color: #3490dc; color: white; }
    .btn-assignments { background-color: #ff9800; color: white; }
    .btn-messages { background-color: #38c172; color: white; }
    .btn-alluser { background-color: #3490dc; color: white; }
    .btn-challenges { background-color: #6f42c1; color: white; }
    .btn-logout { background-color: #e3342f; color: white; }

    @media (max-width: 700px) {
        .menu-bar {
            position: static;
            flex-direction: column;
            gap: 8px;
            margin: 15px;
        }
        .menu-bar a, .menu-bar button {
            width: 100%;
            text-align: center;
        }
    }
</style>
</head>
<body>
<div class="menu-bar">
    <a href="{{ route('student.edit') }}" class="btn-edit">Chỉnh sửa thông tin</a>
    <a href="{{ route('assignments.index') }}" class="btn-assignments">Bài tập</a>
    <a href="{{ route('messages.index') }}" class="btn-messages">Tin nhắn</a>
    <a href="{{ route('alluser') }}" class="btn-alluser">Tất cả người dùng</a>
    <a href="{{ route('challenges.index') }}" class="btn-challenges">Challenge</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</div>
<img src="{{ asset('meme.jpg') }}" alt="Meme" class="dashboard-image">
</body>
</html>
