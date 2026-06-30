@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')
@section('style')
<style>
    .badge-success{
        background-color: #187a4c;
    }
</style>
@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create scheme')

            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Client Satisfication</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Client Satisfaction Monitoring Questionnaire</strong>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4 form-group mt-1">
                                    <label>1) Name & Designation</label>
                                </div>
                                <div class="col-6 form-group">
                                    <input type="text" name="name" value="{{ $client->user->name }}" readonly class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4 form-group mt-1">
                                    <label>2) Organization</label>
                                </div>
                                <div class="col-6 form-group">
                                    <input type="text" name="organization" value="{{ $client->user->userDetail->designation }}" readonly class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <h6>3) Please try to answer the questions correctly in order to help us in planning our future activities related to accreditation and meet your expectations:</h6>
                                </div>
                                <div class="col-12">
                                    <p>You may tick more than one option (Where necessary).</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <h6>Are you Accredited?</h6>
                                </div>
                                <div class="col-12">
                                    <span class="text-success">{{ $client->accredited }}</span>
                                </div>
                            </div>


                            @if($client->accredited == 'Yes')

                            <div class="card border-success mt-3 rounded">
                                <div class="p-2 badge-success border rounded">
                                    <h6>For Accredited CABs</h6>
                                </div>
                                <div class="card-body">

                                    <div class="row">
                                        <label for="">a) When did you get Accreditation from PNAC?</label>
                                        <input type="date" name="date" value="{{ $client->date }}" readonly class="form-control">
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>b) Have you extended your scope of accreditation since then?</label>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->extended_scope }}</span>
                                            {{-- <input type="radio" name="extended_scope" value="Yes">
                                            <label for="">Yes</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="extended_scope" value="No">
                                            <label for="">No</label> --}}
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                c) Aproximately how to many time did you do your scope extention?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <input type="text" name="aproximately" value="{{ $client->aproximately }}" readonly class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                d) if you have not extended your scope what is the reason for it?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            @foreach ($client->scope_reason as $demand)
                                                <li>{{ ucwords(str_replace('_', ' ', $demand)) }}</li>
                                            @endforeach
                                            {{-- <input type="checkbox" name="scope_reason[]" value="financial_problems">
                                            <label for="">Financial Problems</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="checkbox" name="scope_reason[]" value="not_required">
                                            <label for="">Customer does not required</label>
                                            <input type="checkbox" name="scope_reason[]" value="technical_problems">
                                            <label for="">Technical Problems</label>
                                            <input type="checkbox" name="scope_reason[]" value="any other">
                                            <label for="">Any Other (Please Spacify)</label> --}}
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                e) Have you been suspended from accreditation?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->suspended }}</span>
                                            {{-- <input type="radio" name="suspended" value="Yes">
                                            <label for="">Yes</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="suspended" value="No">
                                            <label for="">No</label> --}}
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                f) Are you satisfied the performance of PNAC?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->performance }}</span>
                                            {{-- <input type="radio" name="performance" value="Yes">
                                            <label for="">Yes</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="performance" value="No">
                                            <label for="">No</label>
                                            <input type="radio" name="performance" value="Partially">
                                            <label for="">Partially</label> --}}
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                g) Is the MRA/MLA status of PNAC of nay help to your Business?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->status_pnac }}</span>
                                            {{-- <input type="radio" name="status_pnac" value="Yes">
                                            <label for="">Yes</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="status_pnac" value="No">
                                            <label for="">No</label>
                                            <input type="radio" name="status_pnac" value="Partially">
                                            <label for="">Partially</label> --}}
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <label>
                                                g) Do you want to PNAC to get MRA,MLA in other disciplines as well (such as product,certification,inspection,proficiency testing provider and medical laboratories etc)?
                                            </label>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->disciplines }}</span>
                                            {{-- <input type="radio" name="disciplines" value="Yes">
                                            <label for="">Yes</label>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="disciplines" value="No">
                                            <label for="">No</label> --}}
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="card border-success mt-3 rounded">
                                <div class="p-2 badge-success border rounded">
                                    <h6>For both accredited and non-Accredited CABs:</h6>
                                </div>
                                <div class="card-body">

                                    <div class="row">
                                        <p>You may tick more than one option.</p>
                                        <p>
                                            What is the reason for getting accreditation? Please tick all the relevant onces
                                        </p>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>I) Was it a government requirement? if it's government requirement is it</h6>
                                        </div>
                                        <div class="col-12">
                                            @foreach ($client->government_req as $demand)
                                                <li>{{ ucwords(str_replace('_', ' ', $demand)) }}</li>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                II) Was it a customer demand? if it is customer's requirement, is it
                                            </h6>
                                        </div>
                                        <div class="col-12">

                                            @foreach ($client->customer_demand as $demand)
                                                <li>{{ ucwords(str_replace('_', ' ', $demand)) }}</li>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                III) Was the purpose of getting accreditation fro improving quality of work?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->purpose }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                IV) If the purpose was to get more business, through accreditation, then have you increased your business?
                                            </h6>
                                            <p>
                                                To what Extent:
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->business_purpose }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                V) Did you get accredited as a general trend in the market?
                                            </h6>
                                            <p>
                                                if you followed the general trend in the market, was it of any use?
                                            </p>
                                            <p>
                                                To what Extent:
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->accredited_general }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                VI) Any other reason for getting accreditation?(Please Specify)?
                                            </h6>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="other_reason" class="form-control">{{ $client->other_reason }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="card border-success mt-3 rounded">
                                <div class="p-2 badge-success border rounded">
                                    <h6>We would want to know:</h6>
                                </div>
                                <div class="card-body">

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                I) Are you reports/Certificates accepted internationally?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->reports }}</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                II) If not excepted have you reported it to PNAC?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->excepted }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                III) Was there any outcome of the report?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->outcome }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                IV) Do you think your system has improved with accreditation?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success">{{ $client->system_improved }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                V) Do you think your clientage has increased with accreditation if so,to what extent?
                                            </h6>
                                            <p>
                                                if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                            </p>
                                        </div>
                                        <div class="col-12">
                                             <span class="text-success">{{ $client->clientage }}</span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                VI) What do you expect from government regarding accreditation?
                                            </h6>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="government_regarding" class="form-control">{{ $client->government_regarding }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <h6>
                                                VII) Do you have any suggestion to improve our services?
                                            </h6>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="suggestion" class="form-control">{{ $client->suggestion }}</textarea>
                                        </div>
                                    </div>



                                    {{-- <div class="row">
                                        <div class="col-2 form-group mt-1">
                                            <label>2) Organization</label>
                                        </div>
                                        <div class="col-6 form-group">
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div> --}}
                                </div>

                            </div>


                            @else

                                <div class="card border-success mt-3 rounded">
                                    <div class="p-2 badge-success border rounded">
                                        <h6>For both accredited and non-Accredited CABs:</h6>
                                    </div>
                                    <div class="card-body">

                                        <div class="row">
                                            <p>You may tick more than one option.</p>
                                            <p>
                                                What is the reason for getting accreditation? Please tick all the relevant onces
                                            </p>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>I) Was it a government requirement? if it's government requirement is it</h6>
                                            </div>
                                            <div class="col-12">
                                                @foreach ($client->government_req as $demand)
                                                    <li>{{ ucwords(str_replace('_', ' ', $demand)) }}</li>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    II) Was it a customer demand? if it is customer's requirement, is it
                                                </h6>
                                            </div>
                                            <div class="col-12">

                                                @foreach ($client->customer_demand as $demand)
                                                    <li>{{ ucwords(str_replace('_', ' ', $demand)) }}</li>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    III) Was the purpose of getting accreditation fro improving quality of work?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->purpose }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    IV) If the purpose was to get more business, through accreditation, then have you increased your business?
                                                </h6>
                                                <p>
                                                    To what Extent:
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->business_purpose }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    V) Did you get accredited as a general trend in the market?
                                                </h6>
                                                <p>
                                                    if you followed the general trend in the market, was it of any use?
                                                </p>
                                                <p>
                                                    To what Extent:
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->accredited_general }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    VI) Any other reason for getting accreditation?(Please Specify)?
                                                </h6>
                                            </div>
                                            <div class="col-12">
                                                <textarea name="other_reason" class="form-control">{{ $client->other_reason }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                                <div class="card border-success mt-3 rounded">
                                    <div class="p-2 badge-success border rounded">
                                        <h6>We would want to know:</h6>
                                    </div>
                                    <div class="card-body">

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    I) Are you reports/Certificates accepted internationally?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->reports }}</span>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    II) If not excepted have you reported it to PNAC?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->excepted }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    III) Was there any outcome of the report?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->outcome }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    IV) Do you think your system has improved with accreditation?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->system_improved }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    V) Do you think your clientage has increased with accreditation if so,to what extent?
                                                </h6>
                                                <p>
                                                    if the purpose was to improve quality of work, to what extent have you improved your quality of work?
                                                </p>
                                            </div>
                                            <div class="col-12">
                                                <span class="text-success">{{ $client->clientage }}</span>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    VI) What do you expect from government regarding accreditation?
                                                </h6>
                                            </div>
                                            <div class="col-12">
                                                <textarea name="government_regarding" class="form-control">{{ $client->government_regarding }}</textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <h6>
                                                    VII) Do you have any suggestion to improve our services?
                                                </h6>
                                            </div>
                                            <div class="col-12">
                                                <textarea name="suggestion" class="form-control">{{ $client->suggestion }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            @endif

                        </div>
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
