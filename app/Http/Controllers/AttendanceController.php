<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function show($matric_number)
    {
        $student = Student::where('matric_number', $matric_number)->first();

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $records = $student->attendances()->get(['date', 'check_in_time']);

        return response()->json([
            'student' => $student->name,
            'matric_number' => $student->matric_number,
            'attendance' => $records,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $studentId = $request->input('student_id');
        $today = Carbon::today()->toDateString();

        $alreadyMarked = Attendance::where('student_id', $studentId)
            ->where('date', $today)
            ->exists();

        if ($alreadyMarked) {
            return response()->json([
                'message' => 'Attendance already marked for today.'
            ], 409);
        }

        $attendance = Attendance::create([
            'student_id' => $studentId,
            'date' => $today,
            'check_in_time' => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json([
            'message' => 'Attendance marked successfully.',
            'data' => $attendance,
        ], 201);
    }

    // ✅ ADD THIS FUNCTION
    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fingerprint_data' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $fingerprint = $request->input('fingerprint_data');

        $student = Student::where('fingerprint_data', $fingerprint)->first();

        if (!$student) {
            return response()->json([
                'message' => 'No matching fingerprint found.'
            ], 404);
        }

        $today = Carbon::today()->toDateString();

        $alreadyMarked = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->exists();

        if ($alreadyMarked) {
            return response()->json([
                'message' => 'Attendance already marked for today.'
            ], 409);
        }

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'check_in_time' => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json([
            'message' => 'Check-in successful.',
            'student' => $student,
            'attendance' => $attendance,
        ], 201);
    }
}
