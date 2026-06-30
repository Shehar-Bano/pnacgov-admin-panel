@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Type')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create standard clauses')
            <div class="">
                <a href="{{ route('standard-clauses.create') }}" class="btn btn-success float-right">New Assessment Type</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">View Standard Clauses</h4>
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
                    <button class="btn btn-success mt-1">Add Standard Clauses</button>
                    <button class="btn btn-success mt-1">TCL Standard Clauses</button>
                    <button class="btn btn-success mt-1">IB Standard Clauses</button>
                    <button class="btn btn-success mt-1">CB Standard Clauses</button>
                    <button class="btn btn-success mt-1">ML Standard Clauses</button>
                    <button class="btn btn-success mt-1">HCB Standard Clauses</button>
                    <button class="btn btn-success mt-1">PCB Standard Clauses</button>
                    <button class="btn btn-success mt-1">PTP Standard Clauses</button>
                    <button class="btn btn-success mt-1">PCB Standard Clauses</button>
                </div>
                
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Standard Clauses List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">S#.</th>
                                        <th class="text-center">Clause Ref.</th>
                                        <th>Scheme</th>
                                        <th>Assessor Level</th>
                                        <th>Caluses type</th>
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
