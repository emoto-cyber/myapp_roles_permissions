<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('lecturers.layout')

@section('content')

<div class="card mt-5">
    <h2 class="card-header">Edit Course</h2>
    <div class="card-body">

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a class="btn btn-primary btn-sm" href="{{ route('lecturers.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
        </div>

        <form action="{{ route('lecturers.update',$lecturer->id) }}" method="POST">
            @csrf
            @method('PUT')

                <div class="mb-3">
                <label for="inputTitle" class="form-label"><strong>Title:</strong></label>
                <input
                    type="text"
                    Title="Title"
                    value="{{$student->id}}"
                    class="form-control @error('Title') is-invalid @enderror"
                    id="inputTitle"
                    placeholder="Title">
                @error('Title')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
                </div>




            <div class="mb-3">
                <label for="inputName" class="form-label"><strong>lecturer_name:</strong></label>
                <input
                    type="text"
                    name="lecturer_name"
                    value="{{ $lecturer->lecturer_name }}"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="name">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>Course:</strong></label>
                <input
                    type="text"
                    name="course"
                    value="{{ $lecturer->course }}"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="course">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>Department:</strong></label>
                <input
                    type="text"
                    name="department"
                    value="{{ $lecturer->department }}"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="class">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>Duration:</strong></label>
                <input
                    type="text"
                    name="duration"
                    value="{{ $lecturer->duration }}"
                    min="2000-01-01"
                    max="2030-12-31"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="duration">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>




            <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Update</button>
        </form>

    </div>
</div>
@endsection

</body>
</html>
