@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'IAF MD9')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create 13485')
            <div class="">
                <a href="{{ route('iaf-md9.create') }}" class="btn btn-success float-right">New IAF MD9</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">All IAF MD9</h1>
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
                            <h3 class="card-title">IAF MD9 List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Main Technical</th>
                                        <th>Technical Area</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($iaf_md9 as $key => $iaf)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $iaf->mainTechnical13485->technical_name }}</td>
                                        <td>{{ $iaf->technicalArea->technical_area }}</td>
                                        <td>{!! Str::limit($iaf->description, 30, '...') !!}</td>
                                        <td class="d-flex">
                                            @can('edit 13485')
                                            <a href="{{ route('iaf-md9.edit',$iaf->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete 13485')
                                            <form action="{{ route('iaf-md9.destroy', $iaf->id) }}" method="post">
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

