@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Type')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create fillform clauses')
            <div class="">
                <a href="{{ route('fillform-clauses.create') }}" class="btn btn-success float-right">New FillForm Clauses</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">View Pre-Assessment Standard Clauses</h4>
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

                <div class="mb-2">
                    <button class="btn btn-success mt-1">Add Fill Form</button>
                    <button class="btn btn-success mt-1">TCL Fill Form</button>
                    <button class="btn btn-success mt-1">IB Fill Form</button>
                    <button class="btn btn-success mt-1">CB Fill Form</button>
                    <button class="btn btn-success mt-1">ML Fill Form</button>
                    <button class="btn btn-success mt-1">HCB Fill Form</button>
                    <button class="btn btn-success mt-1">PCB Fill Form</button>
                    <button class="btn btn-success mt-1">PTP Fill Form</button>
                    <button class="btn btn-success mt-1">PCB Fill Form</button>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Pre-Assessment Standard Clauses List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">S#.</th>
                                        <th class="text-center">Clause Ref.</th>
                                        <th>Requirement</th>
                                        <th>Standard</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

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
