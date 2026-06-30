@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create document')
            <div class="">
                <a href="{{ route('document.create') }}" class="btn btn-success float-right">New Document</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">All Documents</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->
            {{-- @if(session('success'))
                <div class="alert alert-success w-100">
                    {{ session('success') }}
                </div>
            @endif --}}

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Documents List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Document</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($documents as $key => $document)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $document->document_name }}</td>
                                        <td class="d-flex">
                                            @can('edit document')
                                            <a href="{{ route('document.edit',$document->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete document')
                                            <form action="{{ route('document.destroy', $document->id) }}" method="post">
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
