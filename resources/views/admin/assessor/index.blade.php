@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'All Assessor')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All Assessor</h4>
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
                            <h3 class="card-title">All Assessor List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Email</th>
                                        <th>Telephone</th>
                                        <th>City</th>
                                        <th>Field of Expertise</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assessor_users as $key => $user)
                                    @if($user->approval_status == 1)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->address }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->mobile }}</td>
                                        <td>{{ $user->city }}</td>
                                        <td>
                                            @foreach ($approval_status as $status)
                                                @if($status->user_id == $user->user_id)
                                                    <span>{{ $status->field_name }}</span>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($user->approval_status == 1)
                                                <code class="bg-success text-sm p-1 text-nowrap bg-opacity-50">Approved</code>
                                            @else
                                            continue;
                                                <code class="bg-danger text-sm p-1 text-nowrap bg-opacity-50">Not Approved</code>
                                            @endif
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('all-assessor.detail', $user->id) }}" class="btn btn-primary btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                    @endif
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
