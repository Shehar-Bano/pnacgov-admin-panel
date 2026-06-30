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
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>General information</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <x-text-input type="text" name="name" value="{{ $user->name}}" readonly class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <x-text-input type="text" name="dob" value="{{$user->userDetail->dob ?? ''}}" readonly class="form-control datepicker" />
                            </div>

                            <div class="form-group">
                                <label>Relationship</label>
                                <x-text-input type="text" name="relationship" value="{{ $user->userDetail->relationship ?? ''}}" readonly class="form-control" />
                            </div>

                            <div class="form-group">
                                <label>Fax No</label>
                                <x-text-input type="text" name="fax_no" value="{{ $user->userDetail->fax_no ?? ''}}" readonly class="form-control numericValue" />
                            </div>

                            <div class="form-group">
                                <label>Home Address</label>
                                <x-text-input type="text" name="home_address" value="{{ $user->userDetail->home_address ?? ''}}" readonly class="form-control" />
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    <div class="control-label">Gender</div>
                                    <div class="custom-switches-stacked mt-2">
                                        <label class="custom-switch">
                                            <input type="radio" name="gender" value="male" class="custom-switch-input" {{ $user->userDetail?->gender == 'male' ? 'checked' : '' }}>
                                            <span class="custom-switch-indicator"></span>
                                            <span class="custom-switch-description">Male</span>
                                        </label>
                                        <label class="custom-switch">
                                            <input type="radio" name="gender" value="female" class="custom-switch-input" {{ $user->userDetail?->gender == 'female' ? 'checked' : '' }}>
                                            <span class="custom-switch-indicator"></span>
                                            <span class="custom-switch-description">Female</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Emergency Contact</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Full name</label>
                                <x-text-input type="text" name="full_name" value="{{ $user->userDetail->full_name ?? ''}}" readonly class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Designation</label>
                                <x-text-input type="text" name="designation" value="{{ $user->userDetail->designation ?? ''}}" readonly class="form-control" />
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                    </div>
                                    <x-text-input type="text" name="phone_number" value="{{ $user->userDetail?->phone_number }}" readonly class="form-control numericValue" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Office No</label>
                                <x-text-input type="text" name="office_no" value="{{ $user->userDetail->office_no ?? ''}}" readonly class="form-control numericValue" />
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <a href="{{ route('user.index') }}" class="btn btn-danger mb-3">Back</a>
        </div>

        <!-- /.card-body -->

        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
