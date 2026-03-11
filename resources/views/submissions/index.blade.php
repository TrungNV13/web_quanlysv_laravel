<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách bài làm</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 50px auto;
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

    a.download-link {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    a.download-link:hover {
        color: #0056b3;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background-color: #6c757d;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 16px;
        transition: background 0.3s;
    }
    .back-btn:hover {
        background-color: #5a6268;
    }

    @media (max-width: 700px) {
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
<div class="container">
    <h2>Danh sách bài làm</h2>

    <table>
        <tr>
            <th>Sinh viên</th>
            <th>File bài làm</th>
            <th>Nộp lúc</th>
        </tr>
        @foreach($submissions as $s)
        <tr>
            <td>{{ $s->student->name ?? 'Không rõ' }}</td>
            <td>
                <a href="{{ route('submissions.download', $s->id) }}" class="download-link">
                    Tải bài làm
                </a>
            </td>
            <td>{{ $s->created_at }}</td>
        </tr>
        @endforeach
    </table>

    <a href="/assignments" class="back-btn">⬅ Quay lại danh sách bài tập</a>
</div>
</body>
</html>
