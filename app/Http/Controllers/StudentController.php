<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CheckIn;


class StudentController extends Controller
{
    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fingerprint_data' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }
    
        // Match fingerprint (simplified matching logic)
        $student = Student::where('fingerprint_data', 'LIKE', '%' . $request->fingerprint_data . '%')->first();
    
        if (!$student) {
            return response()->json(['message' => 'No matching fingerprint found'], 404);
        }
    
        // Record check-in
        $checkIn = new CheckIn();
        $checkIn->student_id = $student->id;
        $checkIn->check_in_time = now();
        $checkIn->save();
    
        return response()->json([
            'message' => 'Check-in successful',
            'student' => $student->name,
            'time' => $checkIn->check_in_time
        ], 200);
    }

    public function index()
    {
        return Student::all();
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'matric_number' => 'required|unique:students',
            'department' => 'required|string',
            'level' => 'required|string',
            'fingerprint_data' => 'required|string|unique:students',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }
    
        $student = Student::create($request->all());
    
        return response()->json([
            'message' => 'Student registered successfully',
            'data' => $student
        ], 201);
    }

    public function show($id)
    {
        return Student::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return response()->json($student, 200);
    }

    public function destroy($id)
    {
        Student::destroy($id);
        return response()->json(null, 204);
    }
}
