@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Testing Field')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create testing field')
            {{-- <div class="">
                <a href="{{ route('testing-field.create') }}" class="btn btn-success float-right">New Testing Field</a>
            </div> --}}
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">All Testing Fields</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->

            <div class="row">

                <div class="mb-1">
                    <a href="{{ route('testing-field.create') }}" class="btn btn-primary mt-1">Add Testing Field</a>
                    {{-- @foreach ($schemes as $scheme)
                    <a href="{{ route('testing-field.filter', ['scheme' => $scheme->scheme_name]) }}" class="btn btn-success mt-1">{{ $scheme->scheme_name }}</a>
                    @endforeach --}}
                    @foreach ($usedSchemes as $scheme)
                        <a href="{{ route('testing-field.filter', ['scheme' => $scheme->scheme_name]) }}"
                        class="btn btn-success mt-1">
                            {{ $scheme->scheme_name }}
                        </a>
                    @endforeach
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Testing Field List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Sub Field</th>
                                        <th>Level Testing Field</th>
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedFields as $subField => $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $subField }}</td>
                                        <td>
                                            <ul class="mb-0">
                                                @foreach($data['testing_names'] as $testingName)
                                                <li>{{ $testingName }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        {{-- <td class="d-flex">
                                            @can('edit sub field')
                                            <a href="{{ route('testing-field.edit', $data['id']) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete sub field')
                                            <form action="{{ route('testing-field.destroy', $data['id']) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            @endcan
                                        </td> --}}
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

                <!-- /.col -->
            </div>
            <!-- /.row -->
            <!-- /.row -->
        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
