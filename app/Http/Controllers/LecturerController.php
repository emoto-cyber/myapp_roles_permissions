<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class LecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       $lecturers = Lecturer ::latest()->paginate(5);

        //  return $_REQUEST;

        return view('lecturers.index', compact('lecturers'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view('lecturers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'lecturer_name'=> 'required|string|max:255',
            'course'=> 'required|string|max:255',
            'department'=> 'required|string|max:255',
            'duration'=> 'required|string|max:255',
               'created_at' => 'nullable|date|max:10',
            'updated_at' => 'nullable|date',
        ]);

        // ---saving ---
        $lecturer = new Lecturer();
        $lecturer->lecturer_name = $request->lecturer_name;
        $lecturer->course = $request->course;
        $lecturer->department = $request->department;
        $lecturer->duration= $request->duration;
        $lecturer->created_at = now();
        $lecturer->updated_at = now();
        $lecturer->save();

        return redirect()->route('lecturers.index')
                         ->with('success', 'lecturer added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $lecturer = Lecturer::find($id);
        return view('lecturers.show', compact('lecturer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $lecturer = Lecturer::where('id', $id)->first();
        return view('lecturers.index', compact('lecturer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
         $lecturer = Lecturer::findOrfail($id);
        $validatedData = $request->validate([
            'lecturer_name' => 'required|string|max:255',
            'course' => 'required|email|max:255|unique:lecturers,email,' . $id,
            'department' => 'required|string|max:255',
            'duration' => 'required|string|max:10',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
        ]);
        $lecturer->update($validatedData);

        return redirect()->route('lecturers.index')
                        ->with('success', 'lecturer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $lecturer = Lecturer::find($id);
        $lecturer->delete();

        return redirect()->route('lecturers.index')->with('success','lecturer deleted successfully');
    }
}
