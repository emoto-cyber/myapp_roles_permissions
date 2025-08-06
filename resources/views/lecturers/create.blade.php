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
        <h2 class="card-header" style="background-color: #e3fdea;">Add New Course</h2>
        <div class="card-body" style="background-color: #e3f2fd;">

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a class="btn btn-primary btn-sm" href="{{ route('lecturers.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
            </div>


            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <form action="{{ route('lecturers.store') }}" method="POST">
            @csrf

            <div class="mb-3" >
                <label for="inputName" class="form-label"><strong>Lecture_name:</strong></label>
                <input
                    type="text"
                    name="lecturer_name"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="name">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>course:</strong></label>
                <input
                    type="text"
                    name="course"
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
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="Department">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>Duration:</strong></label>
                <input
                    type="text"
                    name="duration"
                    min="2000-01-01"
                    max="2030-12-31"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="Duration">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>





            <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
        </form>

    </div>
</div>
@endsection


</body>
</html>
