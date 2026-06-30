@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Technical Area')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Technical Area</h4>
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
                            <h3 class="card-title">Edit Technical Area</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('technical-area.update', $technicalArea->id) }}" method="post">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Main Technical</label>
                                    <select name="main_technical13485_id" class="form-control">
                                        <option value="">Select Main Technical</option>
                                        @foreach($mainTechnical13485s as $mainTechnical)
                                            <option value="{{ $mainTechnical->id }}" {{ $mainTechnical->id == $technicalArea->main_technical13485_id ? 'selected' : '' }}>{{ $mainTechnical->technical_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Technical Area</label>
                                    <input type="text" name="technical_area" value="{{ $technicalArea->technical_area }}" class="form-control">
                                </div>
                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('technical-area.index') }}" class="btn btn-danger">Cancel</a>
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
