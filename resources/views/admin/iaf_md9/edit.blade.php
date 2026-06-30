@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'IAF MD9')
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
                    <h1 class="m-0">IAF MD9</h1>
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
                            <h3 class="card-title">Edit IAF MD9</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('iaf-md9.update', $iaf_md9->id) }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label for="main-technical" class="form-label fw-bold mb-2">Main Technical</label>
                                    <select name="main_technical13485s_id" id="main-technical" class="form-control" required>
                                        <option value="" disabled selected>Select Main Technical</option>
                                        @foreach ($mainTechnical13485s as $mainTechnical13485)
                                            <option value="{{ $mainTechnical13485->id }}" {{ $iaf_md9->main_technical13485s_id == $mainTechnical13485->id ? 'selected' : '' }}>{{ $mainTechnical13485->technical_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="technical-name" class="form-label fw-bold mb-2">Technical Area</label>
                                    <select name="technical_area_id" class="form-control">
                                        <option value="" disabled selected>Select Technical Area</option>
                                        @foreach ($technicalAreas as $technicalArea)
                                            <option value="{{ $technicalArea->id }}" {{ $iaf_md9->technical_area_id == $technicalArea->id ? 'selected' : '' }}>{{ $technicalArea->technical_area }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="description" class="form-label fw-bold mb-2">Description</label>
                                    <textarea name="description" id="summernote" class="form-control" required>{{ $iaf_md9->description }}</textarea>
                                </div>

                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('iaf-md9.index') }}" class="btn btn-danger">Cancel</a>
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
@section('script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 200,
        });
    });

</script>
@endsection
