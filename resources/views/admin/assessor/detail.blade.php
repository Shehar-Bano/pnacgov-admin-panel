@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'All Assessor')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Assessor Detail</h4>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        {{-- @dd($userDetail) --}}
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Basic Profile</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            {{-- <div class="container-fluid bg-light p-2"> --}}
                                <div class="container ">
                                    <div class="row d-flex align-items-center mb-3  ">
                                        <div class="col-6  ">
                                            {{-- <img src="{{ asset('images/pnac.png') }}" width="100px" class="img-fluid logo " alt="..."> --}}
                                        </div>

                                    </div>
                                    <div class="row border border-1 rounded-3">

                                        <div class="col-12 col-md-2 d-flex justify-content-center d-md-block" data-aos="fade-left">
                                            <div class="col-12 col-md-2 logo-box">
                                                {{-- @if(!empty($userDetail->image))
                                                <img src="{{ asset('public/images/' . $userDetail->image) }}" alt="Logo" class="img-fluid">
                                                @else --}}

                                                <img src="{{ asset('images/avatar.png') }}" width="150px" class="">
                                                {{-- @endif --}}
                                                {{-- <img src="{{ asset('public/images/' . $userDetail->image) }}" alt="Logo" class="img-fluid"> --}}
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-5" data-aos="fade-right">
                                            <div class="row">
                                                <div class="col-12 ">
                                                    <div class="row">
                                                        <div class="col-4 mt-3">
                                                            <p class="namesize"><b>Name</b></p>
                                                        </div>
                                                        <div class="col-7 ">
                                                            <p class="namesize mt-3">{{ $userDetail->first_name ?? '' }} {{ $userDetail->last_name ?? '' }}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <p class="namesize"><b>Date of Birth</b></p>
                                                        </div>
                                                        <div class="col-7">
                                                            <p class="namesize">{{ \Carbon\Carbon::parse($userDetail->dob ?? '')->format('d M Y') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-4 ">
                                                            <p class="namesize"><b>Nationality</b></p>
                                                        </div>
                                                        <div class="col-7 ">
                                                            <p class="namesize">{{ $userDetail->nationality ?? '' }}
                                                            </p>
                                                        </div>
                                                        <div class="col-4">
                                                            <p class="namesize"><b>Country</b></p>
                                                        </div>
                                                        <div class="col-7">
                                                            @if (!empty($userDetail->country))
                                                            <p class="namesize">{{ $userDetail->country_name ?? '' }}</p>
                                                            @else
                                                            <p class="namesize">Country not assigned</p>
                                                            @endif
                                                        </div>

                                                        <div class="col-4 ">
                                                            <p class="namesize"><b>City</b></p>
                                                        </div>
                                                        <div class="col-7">
                                                            <p class="namesize ">{{ $userDetail->city ?? '' }}

                                                            </p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-12 col-md-5" data-aos="fade-left">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="col-4 mt-3">
                                                            <p class="namesize"><b>Mobile</b></p>
                                                        </div>
                                                        <div class="col-7 mt-3">
                                                            <p class="namesize">{{ $userDetail->mobile ?? '' }}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <p class="namesize"><b>Phone</b></p>
                                                        </div>
                                                        <div class="col-7">
                                                            <p class="namesize">{{ $userDetail->phone ?? '' }}
                                                            </p>
                                                        </div>
                                                        <div class="col-4 ">
                                                            <p class="namesize"><b>WhatsApp</b></p>
                                                        </div>
                                                        <div class="col-7 ">
                                                            <p class="namesize">{{ $userDetail->fax ?? '' }}
                                                            </p>
                                                        </div>
                                                        <div class="col-4 ">
                                                            <p class="namesize"><b>Email</b></p>
                                                        </div>
                                                        <div class="col-7 ">
                                                            <p class="namesize">{{ $userDetail->email ?? '' }}
                                                            </p>
                                                        </div>
                                                        <div class="col-4">
                                                            <p class="namesize"><b>Address</b></p>
                                                        </div>
                                                        <div class="col-7">
                                                            <p class="namesize">{{ $userDetail->address ?? '' }}
                                                            </p>
                                                        </div>
                                                        {{-- @dd($userDetail->user_id) --}}

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-7 p-4">
                                            <div class="row border-1 rounded-3 " data-aos="fade-left">
                                                <div class="col-12 border border-1">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Fields of Expertise</p>
                                                        </div>
                                                        <div class="col-2 d-flex justify-content-end">

                                                            <!-- Modal for adding new expertise -->
                                                            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Field of
                                                                                Expertise</h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <form action="" method="POST">
                                                                                @csrf
                                                                                <div class="row">
                                                                                    <div class="col-6">
                                                                                        <select class="form-select" name="accreditation_scheme" aria-label="Accreditation schemes" id="accreditationSchemeSelect">
                                                                                            <option value="" selected>Select Accreditation
                                                                                                Scheme</option>
                                                                                            @foreach ($accreditationSchemes as $scheme)
                                                                                            <option value="{{ $scheme->id }}">
                                                                                                {{ $scheme->title }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                    @php
                                                                                    $otherField = $fields->firstWhere('title', 'others');
                                                                                    $fieldsWithoutOther = $fields->filter(fn($field) => $field->title !== 'others');

                                                                                    $othersubField = $subfields->firstWhere('title', 'others');
                                                                                    $subFieldsWithoutOther = $subfields->filter(fn($subfield) => $subfield->title !== 'others');
                                                                                    @endphp
                                                                                    <div class="col-6">
                                                                                        <div id="fieldSelectWrapper">
                                                                                            <select class="form-select" name="field_id" aria-label="Fields" id="expertiseFieldSelect" onchange="expertiseOtherField()">
                                                                                                <option value="" selected>Select Field</option>
                                                                                                @foreach ($fieldsWithoutOther as $field)
                                                                                                <option value="{{ $field->id }}">
                                                                                                    {{ $field->title }}
                                                                                                </option>
                                                                                                @endforeach
                                                                                                @if ($otherField)
                                                                                                <option value="{{ $otherField->id }}">
                                                                                                    {{ $otherField->title }}
                                                                                                </option>
                                                                                                @endif
                                                                                                <!--<option value="others" style="display:none">Others</option>-->
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>


                                                                                    <div id="otherField" style="display: none;" class="col-12 mt-3">
                                                                                        <label>Other Field</label>
                                                                                        <input type="text" name="other_field" class="form-control">
                                                                                    </div>

                                                                                    <div class="col-6 mt-3">
                                                                                        <select class="form-select" name="subfield_id" aria-label="Sub Fields" id="expertiseSubFieldSelect" onchange="expertiseOtherSubField()">
                                                                                            <option value="" selected>Select Sub Field
                                                                                            </option>
                                                                                            @foreach ($subFieldsWithoutOther as $field)
                                                                                            <option value="{{ $field->id }}">
                                                                                                {{ $field->title }}
                                                                                            </option>
                                                                                            @endforeach
                                                                                            @if ($othersubField)
                                                                                            <option value="{{ $othersubField->id }}">
                                                                                                {{ $othersubField->title }}
                                                                                            </option>
                                                                                            @endif
                                                                                        </select>
                                                                                    </div>

                                                                                    <div class="col-6 mt-3">
                                                                                        <select class="form-select" name="experience_id" aria-label="Experience">
                                                                                            <option value="" selected>Select Experience
                                                                                            </option>
                                                                                            <!--<option value="less_than_5">Less than 5 years</option>-->
                                                                                            <!--<option value="more_than_5">More than 5 years</option>-->
                                                                                            @foreach ($experiences as $experience)
                                                                                            <option value="{{ $experience->id }}">
                                                                                                {{ $experience->title }}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>

                                                                                    <div id="otherSubField" style="display: none;" class="col-12 mt-3">
                                                                                        <label>Other Sub Field</label>
                                                                                        <input type="text" name="other_subfield" class="form-control">
                                                                                    </div>



                                                                                </div>

                                                                                <div class="modal-footer d-flex justify-content-between">
                                                                                    <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn popbutton">Save</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive p-0">
                                                            <!-- Fields of Expertise Table -->
                                                            @foreach ($accreditationSchemes as $schemes)
                                                            <div class="row">
                                                                <div class="col-11">
                                                                    <div class="row">
                                                                        <div class="col-12 justify-content-between p-1">
                                                                            <a href="{{ route('all-assessor.accreditation.show', [$schemes->id, $userDetail->user_id]) }}" class="p-3 fieldofexperties text-success">{{ $schemes->title }}</a>
                                                                            <a href="{{ route('all-assessor.accreditation.show', [$schemes->id, $userDetail->user_id]) }}" class="p-1 float-end btn btn-success">Action</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                                @endforeach

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 border border-1 mt-3" data-aos="fade-right">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Qualification</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button to Trigger Modal -->
                                                        </div>
                                                    </div>

                                                    <!-- Modal for Adding New Qualification -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal fade" id="staticBackdrop1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="staticBackdropLabel">Add Qualification</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-6 mt-1">
                                                                                <label class="mb-2">Type</label>
                                                                                <select name="type" class="form-select" id="qualificationTypeSelect" onchange="showOtherField()">
                                                                                    <option selected disabled>Select Type</option>
                                                                                    @foreach ($qualificationTypes as $qualificationType)
                                                                                    <option value="{{ $qualificationType->title }}">
                                                                                        {{ $qualificationType->title }}</option>
                                                                                    @endforeach
                                                                                    <option value="Others" id="OthersType">Others</option>
                                                                                </select>
                                                                            </div>

                                                                            <div class="col-6 mt-1">
                                                                                <label class="mb-2"> Subject</label>
                                                                                <select name="level" class="form-select" id="qualificationSubjectSelect" onchange="showOtherSubject()">
                                                                                    <option selected disabled>Select Subject</option>
                                                                                    @foreach ($qualificationLevels as $qualificationLevel)
                                                                                    <option value="{{ $qualificationLevel->title }}">
                                                                                        {{ $qualificationLevel->title }}</option>
                                                                                    @endforeach
                                                                                    <option value="Others" id="OthersSubject">Others</option>
                                                                                </select>
                                                                            </div>

                                                                            <div id="otherTypeField" style="display: none;" class="col-12 mt-3">
                                                                                <label>Other Type</label>
                                                                                <input type="text" name="other_type" class="form-control">
                                                                            </div>

                                                                            <div id="otherSubjectField" style="display: none;" class="col-12 mt-3">
                                                                                <label>Other Subject</label>
                                                                                <input type="text" name="other_subject" class="form-control">
                                                                            </div>


                                                                            <div class="col-12 mt-3">
                                                                                <label class="mb-2">Specialization</label>
                                                                                <input name="specialization" type="text" class="form-control" placeholder="Specialization">
                                                                            </div>
                                                                            <div class="col-6 mt-3">
                                                                                <label class="mb-2">University</label>
                                                                                <input name="university" type="text" class="form-control" placeholder="University">
                                                                            </div>
                                                                            <div class="col-6 mt-3">
                                                                                <label class="mb-2">Graduation Date</label>
                                                                                <input name="graduation_date" type="date" class="form-control">
                                                                            </div>
                                                                            <div class="col-12 mt-3">
                                                                                <label class="mb-2">Country</label>
                                                                                <select name="country" class="form-select">
                                                                                    <option selected="">Select Country</option>
                                                                                    @foreach ($countries as $country)
                                                                                    <option value="{{ $country->id }}">{{ $country->title }}
                                                                                    </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>

                                                                            <div class="col-12 mt-3">
                                                                                <label class="mb-2">File</label>
                                                                                <input type="file" name="file" class="form-control">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer d-flex justify-content-between">
                                                                        <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn popbutton">Save</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>

                                                    <!-- Table Section for Qualifications -->
                                                    <div class="row mt-3 table-responsive">
                                                       {{-- table here --}}
                                                    </div>
                                                </div>


                                                <div class="col-12 border border-1 mt-3" data-aos="fade-left">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Work Experience</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button trigger modal -->

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="staticBackdrop2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header text-start">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Work Experience
                                                                            </h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            <form method="POST" action="" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <div class="row">
                                                                                    <div class="col-12">
                                                                                        <label class="mb-2 text-start">Job Title</label>
                                                                                        <input type="text" class="form-control text-start" name="job_title" placeholder="Job Title" required>
                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">Employer</label>
                                                                                        <input type="text" class="form-control text-start" name="employer" placeholder="Employer" required>
                                                                                    </div>
                                                                                    <div class="col-6 mt-3">
                                                                                        <label class="mb-2 text-start">From</label>
                                                                                        <input type="date" class="form-control text-start" name="from" id="from_date" required>
                                                                                    </div>
                                                                                    <div class="col-6 mt-3">
                                                                                        <label class="mb-2 text-start">To</label>
                                                                                        <input type="date" class="form-control text-start" name="to" id="to_date">
                                                                                    </div>
                                                                                    <div class="col-12 mt-3 text-start">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="checkbox" name="currently_work_here" id="currently_work_here" onclick="currentlyWorkHide()">
                                                                                            <label class="form-check-label text-start" for="currently_work_here">
                                                                                                I currently work here
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">Description</label>
                                                                                        <textarea class="form-control text-start" name="description"></textarea>
                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">File</label>
                                                                                        <input type="file" class="form-control text-start" name="file">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer d-flex justify-content-between">
                                                                                    <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn popbutton">Save</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class=" mt-3 table-responsive p-0">
                                                            {{-- table here --}}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 border border-1 mt-3" data-aos="fade-right">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Training</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button trigger modal -->

                                                            <!-- Modal for adding new training -->
                                                            <div class="modal fade" id="staticBackdrop3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header text-start">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Training
                                                                            </h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            {{-- {{ route('training.store') }} --}}
                                                                            <form action="" method="POST" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <div class="row">
                                                                                    <div class="col-12">
                                                                                        <label class="mb-2 text-start">Title</label>
                                                                                        <input type="text" class="form-control text-start" name="title" placeholder="Enter Training Title" required>
                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">Field</label>
                                                                                        <input type="text" class="form-control text-start" name="field" placeholder="Enter Training Field" required>
                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">File</label>
                                                                                        <div class="file-upload">
                                                                                            <input type="file" class="form-control text-start" name="file" accept=".pdf,.docx,.jpeg,.png" />
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class="modal-footer d-flex justify-content-between">
                                                                            <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                            <button type="submit" class="btn popbutton">Save</button>
                                                                        </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="table-responsive p-0 mt-3">
                                                            {{-- table here --}}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 border border-1 mt-3" data-aos="fade-left">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Languages</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button trigger modal -->

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="staticBackdrop4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header text-start">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Language
                                                                            </h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            {{-- {{ route('languages.store') }} --}}
                                                                            <form action="" method="POST">
                                                                                @csrf
                                                                                <div class="row">

                                                                                    <div class="col-12">
                                                                                        <label class="mb-2 text-start">Language</label>
                                                                                        <!--<input type="text" class="form-control text-start"-->
                                                                                        <!--    name="language" placeholder="Enter language" required>-->

                                                                                        <select name="language" class="form-control text-start" required>
                                                                                            <option select>Select Language</option>
                                                                                            {{-- @foreach($allLanguages as $allLanguage)
                                                                        <option>{{$allLanguage->language}}</option>
                                                                                            @endforeach --}}
                                                                                        </select>

                                                                                    </div>
                                                                                    <div class="col-12 mt-3">
                                                                                        <label class="mb-2 text-start">Level</label>
                                                                                        <!--<input type="text" class="form-control text-start"-->
                                                                                        <!--    name="level" placeholder="Enter proficiency level"-->
                                                                                        <!--    required>-->

                                                                                        <select name="level" class="form-control text-start" required>
                                                                                            <option select>Select Level</option>
                                                                                            {{-- @foreach($allLanguages as $allLanguage)
                                                                        <option>{{$allLanguage->level}}</option>
                                                                                            @endforeach --}}
                                                                                        </select>

                                                                                    </div>

                                                                                </div>
                                                                                <div class="modal-footer d-flex justify-content-between">
                                                                                    <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn popbutton">Save</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="table-responsive row mt-3">
                                                        {{-- table here --}}
                                                    </div>
                                                </div>

                                                <div class="col-12 border border-1 mt-3" data-aos="fade-right">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Other Skills</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button trigger modal -->

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="staticBackdrop5" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header text-start">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Other Skills
                                                                            </h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            {{-- {{ route('other-skills.store') }} --}}
                                                                            <form action="" method="POST">
                                                                                @csrf
                                                                                <div class="row">
                                                                                    @foreach ($add_skills as $add_skill)
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <div class="form-check text-start">
                                                                                            <input class="form-check-input" type="checkbox" name="skills[]" value="{{ $add_skill->id }}" id="skill{{ $add_skill->id }}">
                                                                                            <label class="form-check-label" for="skill{{ $add_skill->id }}">{{ $add_skill->title }}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    @endforeach
                                                                                </div>
                                                                                <div class="text-center mt-3">
                                                                                    <button type="submit" class="btn popbutton">Save</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="table-responsive col-12 p-0 border-top">

                                                            <!-- Table structure for displaying skills -->
                                                            {{-- table here --}}
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="col-12 border border-1 mt-3" data-aos="fade-left">
                                                    <div class="row d-flex justify-content-between border-bottom">
                                                        <div class="col-6">
                                                            <p class="pt-3 fieldofexperties">Documents</p>
                                                        </div>
                                                        <div class="col-2 text-end">
                                                            <!-- Button trigger modal -->

                                                            <!-- Modal for adding new document -->
                                                            <div class="modal fade" id="staticBackdrop6" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header text-start">
                                                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Documents</h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body text-start">
                                                                            {{-- {{ route('documents.store') }} --}}
                                                                            <form action="" method="POST" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <div class="col-12 mb-3">
                                                                                    <label for="documentType" class="form-label">Type</label>
                                                                                    <input type="text" name="type" class="form-control text-start" id="documentType" placeholder="Enter document type" required>
                                                                                </div>
                                                                                <div class="col-12 mt-3">
                                                                                    <label for="file" class="form-label">File</label>
                                                                                    <div class="file-upload text-start">
                                                                                        <input type="file" name="file" class="form-control" id="file" accept=".pdf,.doc,.docx,.jpg,.png" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer d-flex justify-content-between">
                                                                                    <button type="button" class="btn popclosebutton" data-bs-dismiss="modal">Close</button>
                                                                                    <button type="submit" class="btn popbutton">Save</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <!-- Display existing documents -->
                                                        <div class="table-responsive col-12 p-0 border-top">
                                                           {{-- table here --}}
                                                        </div>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-5 p-4 " data-aos="fade-up">
                                            <div class="row border-1 rounded-3 backgg  p-3">

                                                <div class="col-12 mt-3 border border-1 rounded-2 shadow bakkk" data-aos="fade-up">
                                                    <div class="row">
                                                        <div class="col-12 card-header">
                                                            <h5 class="fieldofexperties">Assessor Status and Level</h5>
                                                        </div>

                                                        <!--<div class="col-12 yrllow">-->
                                                        <!--    <label>Assessor Status</label>-->

                                                        <!--    <div class="form-check">-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="assessor_status" id="assessor_status1" value="active" >-->
                                                        <!--                <label class="form-check-label" for="assessor_status1">Active</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="assessor_status" id="assessor_status2" value="inactive" >-->
                                                        <!--                <label class="form-check-label" for="assessor_status2">Inactive</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--<div class="col-12 yrllow">-->
                                                        <!--    <label>Assessor Level</label>-->

                                                        <!--    <div class="form-check">-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="assessor_level" id="assessor_level1" value="team_leader" >-->
                                                        <!--                <label class="form-check-label" for="assessor_level1">Team Leader</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="assessor_level" id="assessor_level2" value="technical_assessor" >-->
                                                        <!--                <label class="form-check-label" for="assessor_level2">Technical Assessor</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="technical_expert" id="assessor_expert1" value="technical_expert" >-->
                                                        <!--                <label class="form-check-label" for="assessor_expert1">Technical Expert</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">Observer</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="trainee" id="assessor_trainee1" value="trainee" >-->
                                                        <!--                <label class="form-check-label" for="assessor_trainee1">Trainee</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->

                                                        <!--</div>-->

                                                        <!--<div class="col-12 yrllow">-->
                                                        <!--    <label>Pnac Schemes</label>-->

                                                        <!--    <div class="form-check">-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="technical_expert" id="assessor_expert1" value="technical_expert" >-->
                                                        <!--                <label class="form-check-label" for="assessor_expert1">ISO/ICE 17025:2017</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">ISO/ICE 17020</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="technical_expert" id="assessor_expert1" value="technical_expert" >-->
                                                        <!--                <label class="form-check-label" for="assessor_expert1">ISO/ICE 17021</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">ISO 15189</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->

                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">PS 4992:2010</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--               <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">ISO/IEC 17065</label>-->
                                                        <!--            </div>-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">ISO/IEC 17043</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--               <input class="form-check-input" type="checkbox" name="observer" id="assessor_observer2" value="observer" >-->
                                                        <!--                <label class="form-check-label" for="assessor_observer2">ISO/IEC 17024</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->

                                                        <!--<div class="col-12 yrllow ">-->
                                                        <!--    <label>Reviewer</label><br>-->
                                                        <!--    <div class="form-check">-->
                                                        <!--        <div class="row">-->
                                                        <!--            <div class="col-6">-->
                                                        <!--                <input class="form-check-input" type="radio" name="reviewer" id="assessor_reviewer1" value="reviewer">-->
                                                        <!--                <label class="form-check-label" for="assessor_reviewer1">Reviewer</label>-->
                                                        <!--            </div>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->


                                                        <form action="{{ url('change/level', $userDetail->id) }}" method="POST">
    @csrf

    <!-- Assessor Level -->
    <div class="col-12 yrllow">
        <label>Assessor Level</label>
        <div class="form-check">
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="assessor_level" id="assessor_level1" value="team_leader"
                        {{ $userDetail->level == 'team_leader' ? 'checked' : '' }}>
                    <label class="form-check-label" for="assessor_level1">Team Leader</label>
                </div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="assessor_level" id="assessor_level2" value="technical_assessor"
                        {{ $userDetail->level == 'technical_assessor' ? 'checked' : '' }}>
                    <label class="form-check-label" for="assessor_level2">Technical Assessor</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="assessor_level" id="assessor_expert1" value="technical_expert"
                        {{ $userDetail->level == 'technical_expert' ? 'checked' : '' }}>
                    <label class="form-check-label" for="assessor_expert1">Technical Expert</label>
                </div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="assessor_level" id="assessor_observer2" value="observer"
                        {{ $userDetail->level == 'observer' ? 'checked' : '' }}>
                    <label class="form-check-label" for="assessor_observer2">Observer</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="assessor_level" id="assessor_trainee1" value="trainee"
                        {{ $userDetail->level == 'trainee' ? 'checked' : '' }}>
                    <label class="form-check-label" for="assessor_trainee1">Trainee</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Pnac Schemes -->
    <div class="col-12 yrllow">
        <label>Pnac Schemes</label>
        <div class="form-check">
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme1" value="ISO/IEC 17025:2017"
                        {{ $userDetail->scheme == 'ISO/IEC 17025:2017' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme1">ISO/IEC 17025:2017</label>
                </div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme2" value="ISO/IEC 17020"
                        {{ $userDetail->scheme == 'ISO/IEC 17020' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme2">ISO/IEC 17020</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme3" value="ISO/IEC 17021"
                        {{ $userDetail->scheme == 'ISO/IEC 17021' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme3">ISO/IEC 17021</label>
                </div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme4" value="ISO 15189"
                        {{ $userDetail->scheme == 'ISO 15189' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme4">ISO 15189</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6"></div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme5" value="PS 4992:2010"
                        {{ $userDetail->scheme == 'PS 4992:2010' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme5">PS 4992:2010</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme6" value="ISO/IEC 17065"
                        {{ $userDetail->scheme == 'ISO/IEC 17065' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme6">ISO/IEC 17065</label>
                </div>
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme7" value="ISO/IEC 17043"
                        {{ $userDetail->scheme == 'ISO/IEC 17043' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme7">ISO/IEC 17043</label>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="pnac_scheme" id="scheme8" value="ISO/IEC 17024"
                        {{ $userDetail->scheme == 'ISO/IEC 17024' ? 'checked' : '' }}>
                    <label class="form-check-label" for="scheme8">ISO/IEC 17024</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviewer -->
    <div class="col-12 yrllow">
        <label>Reviewer</label><br>
        <div class="form-check">
            <div class="row">
                <div class="col-6">
                    <input class="form-check-input" type="radio" name="reviewer" id="reviewer1" value="reviewer"
                        {{ $userDetail->reviewer == 'reviewer' ? 'checked' : '' }}>
                    <label class="form-check-label" for="reviewer1">Reviewer</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>


                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {{-- </div> --}}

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
