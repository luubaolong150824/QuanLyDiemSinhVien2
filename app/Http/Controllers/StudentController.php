<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // 📌 Danh sách sinh viên
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // 📌 Form thêm
    public function create()
    {
        return view('students.create');
    }

    // 📌 Lưu dữ liệu
    public function store(Request $request)
    {
        $request->validate([
            'ma_sv' => 'required',
            'ten_sv' => 'required',
            'email' => 'required|email|unique:students'
        ]);

        Student::create([
            'ma_sv' => $request->ma_sv,
            'ten_sv' => $request->ten_sv,
            'lop' => $request->lop,
            'ngay_sinh' => $request->ngay_sinh,
            'email' => $request->email
        ]);

        return redirect()->route('students.index');
    }

    // 📌 Form sửa
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // 📌 Update
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'ma_sv' => 'required',
            'ten_sv' => 'required',
            'email' => 'required|email|unique:students,email,' . $id
        ]);

        $student->update([
            'ma_sv' => $request->ma_sv,
            'ten_sv' => $request->ten_sv,
            'lop' => $request->lop,
            'ngay_sinh' => $request->ngay_sinh,
            'email' => $request->email
        ]);

        return redirect()->route('students.index');
    }

    // 📌 Xóa
    public function destroy($id)
    {
        Student::destroy($id);
        return redirect()->route('students.index');
    }
}