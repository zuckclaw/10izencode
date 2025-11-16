<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();

        return response()->json(['status' => 'success', 'data' => $students], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis' => 'required|string|unique:students,nis|max:20',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'required|string',
            'date_of_birth' => 'required|date_format:Y-m-d',
            'image' => 'nullable|string|max:255', // Asumsi: hanya menyimpan path/URL
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $student = Student::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Student data created', 'data' => $student], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $nis)
    {
        $student = Student::find($nis);

        if (! $student) {
            return response()->json(['status' => 'error', 'message' => 'Student not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $student], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $nis)
    {
        $student = Student::find($nis);

        if (! $student) {
            return response()->json(['status' => 'error', 'message' => 'Student not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'gender' => 'sometimes|in:Laki-laki,Perempuan',
            'address' => 'sometimes|string',
            'date_of_birth' => 'sometimes|date_format:Y-m-d',
            'image' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $student->update($request->except('nis')); // NIS tidak boleh diubah

        return response()->json(['status' => 'success', 'message' => 'Student data updated', 'data' => $student], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student = Student::find($nis);

        if (! $student) {
            return response()->json(['status' => 'error', 'message' => 'Student not found'], 404);
        }

        $student->delete();

        return response()->json(['status' => 'success', 'message' => 'Student data deleted'], 200);
    }
}
