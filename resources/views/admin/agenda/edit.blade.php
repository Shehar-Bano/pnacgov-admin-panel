@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Agenda Create')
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
                    <h1 class="m-0">Agenda</h1>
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
                            <h3 class="card-title">Create Agenda</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('agenda.update', $agenda->id) }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Assessment Type</label>
                                    <select name="assessment_type_id" id="assessment-type-select" class="form-control">
                                        <option selected disabled>Select Assessment Type</option>
                                        @foreach ($assessmentTypes as $assessmentType)
                                            <option value="{{ $assessmentType->id }}" {{ $assessmentType->id == $agenda->assessment_type_id ? 'selected' : '' }}>{{ $assessmentType->assessor_type }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="sub-field-select" class="form-label fw-bold mb-2">Assessment No. of Days</label>
                                    <select name="no_of_days" id="sub-testing-select" class="form-control">
                                        <option selected disabled>Select No. of Days</option>
                                        <option value="1" {{ $agenda->no_of_days == 1 ? 'selected' : '' }}> 1</option>
                                        <option value="2" {{ $agenda->no_of_days == 2 ? 'selected' : '' }}> 2</option>
                                        <option value="3" {{ $agenda->no_of_days == 3 ? 'selected' : '' }}> 3</option>
                                        <option value="4" {{ $agenda->no_of_days == 4 ? 'selected' : '' }}> 4</option>
                                        <option value="5" {{ $agenda->no_of_days == 5 ? 'selected' : '' }}> 5</option>
                                        <option value="6" {{ $agenda->no_of_days == 6 ? 'selected' : '' }}> 6</option>
                                        <option value="7" {{ $agenda->no_of_days == 7 ? 'selected' : '' }}> 7</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="sub-field-select" class="form-label fw-bold mb-2">Agenda for Standard</label>
                                    <select name="scheme_id" class="form-control">
                                        <option selected disabled>Select Scheme</option>
                                        @foreach ($schemes as $scheme)
                                            <option value="{{ $scheme->id }}" {{ $scheme->id == $agenda->scheme_id ? 'selected' : '' }}>{{ $scheme->scheme_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="agenda_text" class="form-label">Agenda Text</label>
                                    <textarea name="agenda_text" id="summernote">{!! $agenda->agenda_text !!}</textarea>
                                </div>

                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('testing-field.index') }}" class="btn btn-danger">Cancel</a>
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
