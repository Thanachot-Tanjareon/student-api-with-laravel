<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function getAll() {
        return response()->json([
            "message" => "Students retrieved successfully",
            "data" => Student::all()
        ], 200);
    }

    public function getOnce($id) {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                "message" => "Student not found"
            ], 404);
        }

        return response()->json([
            "message" => "Student retrieved successfully",
            "data" => $student
        ], 200);
    }

    public function register(Request $request) {
        $student = Student::create($request->only(["name", "email", "gender"]));
        return response()->json([
            "message" => "Student registered successfully",
            "data" => $student
        ], 201);
    }

    public function update(Request $request, $id) {
        $student = Student::find($id);
        $student->update($request->only(["name", "email", "gender"]));
        return response()->json([
            "message" => "Student updated successfully",
            "data" => $student
        ], 200);
    }

    public function delete($id) {
        $student = Student::find($id);
        $student->delete();
        return response()->json([
            "message" => "Student deleted successfully"
        ], 202);
    }
}
