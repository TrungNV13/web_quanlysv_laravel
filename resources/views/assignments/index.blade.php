 <!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách bài tập</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f1f3f6;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 50px auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        position: relative;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #343a40;
    }

    .back-link {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 8px 14px;
        background-color: #6c757d;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }
    .back-link:hover {
        background-color: #5a6268;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    th {
        background-color: #007bff;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    tr:hover {
        background-color: #f8f9fa;
    }

    a {
        color: #007bff;
        text-decoration: none;
        transition: color 0.2s;
    }
    a:hover {
        color: #0056b3;
    }

    button {
        padding: 8px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button[type="submit"] {
        background-color: #28a745;
        color: white;
    }
    button[type="submit"]:hover {
        background-color: #218838;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
    }
    .delete-btn:hover {
        background-color: #c82333;
    }

    .create-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background-color: #3490dc;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        transition: background 0.3s;
    }
    .create-btn:hover {
        background-color: #2779bd;
    }

    input[type="file"] {
        margin-bottom: 8px;
    }

    form {
        display: inline-block;
    }
</style>
</head>
<body>
<div class="container">
    <a href="/dashboard" class="back-link">Quay lại</a>

    <h2>Danh sách bài tập</h2>

    <table>
        <tr>
            <th>Tiêu đề</th>
            <th>Tập tin</th>
            <th>Hành động</th>
        </tr>

        @foreach($assignments as $a)
            <tr>
                <td>{{ $a->title }}</td>
                <td>
                    <a href="{{ route('assignments.download', $a->id) }}">Tải về</a>
                </td>
                <td>
                    {{-- Sinh viên --}}
                    @if(substr(auth()->user()->id, 0, 2) !== '00')
                        <form action="/assignments/{{ $a->id }}/submit" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="file" required>
                            <button type="submit">Nộp bài</button>
                        </form>
                    @endif

                    {{-- Giáo viên --}}
                    @if(substr(auth()->user()->id, 0, 2) === '00')
                        <a href="/assignments/{{ $a->id }}/submissions">Xem bài làm</a>
                        <form action="/assignments/{{ $a->id }}" method="POST" style="margin-top:5px;">
                            @csrf
                            @method('DELETE')
                            <button class="delete-btn">Xóa</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>

    {{-- Nút tạo bài tập cho giáo viên --}}
    @if(substr(auth()->user()->id, 0, 2) === "00")
        <a href="/assignments/create" class="create-btn">Tạo bài tập mới</a>
    @endif
</div>
</body>
</html>
