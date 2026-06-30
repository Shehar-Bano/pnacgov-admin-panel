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
                    <h4 class="m-0">Fill Form Pre-Assessment Standard Clauses</h4>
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
            <div class="row just">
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
                    <button class="btn btn-success mt-1">SMIC Fill Form</button>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Add Document Review and Pre-Assessment Standard Clauses.</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('assessment-type.store') }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Standard Number:</label>
                                    <input type="text" name="assessor_type" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Select Standard</label>
                                    <select name="" class="form-control">
                                        <option selected disabled>Select Scheme</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Requirement</label>
                                    <textarea name="" id="summernote" class="form-control"></textarea>
                                </div>


                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('fillform-clauses.index') }}" class="btn btn-danger">Cancel</a>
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
