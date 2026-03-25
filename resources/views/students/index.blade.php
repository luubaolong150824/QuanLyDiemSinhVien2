<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sinh viên</title>
    <meta charset="UTF-8">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">
    <div class="card shadow-lg p-4">

        <h2 class="text-center text-primary mb-4">📚 Danh sách sinh viên</h2>

        <!-- Nút thêm -->
        <a href="{{ route('students.create') }}" class="btn btn-success mb-3">
            ➕ Thêm sinh viên
        </a>

        <!-- Bảng -->
        <table class="table table-bordered table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Mã SV</th>
                    <th>Tên SV</th>
                    <th>Lớp</th>
                    <th>Email</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
                @if(isset($students) && count($students) > 0)
                    @foreach($students as $sv)
                        <tr>
                            <td>{{ $sv->id }}</td>
                            <td>{{ $sv->ma_sv }}</td>
                            <td>{{ $sv->ten_sv }}</td>
                            <td>{{ $sv->lop }}</td>
                            <td>{{ $sv->email }}</td>
                            <td>
                                <!-- Sửa -->
                                <a href="{{ route('students.edit', $sv->id) }}" class="btn btn-warning btn-sm">
                                    Sửa
                                </a>

                                <!-- Xóa -->
                                <form action="{{ route('students.destroy', $sv->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa sinh viên này?')">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6">Chưa có sinh viên nào</td>
                    </tr>
                @endif
            </tbody>

        </table>

    </div>
</div>

</body>
</html>