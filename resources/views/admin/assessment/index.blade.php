@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Plan')
@section('style')
<style>
    /* table tr,
    th {
        font-size: 14px;
    } */

    .table .addBtn {
        font-size: 8px !important;
        padding: 3px;

    }

    label {
        font-size: 14px;
    }
    .table .statusBtn{
        font-size: 8px !important;
        /* padding: 3px; */
    }


    /* From Uiverse.io by WhiteNervosa */
/* .slider {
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
} */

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
                <h4 class="m-0">Assessment</h6>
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
                    <a href="{{ route('assessment.pending', ['type' => 'Pending']) }}" class="btn btn-success">Pending</a>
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
                                    <th>Team Leader</th>
                                    <th>Technical Assessor</th>
                                    <th>Technical Expert</th>
                                    <th>Other</th>
                                    {{-- @if(auth()->user()->role_id === 'DG' || auth()->user()->role_id === 'Admin') --}}
                                    <th>Status</th>
                                    {{-- @endif --}}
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
                                    <td>
                                        <div>
                                            @foreach ($plan->assesssorUser as $user)
                                            @if($user->status === 'TL')
                                            <span>{{ $user->assessor_name }} </span>
                                            @endif
                                            @endforeach
                                        </div>
                                        <a href="#" class="btn btn-success addBtn" data-bs-toggle="modal" data-bs-target="#modalTL" data-start="{{ $plan->start_date }}" data-end="{{ $plan->end_date }}" data-days="{{ $plan->no_of_days }}" data-id="{{ $plan->id }}">Add TL
                                        </a>
                                    </td>

                                    {{-- <td><a href="#" class="btn btn-success addBtn " data-bs-toggle="modal" data-bs-target="#modalTL">Add TL</a></td> --}}
                                    <td>
                                        <div>
                                            @foreach ($plan->assesssorUser as $user)
                                            @if($user->status === 'TA')
                                            <span>{{ $user->assessor_name }}, </span>
                                            @endif
                                            @endforeach
                                        </div>
                                        <a href="#" class="btn btn-success addBtn" data-bs-toggle="modal" data-bs-target="#modalTA" data-start="{{ $plan->start_date }}" data-end="{{ $plan->end_date }}" data-days="{{ $plan->no_of_days }}" data-id="{{ $plan->id }}">Add TA
                                        </a>
                                    </td>

                                    <td>
                                        <div>
                                            @foreach ($plan->assesssorUser as $user)
                                            @if($user->status === 'TE')
                                            <span>{{ $user->assessor_name }}, </span>
                                            @endif
                                            @endforeach
                                        </div>
                                        <a href="#" class="btn btn-success addBtn" data-bs-toggle="modal" data-bs-target="#modalTE" data-start="{{ $plan->start_date }}" data-end="{{ $plan->end_date }}" data-days="{{ $plan->no_of_days }}" data-id="{{ $plan->id }}">Add TE
                                        </a>
                                    </td>
                                    <td>
                                        <div>
                                            
                                            @foreach ($plan->assesssorUser ?? [] as $user)
                                                @if($user->status === 'Other')
                                                    <span>{{ $user->assessor_name }}, </span>
                                                @endif
                                            @endforeach

                                        </div>
                                        <a href="#" class="btn btn-success addBtn text-nowrap" data-bs-toggle="modal" data-bs-target="#modalOther" data-start="{{ $plan->start_date }}" data-end="{{ $plan->end_date }}" data-days="{{ $plan->no_of_days }}" data-id="{{ $plan->id }}">Add Other
                                        </a>
                                    </td>

                                    <td class="align-middle">
                                            @if($plan->status == 0)
                                                <button class="bg-danger p-1 rounded small text-nowrap border-0 statusBtn">Not Approved</button>
                                            @else
                                                <span class="bg-success p-1 rounded small text-nowrap statusBtn">Approved</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex gap-1">
                                                @if(auth()->user()->role_id === 'DG' || auth()->user()->role_id === 'Admin')
                                                    <button class="btn btn-warning btn-sm text-nowrap openStatusModal" data-toggle="modal" data-target="#ApprovedStatusModal" data-id="{{ $plan->id }}">Status</button>
                                                @endif
                                            @if($plan->status == 1 || auth()->user()->role_id === 'Program Manager')
                                                <a href="{{ route('assessment.show.mark', $plan->certification_general_id) }}" class="btn btn-warning btn-sm text-nowrap">Mark To</a>
                                            @endif
                                            {{-- @if(auth()->user()->role_id == 'Program Manager')
                                                <a href="{{ route('assessment.show.mark', $plan->certification_general_id) }}" class="btn btn-warning btn-sm text-nowrap">Mark To</a>
                                            @endif --}}
                                            <a href="{{ route('assessment.edit', $plan->certification_general_id) }}" class="btn btn-success btn-sm">Edit</a>
                                            <form action="{{ route('assessment.destroy', $plan->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Modal For Approved Status to cab -->
                                <div class="modal fade" id="ApprovedStatusModal" tabindex="-1" aria-labelledby="ApprovedStatusModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">

                                            <div class="modal-body p-4">
                                               <form id="statusForm" method="POST">
                                                    @csrf
                                                    <input type="text" name="assessment_plan_id" id="assessmentPlanId">

                                                    <div class="form-group">
                                                        <label for="">Change Assessment Status</label>
                                                        <select name="status" class="form-control">
                                                            <option selected disabled>Select Assessment Status</option>
                                                            <option value="1">Approved</option>
                                                            <option value="0">Not Approved</option>
                                                        </select>
                                                    </div>

                                                    <div class="footer">
                                                        <button class="btn btn-success" type="submit">Submit</button>
                                                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>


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
@include('admin.assessment.modal');

@endsection
@section('script')
<script>
    const modalTL = document.getElementById('modalTL');
    const modalTA = document.getElementById('modalTA');
    const modalTE = document.getElementById('modalTE');
    const modalOther = document.getElementById('modalOther');

    modalTL.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // Extract data attributes
        const startDate = button.getAttribute('data-start');
        const endDate = button.getAttribute('data-end');
        const noOfDays = button.getAttribute('data-days');
        const assessorId = button.getAttribute('data-id');

        // Fill modal input fields
        document.getElementById('TL_date_from').value = startDate;
        document.getElementById('TL_date_to').value = endDate;
        document.getElementById('TL_days').value = noOfDays;
        document.getElementById('TL_assessorId').value = assessorId;
    });

    // Technical Assessor
    modalTA.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // Extract data attributes
        const startDate = button.getAttribute('data-start');
        const endDate = button.getAttribute('data-end');
        const noOfDays = button.getAttribute('data-days');
        const assessorId = button.getAttribute('data-id');

        // Fill modal input fields
        document.getElementById('TA_date_from').value = startDate;
        document.getElementById('TA_date_to').value = endDate;
        document.getElementById('TA_days').value = noOfDays;
        document.getElementById('TA_assessorId').value = assessorId;
    });


    // Technical Expert
    modalTE.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // Extract data attributes
        const startDate = button.getAttribute('data-start');
        const endDate = button.getAttribute('data-end');
        const noOfDays = button.getAttribute('data-days');
        const assessorId = button.getAttribute('data-id');

        // Fill modal input fields
        document.getElementById('TE_date_from').value = startDate;
        document.getElementById('TE_date_to').value = endDate;
        document.getElementById('TE_days').value = noOfDays;
        document.getElementById('TE_assessorId').value = assessorId;
    });

    // Other Assessor
    modalOther.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // Extract data attributes
        const startDate = button.getAttribute('data-start');
        const endDate = button.getAttribute('data-end');
        const noOfDays = button.getAttribute('data-days');
        const assessorId = button.getAttribute('data-id');

        // Fill modal input fields
        document.getElementById('Other_date_from').value = startDate;
        document.getElementById('Other_date_to').value = endDate;
        document.getElementById('Other_days').value = noOfDays;
        document.getElementById('Other_assessorId').value = assessorId;
    });

</script>
<script>
    $(document).ready(function () {
        $('.openStatusModal').click(function () {
            var id = $(this).data('id');
            $('#assessmentPlanId').val(id);

            var actionUrl = "{{ route('assessment.status', ':id') }}";
            actionUrl = actionUrl.replace(':id', id);
            $('#statusForm').attr('action', actionUrl);
        });
    });
</script>

@endsection
