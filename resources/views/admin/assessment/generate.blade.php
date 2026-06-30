@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Plan')
@section('style')
<style>
    table tr,
    th {
        font-size: 14px;
    }

    .addBtn {
        font-size: 10px;
        padding: 3px;

    }

    label {
        font-size: 14px;
    }


    /* From Uiverse.io by WhiteNervosa */
.slider {
  background-color: #ffffff2b;
  border-radius: 100px;
  padding: 1px;
  margin: 10px;
  cursor: pointer;
  transition: box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1) 0s;
  align-items: center;
  position: relative;
  display: block;
  width: 51px;
  height: 29px;
  box-shadow: rgba(0, 0, 0, 0.62) 0px 0px 5px inset, rgba(0, 0, 0, 0.21) 0px 0px 0px 24px inset,
        #22cc3f 0px 0px 0px 0px inset, rgba(224, 224, 224, 0.45) 0px 1px 0px 0px;
}

.slider::after {
  content: "";
  display: flex;
  top: 2.3px;
  left: 2px;
  width: 26px;
  height: 26px;
  background-color: #e3e3e3;
  border-radius: 200px;
  position: absolute;
  box-shadow: transparent 0px 0px 0px 2px, rgba(0, 0, 0, 0.3) 0px 6px 6px;
  transition: left 300ms cubic-bezier(0.4, 0, 0.2, 1) 0s, background-color 300ms cubic-bezier(0.4, 0, 0.2, 1) 0s;
  will-change: left, background-color;
}

.switch input[type="checkbox"]:checked + .slider {
  box-shadow: rgba(0, 0, 0, 0.62) 0px 0px 5px inset, #22cc3f 0px 0px 0px 2px inset, #22cc3f 0px 0px 0px 24px inset,
        rgba(224, 224, 224, 0.45) 0px 1px 0px 0px;
}

.switch input[type="checkbox"]:checked + .slider::after {
  left: 24px;
}

.switch input[type="checkbox"] {
  display: none;
}

</style>
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            {{-- @can('create cab cycle')
            <div class="">
                <a href="{{ route('cab-cycle.create') }}" class="btn btn-success float-right">New CAB Cycle</a>
        </div>
        @endcan --}}
        <div class="row mb-1">
            <div class="col-sm-6">
                <h4 class="m-0">Assessment Generate</h6>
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
                <div class="mb-1">
                    {{-- @if($assessmentPlans->isNotEmpty() && $assessmentPlans[0]->status == 0)
                        <button class="btn btn-success" data-toggle="modal" data-target="#ApprovedStatusModal">Approved Status</button>
                    @endif --}}
                    {{-- <a href="{{ route('assessment.pending', ['type' => 'Approval']) }}" class="btn btn-success">Assessment Approval</a>
                    <a href="" class="btn btn-success">New Application Approval</a>
                    <a href="" class="btn btn-success">Reviewer Assign</a>
                    <a href="" class="btn btn-success">Renewal Approval</a> --}}
                    {{-- <a href="{{ route('assessment.pending', ['type' => 'Pending']) }}" class="btn btn-success">Pending</a> --}}
                </div>


                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-6">
                                <label for="">CAB Name</label>
                            </div>
                            <div class="form-group col-6">
                                <span>{{ $assessmentPlans[0]->general->cab_name ?? '' }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-6">
                                <label for="">Accreditation Scheme</label>
                            </div>
                            <div class="form-group col-6">

                                <span>{{ $assessmentPlans[0]->general->category ?? '' }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-6">
                                <label for="">Accreditation Status</label>
                            </div>
                            <div class="form-group col-6">
                                <span>{{ $assessmentPlans[0]->general->accreditation_status ?? '' }}</span>
                            </div>
                        </div>
                        {{-- <div class="form-group">
                                <label for="">Current Section</label>
                                <span></span>
                            </div> --}}
                    </div>
                    <!-- /.card-body -->
                </div>




                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assessment Plan List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center">S#</th>
                                    <th>Cycle</th>
                                    <th>Assessment Type</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>No of Days</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assessmentPlans as $key => $plan)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $plan->cabCycle->cycle_name }}</td>
                                    <td>{{ $plan->assessmentType->assessor_type }}</td>
                                    <td>{{ $plan->start_date }}</td>
                                    <td>{{ $plan->end_date }}</td>
                                    <td>{{ $plan->no_of_days }}</td>
                                    <td class="align-middle">
                                        @if($plan->status == 0)
                                            <button class="bg-danger p-1 rounded small text-nowrap border-0">Not Approved</button>
                                        @else
                                            <span class="bg-success p-1 rounded small text-nowrap">Approved</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('assessment.generate.create', $plan->certification_general_id) }}" class="btn btn-success btn-sm">View Invoice</a>
                                        </div>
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
@section('script')

@endsection
