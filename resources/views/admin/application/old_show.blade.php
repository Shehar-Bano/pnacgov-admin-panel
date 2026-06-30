@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')
@section('style')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<style>
    .document-preview iframe,
    .document-preview img {
        display: block;
        width: 100%;
        max-height: 80vh;
        object-fit: contain;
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

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">Application: {{ $scheme_name }}</h1>

                </div><!-- /.col -->

                <div class="row mt-3">
                <div class="col-12">
                    <ul class="nav nav-tabs mb-3 p-3" style="background-color: rgb(250, 250, 250); box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2)" id="categoryTabs" role="tablist">
                        <li class="nav-item">
                            @can('All Application')
                                <a class="text-success dropdown-item mt-2 {{ request()->category === 'All Application' ? 'active' : '' }}" href="{{ route('category.filter', ['category' => 'All Application']) }}" role="tab">
                                    All CABs
                                </a>
                            @endcan
                        </li>
                        <div class="dropdown">
                            <a class="btn btn-outline-success nav-link mt-1 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Account Section
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="#">$CABs Payments</a>
                                <a class="dropdown-item" href="#">$Pending Assessment Invoice</a>
                                <a class="dropdown-item" href="#">$Generated Assessment Invoice</a>
                            </div>
                        </div>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Employees Details</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Salary Ledger</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Assessor Payments</a></li>
                        <li class="nav-item"><a href="{{ route('application.track.record') }}" class="btn btn-outline-success nav-link mt-1 {{ Request::path() == 'application/cab-track-record' ? 'active' : '' }}">CAB Track Record</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Program Officer Work Load</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Acredited CABs</a></li>
                        <div class="dropdown">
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
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Assessment Planned CABs</a></li>
                        <li class="nav-item"><a href="#" class="btn btn-outline-success nav-link mt-1">Accredited CABs</a></li>
                    </ul>
                </div>
            </div>

                <div class="ApplicationParts">
                    {{-- <div class="row">
                        <div class="col-12 mb-3 form-step-nav text-white">
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="GeneralInfo-form" id="GeneralInfo">General Info</button>
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="AboutYourselves-form" id="AboutYourselves">Part 1 - About yourselves</button>
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="AboutYourStaff-form" id="AboutYourStaff">Part 2 - About your staff</button>
                            @if($scheme_name == 'Calibration' || $scheme_name == 'Testing Calibration Laboratoies')
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="ScopeApplicationCalibration-form" id="ScopeApplicationCalibration">Part 3 - Scope of application: Calibration</button>
                            @endif
                            @if($scheme_name == 'Testing' || $scheme_name == 'Testing Calibration Laboratoies')
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="ScopeApplication-form" id="ScopeApplication">Part 4 - Scope of application: Testing</button>
                            @endif
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="CalibrationFacility-form" id="CalibrationFacility">Part 5 - Calibration Facility (for labs performing in-house calibrations)</button>
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="OtherApprovals-form" id="OtherApprovals">Part 6 - Other approvals</button>
                            <button class="btn btn-outline-success form-toggle-btn application-form-toggle-btn mt-2" data-target="Declaration-form" id="Declaration">Part 7 - Declaration</button>
                            @if(!empty($document->upload_doc))
                                <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                            @endif
                    </div> --}}


                    <div class="row">
                        <div class="col-12 mb-3 text-white">
                            <a href="{{ route('application.transfer.file', $application->id) }}" class="btn btn-primary mt-3">Transfer File To</a>
                            <a href="{{ route('application.transfer.file', $application->id) }}" class="btn btn-warning mt-3">Mark To</a>
                            {{-- <a href="#" class="btn btn-success mt-3">Comments</a> --}}
                            <a href="#" class="btn btn-success mt-3" data-toggle="modal" data-target="#commentModal">Comments</a>

                            <a href="#" class="btn btn-success mt-3">Assessment Planning</a>
                            <a href="#" class="btn btn-success mt-3">Assessment</a>
                            <a href="#" class="btn btn-primary mt-3">Print Application</a>
                            <a href="#" class="btn btn-success mt-3">Verify Application Fee</a>
                            {{-- <a href="#" class="btn btn-primary mt-3">Message To CABs</a> --}}
                            <a href="#" class="btn btn-primary mt-3" data-toggle="modal" data-target="#messageModal">Message To CABs</a>
                            <a href="#" class="btn btn-success mt-3" data-toggle="modal" data-target="#viewMessageModal">View Message</a>
                            {{-- <a href="#" class="btn btn-success mt-3">View Message</a> --}}
                            <a href="#" class="btn btn-warning mt-3">Client Satisfication</a>

                        </div>

                    </div>
                </div>


                <!-- Modal for Comment -->
                <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Comments/Reviews</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>From Assign</th>
                                            <th>To Assign</th>
                                            <th>Comment</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($application->transfers as $transfer)
                                        <tr>
                                            <td>{{ $transfer->from_role ?? 'N/A' }}</td>
                                            <td>{{ $transfer->to_role }}</td>
                                            <td>{!! $transfer->comment !!}</td>
                                            <td>{{ $transfer->created_at->format('d-m-Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>




                <!-- Modal For message to cab -->
                <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Message To CAB</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('application.message.cab', $application->id) }}" method="POST">
                                    @csrf

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="">Contact Person Name</label>
                                                <input type="text" name="person_name" value="{{ $user->name }}" readonly class="form-control">
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Contact Person Designation</label>
                                                <input type="text" name="person_designation" value="{{ $user->role_id }}" readonly class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Contact Person Email</label>
                                                <input type="text" name="person_email" value="{{ $user->email }}" readonly class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="">CC Email</label>
                                                <input type="text" name="cc_email" value="asimkhan23382@gmail.com" class="form-control">
                                                {{-- <input type="text" name="cc_email" value="directoril@pnac.gov.pk" class="form-control"> --}}
                                            </div>
                                            <div class="form-group">
                                                <label for="">Message Type</label>
                                                <select name="message_type" class="form-control">
                                                    <option selected disabled>Select Message Type</option>
                                                    <option value="Resources Availibility">Resources Availibility</option>
                                                    <option value="Application Form">Application Form</option>
                                                    <option value="Assessment Information">Assessment Information</option>
                                                    <option value="Nonconformity">Nonconformity</option>
                                                    <option value="Corrective Action">Corrective Action</option>

                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Message</label>
                                                <textarea name="message" id="summernote" class="form-control"></textarea>
                                            </div>
                                            <div class="footer">
                                                <button class="btn btn-success" type="submit">Send Message</button>
                                                <a class="btn btn-primary" >Cancle</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for View Message -->
                <div class="modal fade" id="viewMessageModal" tabindex="-1" aria-labelledby="viewMessageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">View Message/Notification</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S#</th>
                                            <th>Subject</th>
                                            <th>Message/Notification</th>
                                            <th>Date of Message/Notification</th>
                                            <th>Message/Notification By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($messages as $key => $message)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $message->subject }}</td>
                                            <td>{!! $message->message !!}</td>
                                            <td>{{ $message->date }}</td>
                                            <td>{{ $message->userAccount->name }} ({{ $message->userAccount->role_id }})</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>



                @php
                if(!empty($document->upload_doc))
                {
                $filePath = asset('storage/' . $document->upload_doc);
                $extension = pathinfo($document->upload_doc, PATHINFO_EXTENSION);
                }
                @endphp

                <div class="modal fade" id="DocumentModal" tabindex="-1" aria-labelledby="DocumentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-l">
                        <!-- Full width modal -->
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="schemeModalLabel">Documents</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sr.No</th>
                                                <th>Name</th>
                                                <th>Number</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>{{ $document->name ?? ''}}</td>
                                                <td>{{ $document->number ?? '' }}</td>
                                                <td>
                                                    <div class="document-preview mt-2">
                                                        @if(!empty($filePath))
                                                        @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                                                        <a href="{{ asset('storage/' . $document->upload_doc) }}">View File</a>

                                                        @elseif(strtolower($extension) === 'pdf')
                                                        <iframe src="{{ $filePath }}" width="100%" height="600px" frameborder="0"></iframe>
                                                        @else
                                                        <p>Unsupported file format.</p>
                                                        @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>





                <div class="MedicalParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="GeneralInfo-Medical-form" id="MedicalGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="AboutYourselves-Medical-form" id="MedicalAboutYourselves">Part 1 - About yourselves</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="AboutYourStaff-Medical-form" id="MedicalAboutYourStaff">Part 2 - About your staff</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="ScopeApplication-Medical-form" id="MedicalScopeApplication">Part 3 - Scope of application</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="AboutQuality-Medical-form" id="MedicalAboutQuality">Part 4 - About your quality system</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="OtherApprovals-Medical-form" id="MedicalOtherApprovals">Part 5 - Other approvals</button>
                            <button class="btn btn-outline-success form-toggle-btn medical-form-toggle-btn mt-2" data-target="Declaration-Medical-form" id="MedicalDeclaration">Part 6 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>

                <div class="CertificationParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="GeneralInfo-Certification-form" id="CertificationGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="AboutYourselves-Certification-form" id="CertificationAboutYourselves">Part 1 - About yourselves</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="AboutYourStaff-Certification-form" id="CertificationAboutYourStaff">Part 2 - About your staff</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="ScopeApplication-Certification-form" id="CertificationScopeApplication">Part 3 - Scope of application</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="AboutQuality-Certification-form" id="CertificationAboutQuality">Part 4 - About your quality system</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="OtherApprovals-Certification-form" id="CertificationOtherApprovals">Part 5 - Other approvals</button>
                            <button class="btn btn-outline-success certification-form-toggle-btn mt-2" data-target="Declaration-Certification-form" id="CertificationDeclaration">Part 6 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>

                <div class="InspectionParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success inspection-form-toggle-btn mt-2" data-target="GeneralInfo-Inspection-form" id="InspectionGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success inspection-form-toggle-btn mt-2" data-target="AboutOrganization-Inspection-form" id="InspectionAboutOrganization">Part 1 - About
                                Organization/Inspection body</button>
                            <button class="btn btn-outline-success inspection-form-toggle-btn mt-2" data-target="AboutYourStaff-Inspection-form" id="InspectionAboutYourStaff">Part 2 - About your
                                staff</button>
                            <button class="btn btn-outline-success inspection-form-toggle-btn mt-2" data-target="ScopeApplication-Inspection-form" id="InspectionScopeApplication">Part 3 - Scope of
                                application</button>
                            <button class="btn btn-outline-success inspection-form-toggle-btn mt-2" data-target="Declaration-Inspection-form" id="InspectionDeclaration">Part 4 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>

                {{-- Halal --}}
                <div class="HalalParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="GeneralInfo-Halal-form" id="HalalGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="AboutYourselves-Halal-form" id="HalalAboutOrganization">Part 1 - About
                                yourselves</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="AboutYourStaff-Halal-form" id="HalalAboutYourStaff">Part 2 - About your
                                staff</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="ScopeApplication-Halal-form" id="HalalScopeApplication">Part 3 - Scope of
                                application</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="AboutQuality-Halal-form" id="HalalAboutQuality">Part 4 - About your quality
                                system</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="OtherApprovals-Halal-form" id="HalalOtherApprovals">Part 4 - Other approvals</button>
                            <button class="btn btn-outline-success halal-form-toggle-btn mt-2" data-target="Declaration-Halal-form" id="HalalDeclaration">Part 4 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>

                {{-- Proficiency Testing --}}
                <div class="ProficiencyTestingParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="GeneralInfo-ProficiencyTesting-form" id="ProficiencyTestingGeneralInfo">General
                                Info</button>
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="AboutYourselves-ProficiencyTesting-form" id="ProficiencyTestingAboutYourselves">Part
                                1
                                - About yourselves</button>
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="AboutYourStaff-ProficiencyTesting-form" id="ProficiencyTestingAboutYourStaff">Part 2
                                -
                                About your staff</button>
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="ScopeApplication-ProficiencyTesting-form" id="ProficiencyTestingScopeApplication">Part
                                3 - Scope of application</button>
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="OtherApprovals-ProficiencyTesting-form" id="ProficiencyTestingOtherApprovals">Part 4
                                -
                                Other approvals</button>
                            <button class="btn btn-outline-success proficiency-testing-form-toggle-btn mt-2" data-target="Declaration-ProficiencyTesting-form" id="ProficiencyTestingDeclaration">Part 5 -
                                Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>


                {{-- Product Certification --}}
                <div class="ProductCertificationParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="GeneralInfo-ProductCertification-form" id="ProductCertificationGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="AboutYourselves-ProductCertification-form" id="ProductCertificationAboutYourselves">Part 1 - About yourselves</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="AboutYourStaff-ProductCertification-form" id="ProductCertificationAboutYourStaff">Part 2 - About your staff</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="ScopeApplication-ProductCertification-form" id="ProductCertificationScopeApplication">Part 3 - Scope of application</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="AboutQuality-ProductCertification-form" id="ProductCertificationAboutQuality">Part 4 - About your quality system</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="OtherApprovals-ProductCertification-form" id="ProductCertificationOtherApprovals">Part 5 - Other approvals</button>
                            <button class="btn btn-outline-success product-certification-form-toggle-btn mt-2" data-target="Declaration-ProductCertification-form" id="ProductCertificationDeclaration">Part 6 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>


                {{-- Personnel Certification --}}
                <div class="PersonnelCertificationParts">
                    <div class="row">
                        <div class="col-12 mb-3 form-step-nav">
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="GeneralInfo-PersonnelCertification-form" id="PersonnelCertificationGeneralInfo">General Info</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="AboutYourselves-PersonnelCertification-form" id="PersonnelCertificationAboutYourselves">Part 1 - About yourselves</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="AboutYourStaff-PersonnelCertification-form" id="PersonnelCertificationAboutYourStaff">Part 2 - About your staff</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="ScopeApplication-PersonnelCertification-form" id="PersonnelCertificationScopeApplication">Part 3 - Scope of application</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="AboutQuality-PersonnelCertification-form" id="PersonnelCertificationAboutQuality">Part 4 - About your quality system</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="OtherApprovals-PersonnelCertification-form" id="PersonnelCertificationOtherApprovals">Part 5 - Other approvals</button>
                            <button class="btn btn-outline-success personnel-certification-form-toggle-btn mt-2" data-target="Declaration-PersonnelCertification-form" id="PersonnelCertificationDeclaration">Part 6 - Declaration</button>
                            <button class="btn btn-outline-success mt-2" data-bs-toggle="modal" data-bs-target="#DocumentModal" data-target="Document-form" id="Document">Upload Documents</button>
                        </div>

                    </div>
                </div>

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

                    @if ($scheme_name == 'Testing' || $scheme_name == 'Calibration' || $scheme_name == 'Testing Calibration Laboratoies')
                    <div class="ApplicationParts">
                        @include('admin.application.include.show.application')
                    </div>
                    @endif

                    @if ($scheme_name == 'Medical Laboratories')
                    <div class="MedicalParts">
                        @include('admin.application.include.show.medical')
                    </div>
                    @endif

                    @if ($scheme_name == 'Certification Bodies')
                    <div class="CertificationParts">
                        @include('admin.application.include.show.certification')
                    </div>
                    @endif

                    @if ($scheme_name == 'Inspection Bodies')
                    <div class="InspectionParts">
                        @include('admin.application.include.show.inspection')
                    </div>
                    @endif

                    @if ($scheme_name == 'Halal Certification Bodies')
                    <div class="HalalParts">
                        @include('admin.application.include.show.halal')
                    </div>
                    @endif

                    @if ($scheme_name == 'Proficiency Testing Provider')
                    <div class="ProficiencyTestingParts">
                        @include('admin.application.include.show.proficiency_testing')
                    </div>
                    @endif

                    @if ($scheme_name == 'Product Certification Bodies')
                    <div class="ProductCertificationParts">
                        @include('admin.application.include.show.product_certification')
                    </div>
                    @endif

                    @if ($scheme_name == 'Personnel Certification Bodies')
                    <div class="PersonnelCertificationParts">
                        @include('admin.application.include.show.personnel_certification')
                    </div>
                    @endif

                </div>
            </div>

            <!-- /.col -->
        </div>
        <!-- /.row -->
        <!-- /.row -->
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection



@section('script')
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            tabsize: 2,
            height: 150
        });
    });


    // new validation code
    $(document).ready(function() {

        // const allParts = [
        //     ".ApplicationParts",
        //     ".MedicalParts",
        //     ".CertificationParts",
        //     ".InspectionParts",
        //     ".HalalParts",
        //     ".ProficiencyTestingParts",
        //     ".ProductCertificationParts",
        //     ".PersonnelCertificationParts"
        // ];

        const schemeName = @json($scheme_name);

        const schemeMap = {
            "Testing": ".ApplicationParts"
            , "Calibration": ".ApplicationParts"
            , "Testing Calibration Laboratoies": ".ApplicationParts"
            , "Medical Laboratories": ".MedicalParts"
            , "Certification Bodies": ".CertificationParts"
            , "Inspection Bodies": ".InspectionParts"
            , "Halal Certification Bodies": ".HalalParts"
            , "Proficiency Testing Provider": ".ProficiencyTestingParts"
            , "Product Certification Bodies": ".ProductCertificationParts"
            , "Personnel Certification Bodies": ".PersonnelCertificationParts"
        , };

        Object.values(schemeMap).forEach(selector => $(selector).hide());
        // alert(schemeMap)

        // Show only the matching part from schemeName
        if (schemeMap[schemeName]) {
            $(schemeMap[schemeName]).show();
        }

        // Hide all parts
        // allParts.forEach(part => $(part).hide());

        // Show only Application section
        // $(".ApplicationParts").show();

        // Sections and Navigation
        let sections = $('.section-form');
        const buttons = $('.form-toggle-btn');
        let currentIndex = 0;

        // Hide all and show first section
        sections.hide();
        sections.eq(0).show();
        $('.prev-btn').hide(); // Hide prev initially
        $('.submit-btn-wrapper').addClass('d-none');

        // Step validation function
        function validateCurrentSection() {
            let currentForm = sections.eq(currentIndex).find(':input');
            let isValid = true;

            currentForm.each(function() {
                if (!this.checkValidity()) {
                    isValid = false;
                    this.reportValidity();
                    return false;
                }
            });

            $('#form-error').toggleClass('d-none', isValid);
            return isValid;
        }

        // Show the current step
        function showSection(index) {
            sections.hide().eq(index).show();
            currentIndex = index;

            // Button appearance
            buttons.each(function(i) {
                $(this).removeClass('btn-success btn-primary btn-outline-success').addClass('btn-outline-primary');
                if (i < index) $(this).removeClass('btn-outline-primary').addClass('btn-success');
                if (i === index) $(this).removeClass('btn-outline-primary').addClass('btn-primary');
            });

            // Footer controls
            $('.prev-btn').toggle(index > 0);
            $('.next-btn').toggle(index < sections.length - 1);
            $('.submit-btn-wrapper').toggleClass('d-none', index < sections.length - 1);
        }

        // Form toggle button click
        $('.form-toggle-btn').on('click', function(e) {
            e.preventDefault();
            const targetId = $(this).data('target');
            const index = sections.index($('#' + targetId));
            if (index <= currentIndex || validateCurrentSection()) showSection(index);
        });

        // Next button click
        $('.next-btn').on('click', function() {
            if (validateCurrentSection() && currentIndex < sections.length - 1) {
                showSection(currentIndex + 1);
            }
        });

        // Previous button click
        $('.prev-btn').on('click', function() {
            if (currentIndex > 0) showSection(currentIndex - 1);
        });

        // --- Main Section Toggles (Application, Medical, etc.) ---
        const sectionsMap = {
            Application: ".ApplicationParts"
            , Medical: ".MedicalParts"
            , Certification: ".CertificationParts"
            , Inspection: ".InspectionParts"
            , Halal: ".HalalParts"
            , ProficiencyTesting: ".ProficiencyTestingParts"
            , ProductCertification: ".ProductCertificationParts"
            , PersonnelCertification: ".PersonnelCertificationParts"
        };

        $.each(sectionsMap, function(key, selector) {
            $("#" + key).click(function() {
                $.each(sectionsMap, function(_, part) {
                    $(part).hide();
                });
                $(selector).toggle();
            });
        });

        // --- Inner Form Toggles ---
        const formClasses = [
            "application", "medical", "certification", "inspection", "halal", "proficiency-testing"
            , "product-certification", "personnel-certification"
        ];

        formClasses.forEach(cls => {
            $(`.${cls}-form-toggle-btn`).click(function() {
                const targetForm = $(this).data("target");
                formClasses.forEach(c => $(`.${c}-section-form`).hide());
                $("#" + targetForm).show();
            });
        });

    });


    // view Document
    document.getElementById('showDocumentsBtn').addEventListener('click', function() {
        document.getElementById('documentsGallery').style.display = 'block';
    });

</script>
@endsection
