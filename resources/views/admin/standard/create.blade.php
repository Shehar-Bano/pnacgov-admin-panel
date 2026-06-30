@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Type')
@section('style')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Standard Clauses</h4>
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
                            <h3 class="card-title">Add Standard Clauses.</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('assessment-type.store') }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Clauses Text:</label>
                                    <textarea name="clauses_text" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Clauses Number:</label>
                                    <input type="text" name="clauses_number" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Scheme</label>
                                    <select name="" class="form-control">
                                        <option selected disabled>Select Scheme</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Assessor Level</label>
                                    <select name="" class="form-control">
                                        <option selected disabled>Select Assessor Level</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Caluses type</label>
                                    <select name="" class="form-control">
                                        <option selected disabled>Select Caluses type</option>
                                    </select>
                                </div>

                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('standard-clauses.index') }}" class="btn btn-danger">Cancel</a>
                                    <button type="button" class="btn btn-success">Submit</button>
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
@section('script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            tabsize: 2
            , height: 150
        });
    });
</script>
@endsection
