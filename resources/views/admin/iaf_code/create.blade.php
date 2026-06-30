@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Iaf Code Create')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Iaf Code</h4>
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
                            <h3 class="card-title">Create Iaf Code</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('iaf-code.store') }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Code</label>
                                    <select name="code" id="" class="form-control">
                                        <option selected disabled>Select Code</option>
                                        @foreach ($codes as $code)
                                            <option value="{{ $code->code_name }}">{{ $code->code_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Technical Cluster</label>
                                    {{-- <input type="text" name="technical_cluster" class="form-control"> --}}
                                    <select name="technical_cluster_id" id="" class="form-control">
                                        <option selected disabled>Select Technical Cluster</option>
                                        @foreach ($technicalClusters as $cluster)
                                            <option value="{{ $cluster->id }}">{{ $cluster->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>IAF Code</label>
                                    <input type="text" name="iaf_code" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <input type="text" name="description" class="form-control">
                                </div>
                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('iaf-code.index') }}" class="btn btn-danger">Cancel</a>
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
