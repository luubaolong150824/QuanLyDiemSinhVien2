<!DOCTYPE html>
<html>
<head>
    <title>Thêm sinh viên</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">
    <div class="card p-4 shadow">

        <h2 class="text-center text-success mb-4">➕ Thêm sinh viên</h2>

        <form method="POST" action="{{ route('students.store') }}">
            @csrf

            <div class="mb-3">
                <label>Mã SV</label>
                <input type="text" name="ma_sv" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tên SV</label>
                <input type="text" name="ten_sv" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Lớp</label>
                <input type="text" name="lop" class="form-control">
            </div>

            <div class="mb-3">
                <label>Ngày sinh</label>
                <input type="date" name="ngay_sinh" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Lưu</button>
        </form>

        <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3 w-100">
            ⬅ Quay lại
        </a>

    </div>
</div>

</body>
</html>