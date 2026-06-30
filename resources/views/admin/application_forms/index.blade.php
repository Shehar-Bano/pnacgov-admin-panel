@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Forms')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create application forms')
            <div class="">
                <a href="{{ route('application-forms.create') }}" class="btn btn-success float-right">New Application Form</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All Application Forms</h4>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Application Forms List</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Application Name</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($applicationForms as $applicationForm)
                                    <tr>
                                        <td>{{ $applicationForm->id }}</td>
                                        <td>{{ $applicationForm->application_name }}</td>
                                        <td>{{ $applicationForm->slug }}</td>
                                        <td>
                                            @if($applicationForm->status)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $applicationForm->created_at ? $applicationForm->created_at->format('d M Y') : '' }}</td>
                                        <td class="d-flex">
                                            @can('edit application forms')
                                            <a href="{{ route('application-forms.edit', $applicationForm->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete application forms')
                                            <form action="{{ route('application-forms.destroy', $applicationForm->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
