@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Testing Field')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Testing Field</h1>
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
                            <h3 class="card-title">Create Testing Field</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('testing-field.store') }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Scheme Name</label>
                                    <select name="scheme_id" id="scheme-select" class="form-control">
                                        <option selected disabled>Select Scheme</option>
                                        @foreach ($schemes as $scheme)
                                            <option value="{{ $scheme->id }}">{{ $scheme->scheme_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="sub-field-select" class="form-label fw-bold mb-2">Sub Field Name</label>
                                    <select name="sub_field_name" id="sub-testing-select" class="form-control">
                                        <option selected disabled>Select Sub Field</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label mb-2">Level Testing Field Name</label>
                                    <input type="text" name="testing_name"  class="form-control">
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#scheme-select').on('change', function () {
            const schemeId = $(this).val();

            if (schemeId) {
                $.ajax({
                    url: `/testing-field/get-subfields/${schemeId}`,
                    type: 'GET',
                    success: function (data) {
                        // alert(data)
                        $('#sub-testing-select').empty(); // clear existing
                        $('#sub-testing-select').append(`<option selected disabled>Select Sub Field</option>`);
                        data.forEach(function (subfield) {
                            $('#sub-testing-select').append(
                                `<option value="${subfield.sub_field_name}">${subfield.sub_field_name}</option>`
                            );
                        });
                    }
                });
            }
        });
    });
</script>
@endsection
