@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Planning')
@section('style')
<style>
    label {
        font-size: 14px;
    }

</style>
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Assessment Planning</h4>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row just">

                <div class="mb-2">
                    {{-- <a href="{{ route('assessment.create', $general->id) }}" class="btn btn-success">Assessment Planning</a> --}}
                    {{-- <a href="{{ route('assessment.index') }}" class="btn btn-success">Assessment</a> --}}
                    <a href="#" class="btn btn-success">Verify Application Fee</a>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Create Assessment Plan</h3>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('assessment.store') }}" method="post">
                                @csrf

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label>CAB Name</label>
                                        <input type="text" value="{{ $general->category }}" readonly class="form-control">
                                        <input type="hidden" name="certification_general_id" value="{{ $general->id }}">
                                    </div>
                                    <div class="form-group col-6">
                                        <label>Assessment Type</label>
                                        <select name="assessment_type_id" class="form-control">
                                            <option selected disabled> Select Assessment Type</option>
                                            @foreach ($assessmentType as $type)
                                            <option value="{{ $type->id }}">{{ $type->assessor_type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- <div class="form-group col-6">
                                        <label>CAB Cycle</label>
                                        <input type="text" name="cab_cycle" class="form-control">
                                    </div> --}}
                                </div>
                                <div class="form-group col-6">
                                    <label>CAB Cycle</label>
                                    <select name="cab_cycle_id" class="form-control">
                                        <option selected disabled> Select Cycle Number</option>
                                        @foreach ($cabCycle as $cycle)
                                        <option value="{{ $cycle->id }}">{{ $cycle->cycle_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="form-group col-4">
                                        <label>Start Date</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control">
                                    </div>
                                    <div class="form-group col-4">
                                        <label>End Date</label>
                                        <input type="date" name="end_date" id="end_date" class="form-control">
                                    </div>
                                    <div class="form-group col-4">
                                        <label>No of Days</label>
                                        <input type="text" name="no_of_days" id="no_of_days" readonly class="form-control">
                                    </div>
                                </div>


                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                   
                                    <button type="submit" class="btn btn-success">Submit</button>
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
<script>
    $(document).ready(function () {
        function calculateDays() {
            const start = new Date($('#start_date').val());
            const end = new Date($('#end_date').val());

            if (!isNaN(start) && !isNaN(end) && end >= start) {
                const timeDiff = end.getTime() - start.getTime();
                const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // +1 to include both days
                $('#no_of_days').val(daysDiff);
            } else {
                $('#no_of_days').val('');
            }
        }

        $('#start_date, #end_date').on('change', calculateDays);
    });
</script>

@endsection
