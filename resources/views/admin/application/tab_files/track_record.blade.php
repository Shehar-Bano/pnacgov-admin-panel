@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Track Record')
@section('style')
<style>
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
            </div>
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Track Record</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
            <div class="row mt-3 text-sm">
                <div class="col-12">
                    <ul class="nav nav-tabs mb-3 p-3" style="background-color: rgb(250, 250, 250); box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2);" id="categoryTabs" role="tablist">
                        {{-- <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">All CABs</a></li> --}}
                        @can('all cab tab')
                        <li class="nav-item">
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', ['category' => 'All Application']) }}" role="tab">
                                    All CABs
                                </a>
                            </li>
                        @endcan
                        @can('generate assessment tab')
                        <div class="dropdown">
                            <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Account Section
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                {{-- <a class="dropdown-item" href="#">$CABs Payments</a>
                                <a class="dropdown-item" href="#">$Pending Assessment Invoice</a> --}}
                                <a class="dropdown-item" href="{{ route('assessment.generate') }}">Generated Assessment Invoice</a>

                                {{-- <a class="dropdown-item" href="{{ route('assessment.generate') }}">$Generated Assessment Invoice</a> --}}
                            </div>
                        </div>
                        @endcan

                        @can('cab track record tab')
                            <li class="nav-item"><a href="{{ route('application.track.record') }}" class="btn btn-outline-success nav-link mt-1 {{ Request::path() == 'application/cab-track-record' ? 'active' : '' }}">CAB Track Record</a></li>
                        @endcan
                        {{-- <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Program Officer Work Load</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Acredited CABs</a></li> --}}
                        <!--@can('new application tab')-->
                        <!--    <div class="dropdown">-->
                        <!--        <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                        <!--            New Application-->
                        <!--        </a>-->
                        <!--        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">-->
                        <!--            @foreach ($schemes as $scheme)-->
                        <!--            @can($scheme->scheme_name)-->
                        <!--            <a class="dropdown-item {{ request()->category === $scheme->scheme_name ? 'active' : '' }}" href="{{ route('category.filter', ['category' => $scheme->scheme_name]) }}" role="tab">-->
                        <!--                {{ $scheme->scheme_name }}-->
                        <!--            </a>-->
                        <!--            @endcan-->
                        <!--            @endforeach-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--@endcan-->
                        @can('new application tab')
                            <div class="dropdown">
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', ['category' => 'application'] ) }}" >
                                    New Application
                                </a>
                                {{--  <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    New Application
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    @foreach ($schemes as $scheme)
                                    @can($scheme->scheme_name)
                                    <a class="dropdown-item {{ request()->category === $scheme->scheme_name ? 'active' : '' }}" href="{{ route('category.filter', ['category' => $scheme->scheme_name]) }}" role="tab">
                                        {{ $scheme->scheme_name }}
                                    </a>
                                    @endcan
                                    @endforeach
                                </div>  --}}
                            </div>
                        @endcan

                       
                        @can('renewal cab tab')
                            <li class="nav-item">
                                {{--  class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', [ 'application' => 'Renewal Application']) }}"   --}}
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', [ 'category' => 'all', 'application' => 'Renewal Application']) }}" >
                                    Renewal CABs
                                </a>
                                {{--  <div class="dropdown">
                                <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Renewal CABs
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    @foreach ($schemes as $scheme)
                                    @can($scheme->scheme_name)
                                    <a class="text-success dropdown-item {{ request()->category === $scheme->scheme_name ? 'active' : '' }}" href="{{ route('category.filter', ['category' => $scheme->scheme_name, 'application' => 'Renewal Application']) }}" role="tab">
                                        {{ $scheme->scheme_name }}
                                    </a>
                                    @endcan
                                    @endforeach
                                </div>  --}}

                            </li>
                            @endcan
                            @if($user->role_id == 'DG')
                                <li class="nav-item">
                                    <a href="{{ route('assessment.pending', ['type' => 'Pending']) }}" class="btn btn-outline-success nav-link mt-1">Assessment Approval
                                        @if ($user->role_id === 'DG' && $pendingCount > 0)
                                            <span class="badge bg-danger">{{ $approvalCount ?? '' }}</span>
                                        @endif
                                    </a>
                                </li>
                                {{-- <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">New Application Approval</a></li> --}}
                                <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Reviewer Assign</a></li>
                                <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Renewal Approval</a></li>
                            @endif
                    </ul>
                </div>
            </div>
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
                            <h3 class="card-title">Scheme List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">S#</th>
                                        <th>CAB Name</th>
                                        <th>City</th>
                                        <th>Date of Applied</th>
                                        <th>Accreditation Scheme</th>
                                        <th>CAB Section</th>
                                        <th>Current Section</th>
                                        {{-- <th>Department</th> --}}
                                        {{-- <th>Application Status</th>
                                        <th>Accreditation Status</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                     @foreach ($mergedApplications as $key => $application)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $application['cab_name'] }}</td>
                                        <td>{{ $application['city'] }}</td>
                                        <td>{{ $application['created_at'] }}</td>
                                        <td>{{ $application['category'] }}</td>
                                        {{-- <td>{{ $application['from_role'] }}</td>
                                        <td>{{ $application['to_role'] }}</td> --}}
                                        <td>{{ $application['from_department'] }}</td>
                                        <td>{{ $application['department'] }}</td>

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
