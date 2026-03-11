<!-- <h2>Tạo bài tập mới</h2>

<form action="{{ route('assignments.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Tiêu đề:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Chọn file bài tập:</label><br>
    <input type="file" name="file" required><br><br>

    <button>Tạo bài tập</button>
</form>

<br><br>

<a href="/assignments" 
   style="padding: 8px 16px; background:#6c757d; color:white; border-radius:4px; text-decoration:none;">
    ⬅ Quay lại danh sách bài tập
</a> -->

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tạo bài tập mới</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 500px;
        margin: 50px auto;
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        position: relative;
    }
    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #343a40;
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
        border-radius: 4px;
        box-sizing: border-box;
    }
    button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        border: none;
        border-radius: 4px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background-color: #0056b3;
    }
    .back-link {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 12px;
        background-color: #6c757d;
        color: white;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
    }
    .back-link:hover {
        background-color: #5a6268;
    }
</style>
</head>
<body>
<div class="container">
    <a href="/assignments" class="back-link">Quay lại</a>

    <h2>Tạo bài tập mới</h2>

    <form action="{{ route('assignments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Tiêu đề:</label>
        <input type="text" name="title" required>

        <label>Chọn file bài tập:</label>
        <input type="file" name="file" required>

        <button type="submit">Tạo bài tập</button>
    </form>
</div>
</body>
</html>
