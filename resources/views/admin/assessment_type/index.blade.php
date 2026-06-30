@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Type')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create assessment type')
            <div class="">
                <a href="{{ route('assessment-type.create') }}" class="btn btn-success float-right">New Assessment Type</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All Assessment Type</h4>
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
                            <h3 class="card-title">Assessment Type List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Assessment Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($types as $key => $type)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $type->assessor_type }}</td>
                                        <td class="d-flex">
                                            @can('edit assessment type')
                                            <a href="{{ route('assessment-type.edit',$type->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete assessment type')
                                            <form action="{{ route('assessment-type.destroy', $type->id) }}" method="post">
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
