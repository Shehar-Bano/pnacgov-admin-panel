@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create scheme')

            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Client Satisfication</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Client Satisfication List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">S#</th>
                                        <th>Contact Person Name</th>
                                        <th>Designation</th>
                                        <th>CAB Name</th>
                                        <th>Accreditation Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($client as $key => $client) --}}

                                    @if($client)

                                    <tr>
                                        <td>{{ $client->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->userDetail->designation }}</td>
                                        <td>{{ $application->cab_name }}</td>
                                        <td>{{ $client->accredited }}</td>
                                        <td><a href="{{ route('client-satisfication.detail', $client->id) }}" class="btn btn-primary">Detail</a></td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="6" class="text-center">No Client Satisfication Data Found</td>
                                    </tr>
                                    @endif
                                    {{-- @endforeach --}}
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
