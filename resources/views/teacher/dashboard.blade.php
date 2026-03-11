<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách sinh viên</title>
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

    .menu-bar a, .menu-bar form button {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
    }

    .menu-bar a:hover, .menu-bar form button:hover {
        opacity: 0.85;
        transform: translateY(-2px);
    }

    .btn-assignments { background-color: #ff9800; color: white; }
    .btn-messages { background-color: #38c172; color: white; }
    .btn-alluser { background-color: #3490dc; color: white; }
    .btn-challenges { background-color: #6f42c1; color: white; }
    .btn-create-challenge { background-color: #9561e2; color: white; }
    .btn-logout { background-color: #e3342f; color: white; }

    .container {
        max-width: 1000px;
        margin: 120px auto 50px;
        padding: 20px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #343a40;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #007bff;
        color: white;
        border-radius: 6px;
    }

    tr {
        background-color: #f8f9fa;
        transition: background 0.3s;
    }

    tr:hover {
        background-color: #e2e6ea;
    }

    .action-btn {
        padding: 6px 12px;
        background-color: #3490dc;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }
    .action-btn:hover {
        background-color: #2779bd;
    }

    @media (max-width: 900px) {
        .menu-bar {
            position: static;
            flex-direction: column;
            gap: 8px;
            margin: 15px;
        }
        .menu-bar a, .menu-bar form button {
            width: 100%;
            text-align: center;
        }
        table, th, td {
            display: block;
            width: 100%;
        }
        th {
            border-radius: 6px 6px 0 0;
        }
        td {
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
    }
</style>
</head>
<body>

<div class="menu-bar">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
    <a href="{{ route('assignments.index') }}" class="btn-assignments">Bài tập</a>
    <a href="{{ route('messages.index') }}" class="btn-messages">Tin nhắn</a>
    <a href="{{ route('alluser') }}" class="btn-alluser">Tất cả người dùng</a>
    <a href="{{ route('challenges.index') }}" class="btn-challenges">Challenge</a>
    <a href="{{ route('challenges.create') }}" class="btn-create-challenge">Tạo Challenge</a>
</div>

<div class="container">
    <h2>Danh sách sinh viên</h2>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Phone</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>********</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        <a href="{{ route('teacher.edit', $user->id) }}" class="action-btn">Sửa</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
