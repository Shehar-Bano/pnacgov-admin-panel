@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Forms')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Application Forms</h4>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('application-forms.update', $applicationForm->id) }}" method="post" id="applicationFormBuilderForm">
                @csrf
                @method('PUT')
                @include('admin.application_forms.partials.form', [
                    'applicationForm' => $applicationForm,
                    'formSchema' => old('form_schema', json_encode($applicationForm->form_schema))
                ])
            </form>
        </div>
    </section>
</div>

@endsection
