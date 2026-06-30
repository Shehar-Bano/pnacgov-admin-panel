@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Technical Area')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create technical area')
            <div class="">
                <a href="{{ route('technical-area.create') }}" class="btn btn-success float-right">New Technical Area</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All Technical Area</h4>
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
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Technical Area List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Main Technical</th>
                                        <th>Technical Area</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($technicalAreas as $key => $area)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $area->mainTechnical13485->technical_name }}</td>
                                        <td>{{ $area->technical_area }}</td>
                                        <td class="d-flex">
                                            @can('edit technical area')
                                            <a href="{{ route('technical-area.edit',$area->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete technical area')
                                            <form action="{{ route('technical-area.destroy', $area->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            @endcan
                                        </td>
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
