@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')
@section('style')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<style>
    .nav-tabs .nav-link.active {
        background-color: #187a4c;
        ;
        color: white !important;
    }


     .nav-tabs .dropdown-item.active {
        background-color: #187a4c !important;
        color: white !important;
    }

    .nav-link {
        color: #187a4c;
    }

    .nav-link:hover {
        color: #105334;
    }

    .nav-tabs .nav-link.active {
        background-color: #187a4c !important;
        color: white !important;
    }
    .show>.btn-outline-success.dropdown-toggle {
        background-color: #187a4c !important;
    }
</style>
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="">
                {{-- <a href="{{ route('scheme.create') }}" class="btn btn-success float-right">New Scheme</a> --}}
            </div>
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Transfer File</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->

            {{-- <div class="row mt-3">
                <div class="col-12">
                    <ul class="nav nav-tabs mb-3 p-3" style="background-color: rgb(250, 250, 250); box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2);" id="categoryTabs" role="tablist">
                        <li class="nav-item">
                            @can('All Application')
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', ['category' => 'All Application']) }}" role="tab">
                                    All CABs
                                </a>
                            @endcan
                        </li>
                        <li class="nav-item"><a href="{{ route('application.track.record') }}" class="btn btn-outline-success nav-link mt-1 {{ Request::path() == 'application/cab-track-record' ? 'active' : '' }}">CAB Track Record</a></li>
                            <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                New Application
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                @can('All Application')
                                <a class="text-success dropdown-item {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', ['category' => 'All Application']) }}" role="tab">
                                    All CABs
                                </a>
                                @endcan

                                @foreach ($schemes as $scheme)
                                @can($scheme->scheme_name)
                                <a class="text-success dropdown-item {{ request()->category === $scheme->scheme_name ? 'active' : '' }}" href="{{ route('category.filter', ['category' => $scheme->scheme_name]) }}" role="tab">
                                    {{ $scheme->scheme_name }}
                                </a>
                                @endcan
                                @endforeach
                            </div>
                        </div>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">In Process CABs</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Renewal CABs</a></li>
                    </ul>
                </div>
            </div> --}}
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-success">
                            <h3 class="card-title">Transfer File form section to section</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('assessment.transfer.file.to', $general->id) }}" method="POST">
                            @csrf
                                <input type="hidden" name="assessment_plan_id" value="{{ $assessmentPlan->id }}">

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="">Role Assign</label>
                                            <select name="role" id="role_id" class="form-control">
                                                <option selected disabled>Select Role</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->role_id }}">{{ $user->role_id }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group" id="departmentDiv">
                                            <label for="">Department</label>
                                            <select name="department" id="department" class="form-control">
                                                <option selected disabled>Select Department</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="">Comment</label>
                                            <textarea name="comment" id="summernote" class="form-control"></textarea>
                                        </div>
                                    </div>



                                    <div class="col-6 mt-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">CAB Basic Information</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="group">
                                                    <label for="">CAB Name</label><br>
                                                    <span>{{ $general->cab_name }}</span><br><br>

                                                    <label for="">Address</label><br>
                                                    <span>{{ $general->address }}</span><br><br>

                                                    <label for="">Standard</label><br>
                                                    <span></span><br><br>

                                                    <label for="">Accredited Status</label><br>
                                                    <span></span><br><br>

                                                    <label for="">CAB Section</label><br>
                                                    <span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer">
                                    {{-- <button type="submit" class="btn btn-success">Transfer File To</button> --}}
                                    {{-- <button type="submit" name="action_type" value="transfer" class="btn btn-primary">Transfer File</button> --}}
                                    <button type="submit" name="action_type" value="mark" class="btn btn-warning">Mark File</button>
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
      $('#summernote').summernote({
        tabsize: 2,
        height: 150
      });
</script>
<script>
    document.getElementById('role_id').addEventListener('change', function () {
        const roleName = this.value;

        fetch(`/cabs/admin-panel/applications/get-departments-by-role/${roleName}`)
            .then(response => response.json())
            .then(data => {
                const departmentSelect = document.getElementById('department');
                departmentSelect.innerHTML = '<option selected disabled>Select Department</option>';

                if (data.success && data.departments.length > 0) {
                    console.log(data.departments);
                    data.departments.forEach(dept => {

                        departmentSelect.innerHTML += `<option value="${dept.id}">${dept.department}</option>`;
                    });

                    document.getElementById('departmentDiv').style.display = 'block';
                } else {
                    document.getElementById('departmentDiv').style.display = 'none';
                }
            });
    });
</script>
@endsection
