











    {{-- @extends('students.layout')

    @section('content')

    <div class="card mt-5">
        <h2 class="card-header"style="background-color:  #e3fde8;">Students Registration</h2>

        <div class="card-body"style="background-color: #e3f2fd;">

            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="d-grid gap
-2 d-md-flex justify-content-md-end">
                <a class="btn btn-success btn-sm" href="{{ route('students.create') }}"><i class="fa fa-plus"></i> Add Student</a>
            </div>
            <table class="table table-bordered table-striped mt-4">
                <thead>
                    <tr>
                        <th width="80px">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>class</th>
                        <th>year</th>
                        <th>created_at</th>
                        <th>updated_at</th>

                        <th width="250px">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{$student->id}}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->year }}</td>
                            <td>{{ $student->created_at }}</td>
                            <td>{{ $student->updated_at }}</td>

                            <td>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST">
                                    <a class="btn btn-info btn-sm" href="{{ route('students.show', $student->id) }}"><i class="fa-solid fa-list"></i> Show</a>
                                    <a class="btn btn-primary btn-sm" href="{{ route('students.edit', $student->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

       <! --{!! $students->links() !!}-->

    </div>
</div> --}}




<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
             @extends('students.layout')

    @section('content')

    <div class="card mt-5">
        <h2 class="card-header"style="background-color:  #e3fde8;">Students Registration</h2>

        <div class="card-body"style="background-color: #e3f2fd;">

            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="d-grid gap
-2 d-md-flex justify-content-md-end">
@hasanyrole('admin|lecturer')
                <a class="btn btn-success btn-sm" href="{{ route('students.create') }}"><i class="fa fa-plus"></i> Add Student</a>
                @endhasanyrole
            </div>
            <table class="table table-bordered table-striped mt-4">
                <thead>
                    <tr>
                        <th width="80px">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>class</th>
                        <th>year</th>
                        <th>created_at</th>
                        <th>updated_at</th>

                        <th width="250px">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{$student->id}}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->year }}</td>
                            <td>{{ $student->created_at }}</td>
                            <td>{{ $student->updated_at }}</td>

                            <td>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST">
                                    @hasanyrole('student|lecturer')
                                    <a class="btn btn-info btn-sm" href="{{ route('students.show', $student->id) }}"><i class="fa-solid fa-list"></i> Show</a>
                                    @endhasanyrole
                                    @hasanyrole('admin|lecturer|student')
                                    <a class="btn btn-primary btn-sm" href="{{ route('students.edit', $student->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                     @endhasanyrole
                                    @csrf
                                    @method('DELETE')
                                    @hasallroles('admin')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                                    @endhasallroles
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

       <! --{!! $students->links() !!}-->

    </div>
</div>

















            <main>
                 {{-- {{ $slot }} --}}
            </main>
        </div>
    </body>
</html>






