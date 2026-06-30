@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'All Assessor')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Field of Expertise</h4>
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
                            <h3 class="card-title">List of Expertise</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Field</th>
                                        <th>Sub Field</th>
                                        <th>Sub Level Field</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($accreditationData as $key => $expertise)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $expertise->scheme_name }}</td>
                                        <td>{{ $expertise->field_name }}</td>
                                        <td>{{ $expertise->subfield_name }}</td>
                                        <td>
                                            <form action="{{ route('all-assessor.change.status', $expertise->scheme_id) }}" method="POST">
                                                @csrf
                                                <input type="text" name="field_id" value="{{ $expertise->field_id }}" hidden>
                                                <input type="text" name="user_id" value="{{ $user_id }}" hidden>
                                                @php
                                                    $status = $approval_status[$expertise->field_id] ?? null;
                                                // dd($status); // Debugging line, remove in production
                                                @endphp
                                                <div class="form-check">
                                                    <input type="radio" name="status" class="form-check-input"
                                                        {{ $status === 'approved' ? 'checked' : '' }}
                                                        value="approved"> Approved
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" name="status" class="form-check-input"
                                                        {{ $status === 'not approved' ? 'checked' : '' }}
                                                        value="not approved"> Not Approved
                                                </div>
                                                {{-- <div class="form-check">
                                                    <input type="radio" name="status" value="approved" class="form-check-input"
                                                        {{ $status === 'approved' ? 'checked' : '' }}>
                                                    Approved &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <input type="radio" name="status" value="not approved" class="form-check-input"
                                                        {{ $status === 'not approved' ? 'checked' : '' }}>
                                                    Not Approved
                                                </div> --}}
                                                <div class="">
                                                    <button class="btn btn-success btn-sm">Submit</button>
                                                </div>
                                            </form>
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
