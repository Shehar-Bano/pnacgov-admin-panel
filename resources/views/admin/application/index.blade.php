@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Applications')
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

        table tr,
        td {
            font-size: 14px;
        }

        div.dataTables_wrapper div.dataTables_length select {
            padding: 0px 15px;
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
                    <h1 class="m-0">All Application</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
            <div class="row mt-3 text-sm">
                <div class="col-12">
                    <ul class="nav nav-tabs mb-3 p-3"
                        style="background-color: rgb(250, 250, 250); box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2);"
                        id="categoryTabs" role="tablist">
                        {{-- <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">All CABs</a></li> --}}
                        @can('all cab tab')
                            <li class="nav-item">
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}"
                                    href="{{ route('category.filter', ['category' => 'All Application']) }}" role="tab">
                                    All CABs
                                </a>
                            </li>
                        @endcan
                        @can('generate assessment tab')
                            <div class="dropdown">
                                <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button"
                                    id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    Account Section
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="{{ route('assessment.generate') }}">Generated Assessment
                                        Invoice</a>
                                </div>
                            </div>
                        @endcan

                        @can('cab track record tab')
                            <li class="nav-item"><a href="{{ route('application.track.record') }}"
                                    class="btn btn-outline-success nav-link mt-1 {{ Request::path() == 'application/cab-track-record' ? 'active' : '' }}">CAB
                                    Track Record</a></li>
                        @endcan
                        @can('new application tab')
                            <div class="dropdown">
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}"
                                    href="{{ route('category.filter', ['category' => 'application']) }}">
                                    New Application
                                </a>
                            </div>
                        @endcan
                        @can('renewal cab tab')
                            <li class="nav-item">
                                {{--  class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', [ 'application' => 'Renewal Application']) }}"   --}}
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}"
                                    href="{{ route('category.filter', ['category' => 'all', 'application' => 'Renewal Application']) }}">
                                    Renewal CABs
                                </a>
                            </li>
                        @endcan
                        @if ($user->role_id == 'DG')
                            <li class="nav-item">
                                <a href="{{ route('assessment.pending', ['type' => 'Pending']) }}"
                                    class="btn btn-outline-success nav-link mt-1">Assessment Approval
                                    @if ($user->role_id === 'DG' && $pendingCount > 0)
                                        <span class="badge bg-danger">{{ $approvalCount ?? '' }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item"><a href="#"
                                    class="btn btn-outline-success nav-link mt-1">Reviewer Assign</a></li>
                            <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Renewal
                                    Approval</a></li>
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

                {{-- @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
            @endif --}}

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">CAB List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>CAB Name</th>
                                        <th>Adddress</th>
                                        <th>Telephone</th>
                                        <th>Email</th>
                                        <th>City</th>
                                        <th>Date of Applied</th>
                                        <th>Accreditation Scheme</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($certifications as $key => $certification)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $certification->cab_name ?: 'N/A' }}</td>
                                            <td>{{ $certification->address ?: 'N/A' }}</td>
                                            <td>{{ $certification->telephone ?: 'N/A' }}</td>
                                            <td>{{ $certification->email ?: 'N/A' }}</td>
                                            <td>{{ $certification->city ?: 'N/A' }}</td>
                                            <td>{{ $certification->created_at }}</td>
                                            <td>{{ $certification->category }}</td>
                                            <td>
                                                @can('view application')
                                                    @if ($certification->source_type === 'hcb_applications')
                                                        <a href="{{ route('application.view.hcb', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            Detail
                                                        </a>
                                                    @elseif($certification->source_type === 'inspection_body_applications')
                                                        <a href="{{ route('application.view.ib', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            Detail
                                                        </a>
                                                    @elseif($certification->source_type === 'mlab_applications')
                                                        <a href="{{ route('application.view.mlab', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            Detail
                                                        </a>
                                                    @elseif($certification->source_type === 'cb_applications')
                                                        <a href="{{ route('application.view.cb-bodies', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            Detail
                                                        </a>
                                                    @else
                                                        {{-- @dd($certification->source_type) --}}
                                                        <a href="{{ route('application.show', [$certification->detail_id ?? $certification->id, $certification->category]) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            Detail
                                                        </a>
                                                    @endif
                                                @endcan

                                                {{-- @can('forward application')
                                            <a href="#" type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ForwardModal">
                                                Forward
                                            </a>
                                            @endcan --}}
                                                {{-- @can('delete application') --}}
                                                {{-- <button type="button" class="btn btn-danger btn-sm" data-id="{{ $application['id'] }}" data-category="{{ $application['category'] }}" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        Delete
                                        </button> --}}
                                                {{-- @endcan --}}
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

{{-- Forward --}}
<div class="modal fade" id="ForwardModal" tabindex="-1" aria-labelledby="ForwardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="GET">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Forward</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <select name="" class="form-control">
                        <option selected disabled>Select Role</option>
                        <option value="DQMR">DQMR</option>
                        <option value="DG">DG</option>
                        <option value="PM">PM</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>


<!-- Single Dynamic Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editForm" action="" method="GET">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">View Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to View this Application?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">View</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Single Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
@endsection
