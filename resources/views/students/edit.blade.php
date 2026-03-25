<form method="POST" action="{{ route('students.update', $student->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="ma_sv" value="{{ $student->ma_sv }}">
    <input type="text" name="ten_sv" value="{{ $student->ten_sv }}">
    <input type="text" name="lop" value="{{ $student->lop }}">
    <input type="date" name="ngay_sinh" value="{{ $student->ngay_sinh }}">
    <input type="email" name="email" value="{{ $student->email }}">

    <button>Cập nhật</button>
</form>