@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'CAB Cycle')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">CAB Cycle</h4>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row just">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Create CAB Cycle</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('cab-cycle.store') }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>CAB Cycle Name</label>
                                    <input type="text" name="cycle_name" class="form-control">
                                </div>
                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('cab-cycle.index') }}" class="btn btn-danger">Cancel</a>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>

                            </form>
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
