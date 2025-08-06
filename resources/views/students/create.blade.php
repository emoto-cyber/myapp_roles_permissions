<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
    @extends('students.layout')

    @section('content')

    <div class="card mt-5">
        <h2 class="card-header" style="background-color: #e3fdea;">Add New Student</h2>
        <div class="card-body" style="background-color: #e3f2fd;">

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a class="btn btn-primary btn-sm" href="{{ route('students.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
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

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3" >
                <label for="inputName" class="form-label"><strong>name:</strong></label>
                <input
                    type="text"
                    name="name"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="name">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>email:</strong></label>
                <input
                    type="email"
                    name="email"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="email">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>class:</strong></label>
                <input
                    type="text"
                    name="class"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="class">
                @error('name')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputName" class="form-label"><strong>year:</strong></label>
                <input
                    type="date"
                    name="year"
                    min="2000-01-01"
                    max="2030-12-31"
                    class="form-control @error('title') is-invalid @enderror"
                    id="inputName"
                    placeholder="year">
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
