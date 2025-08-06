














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
             @extends('lecturers.layout')

    @section('content')

    <div class="card mt-5">
        <h2 class="card-header"style="background-color:  #e3fde8;">Courses</h2>

        <div class="card-body"style="background-color: #e3f2fd;">

            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="d-grid gap
-2 d-md-flex justify-content-md-end">
@hasanyrole('admin|lecturer')
                <a class="btn btn-success btn-sm" href="{{ route('lecturers.create') }}"><i class="fa fa-plus"></i> Add Courses</a>
                @endhasanyrole
            </div>
            <table class="table table-bordered table-striped mt-4">
                <thead>
                    <tr>
                        <th width="80px">No</th>
                        <th>Lecturer_Name</th>
                        <th>Course</th>
                        <th>Department</th>
                        <th>Duration</th>
                        <th>created_at</th>
                        <th>updated_at</th>

                        <th width="250px">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($lecturers as $lecturer)
                        <tr>
                            <td>{{$lecturer->id}}</td>
                            <td>{{ $lecturer->lecturer_name }}</td>
                            <td>{{ $lecturer->course }}</td>
                            <td>{{ $lecturer->department }}</td>
                            <td>{{ $lecturer->duration }}</td>
                            <td>{{ $lecturer->created_at }}</td>
                            <td>{{ $lecturer->updated_at }}</td>

                            <td>
                                <form action="{{ route('lecturers.destroy', $lecturer->id) }}" method="POST">
                                    @role('student')
                                    <a class="btn btn-info btn-sm" href="{{ route('lecturers.show', $lecturer->id) }}"><i class="fa-solid fa-list"></i> Show</a>
                                    @endrole
                                    @hasanyrole('admin|lecturer')
                                    <a class="btn btn-primary btn-sm" href="{{ route('lecturers.edit', $lecturer->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    @endhasanyrole

                                    @csrf
                                    @method('DELETE')
                                    @role('admin')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                                    @endrole
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

       <! --{!! $lecturers->links() !!}-->

    </div>
</div>







            <main>
                 {{-- {{ $slot }} --}}
            </main>
        </div>
    </body>
</html>

