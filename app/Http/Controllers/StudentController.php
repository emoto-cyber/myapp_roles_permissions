<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;




class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $students = Student ::latest()->paginate(5);

        //  return $_REQUEST;

        return view('students.index', compact('students'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){


        {
        //validate and create a new student
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'class' => 'required|string|max:255',
            'year' => 'required|string|max:10',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);



        // ---saving ---
        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->class = $request->class;
        $student->year = $request->year;
        $student->created_at = now();
        $student->updated_at = now();
        $student->save();

        return redirect()->route('students.index')
                         ->with('success', 'student added successfully.');
    }



    }

















    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //

        $student = Student::find($id);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        //defining students variable
        $student = Student::where('id', $id)->first();

          return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $student = Student::findOrfail($id);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $id,
            'class' => 'required|string|max:255',
            'year' => 'required|string|max:10',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
        $student->update($validatedData);

        return redirect()->route('students.index')
                        ->with('success', 'Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $Student = Student::findOrFail($id);
        $Student->delete();

        return redirect()->route('students.index')
                        ->with('success', 'student deleted successfully');
    }
}

