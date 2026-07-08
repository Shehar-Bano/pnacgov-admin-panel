@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Submitted Applications')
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

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Submitted Applications</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Submitted Applications List</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>CAB Name</th>
                                        <th>Address</th>
                                        <th>Telephone</th>
                                        <th>Email</th>
                                        <th>City</th>
                                        <th>Date Applied</th>
                                        <th>Accreditation Scheme</th>
                                        <th>Status</th>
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
                                            <td>{{ $certification->created_at ? \Carbon\Carbon::parse($certification->created_at)->format('d M Y, h:i A') : 'N/A' }}
                                            </td>
                                            <td>{{ $certification->category }}</td>
                                            <td>
                                                <span class="badge badge-success">{{ $certification->status }}</span>
                                            </td>
                                            <td>
                                                @if ($certification->is_special)
                                                    @if ($certification->special_type == 'hcb')
                                                        <a href="{{ route('application.submited.view-hcb', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            View
                                                        </a>
                                                    @elseif($certification->special_type == 'ib')
                                                        <a href="{{ route('application.submited.view-ib', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            View
                                                        </a>
                                                    @elseif($certification->special_type == 'mlab')
                                                        <a href="{{ route('application.submited.view-mlab', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            View
                                                        </a>
                                                    @elseif($certification->special_type == 'cb_bodies')
                                                        <a href="{{ route('application.submited.view-cb-bodies', $certification->id) }}"
                                                            type="button" class="btn btn-success btn-sm">
                                                            View
                                                        </a>
                                                    @endif
                                                @else
                                                    <a href="{{ route('application.submited.view', [$certification->id, 'category' => $certification->category]) }}"
                                                        type="button" class="btn btn-success btn-sm">
                                                        View
                                                    </a>
                                                @endif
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

@section('script')
@endsection
