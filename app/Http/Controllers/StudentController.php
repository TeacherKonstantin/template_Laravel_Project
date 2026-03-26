<?php

namespace App\Http\Controllers;
use App\Exceptions\StudentGradeException;
use App\Models\Student;
use App\Http\Resources\StudentResource;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Validation\Validator;

class StudentController extends Controller
{
    public function index()
    {
//        return response()->json($this->students);
          return StudentResource::collection(Student::all());
    }

    public function show(int $id)
    {
//        if (isset($this->students[$id])) {
//            return response()->json([
//                'success' => true,
//                'message' => 'Студент найден',
//                'data' => $this->students[$id],
//                'timestamp' => now()->format('Y-m-d H:i:s')
//            ]);
//        }
        $student = Student::findOrFail($id);
        return new StudentResource($student);
//        return response()->json([
//            'success' => false,
//            'message' => 'Студент с ID->'.$id.'не найден',
//           'error' => 'NOT_FOUND',
//            'available_IDs' => array_keys($this->students),
//            'timestamp' => now()->format('Y-m-d H:i:s')
//        ], 404);

    }

    public function create(Request $request){
        return view('createStudent');
    }
    public function store(Request $request)
    {
        if($request->gpa < 2.0){
            throw new StudentGradeException();

        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $this->rules);
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'timestamp' => now()->format('Y-m-d H:i:s')
            ], 422);
        }

        $validated = $validator->validated();
        $newID = max(array_keys($this->students)) + 1;
        $newStudent = array_merge(['id' => $newID], $validated);

        return response()->json([
            'success' => true,
            'message' => 'Student Successfully created',
            'data' => $newStudent,
            'timestamp' => now()->format('Y-m-d H:i:s')
        ], 201);
    }

    public function update(Request $request, $id){
        $student = Student::findOrFail($id);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $this->rules);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'timestamp' => now()->format('Y-m-d H:i:s')
            ], 422);
        }
        $validated = $validator->validated();
        $student->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student Info Successfully updated',
            'data' => new StudentResource($student),
            'timestamp' => now()->format('Y-m-d H:i:s')
        ], 201);
    }
    public function destroy($id){
        $student = Student::find($id);

        if(!$student)
        {
            return response()->json([
                'success' => false,
                'message' => "Student not found by Id: " . $id
            ], 404);
        }
        $student->delete();
        return response()->json([
            'success' => true,
            'message' => "Student with Id (" . $id . ")successfully deleted"
        ], 200);
    }

}
