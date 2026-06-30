@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Sub-Field Edit')
@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Main select box */
    .select2-container--default .select2-selection--multiple {
        border: 2px solid #198754;
        border-radius: 8px;
        padding: 6px;
        min-height: 48px;
        background-color: #f9f9f9;
        transition: all 0.2s ease-in-out;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #198754;
        box-shadow: 0 0 5px rgba(25, 135, 84, 0.3);
    }

    /* Selected tag styling */
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #198754;
        border: none;
        border-radius: 20px;
        color: white;
        font-weight: 500;
        padding: 5px 12px;
        margin: 3px 5px 3px 0;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        margin-left: 8px;
        font-weight: bold;
    }

    /* Placeholder text */
    .select2-container--default .select2-search--inline .select2-search__field::placeholder {
        color: #6c757d;
        font-style: italic;
    }
</style>
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Sub Field</h1>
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
                            <h3 class="card-title">Edit Sub Field</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('sub-field.update', $subField->id) }}" method="post">
                                @csrf

                                <div class="form-group">
                                    <label>Scheme Name</label>
                                    <select name="scheme_id" class="form-control">
                                        @foreach ($schemes as $scheme)
                                            <option value="{{ $scheme->id }}" {{ $subField->scheme_id == $scheme->id ? 'selected' : '' }}>{{ $scheme->scheme_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="sub-field-select" class="form-label fw-bold mb-2">Sub Field Name</label>
                                    <select name="sub_field_name[]" id="sub-field-select" class="form-control" multiple>
                                        @foreach (explode(',', $subField->sub_field_name) as $name)
                                            <option value="{{ $name }}" selected>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('sub-field.index') }}" class="btn btn-danger">Cancel</a>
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
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    $('#sub-field-select').select2({
        tags: true,
        tokenSeparators: [' '], // auto select on space
        placeholder: 'Type and press space to add',
        width: '100%',
        createTag: function (params) {
            let term = $.trim(params.term);
            if (term === '') return null;
            return {
                id: term,
                text: term,
                newTag: true
            };
        }
    });
});
</script>

@endsection
