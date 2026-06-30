@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Users</h1>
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
                <div class="col-6">

                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">User Detail</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>User Name</label>
                                        <input type="text" value="{{ $users->name }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                    <div class="form-group">
                                        <label>User Email</label>
                                        <input type="text" value="{{ $users->email }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date Of Birth</label>
                                        <input type="text" value="{{ $users->userDetail[0]->dob ?? '' }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                    <div class="form-group">
                                        <label>Gender</label>
                                        <input type="text" value="{{ $users->userDetail[0]->gender ?? '' }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->

                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Designation</label>
                                        <input type="text" value="{{ $users->userDetail[0]->designation ?? '' }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col -->
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Home Address</label>
                                        <input type="text" value="{{ $users->userDetail[0]->home_address ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <!-- /.form-group -->
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" value="{{ $users->userDetail[0]->phone_number ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <!-- /.form-group -->
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Office No</label>
                                        <input type="text" value="{{ $users->userDetail[0]->ofice_no ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Fax No</label>
                                    <input type="text" value="{{ $users->userDetail[0]->fax_no ?? '' }}" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <!-- /.form-group -->
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.card-body -->



                <div class="col-6">
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">User Emergency Contact</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" value="{{ $users->userDetail[0]->full_name ?? '' }}" class="form-control" readonly>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col -->
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Relationship</label>
                                        <input type="text" value="{{ $users->userDetail[0]->relationship ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <!-- /.form-group -->
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Employe Address</label>
                                        <input type="text" value="{{ $users->userDetail[0]->e_address ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <!-- /.form-group -->
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Employe Number</label>
                                        <input type="text" value="{{ $users->userDetail[0]->e_number ?? '' }}" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Employe Office No</label>
                                    <input type="text" value="{{ $users->userDetail[0]->e_office_no ?? '' }}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Employe Fax No</label>
                                    <input type="text" value="{{ $users->userDetail[0]->e_fax_no ?? '' }}" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <!-- /.form-group -->
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>

            </div>

            <a href="{{ route('admin.user.index') }}" class="btn btn-danger mb-3">Back</a>
        </div>

        <!-- /.card-body -->

        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
