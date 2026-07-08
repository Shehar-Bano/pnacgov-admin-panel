@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Details')
@section('style')
<style>
    .content-wrapper { background: #f5f7f9; }
    .review-card { border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 14px rgba(17,24,39,.04); background: #fff; }
    .review-card .card-header { background: #fff; border-bottom: 1px solid #eef2f7; }
    .summary-title { color: #007a3d; font-weight: 700; }
    .kv-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px 20px; }
    .kv-item small { color: #6b7280; display: block; }
    .kv-item div { color: #111827; font-weight: 600; word-break: break-word; }
    .action-bar .btn { min-height: 40px; border-radius: 10px; }
    .chip { display: inline-flex; border-radius: 999px; padding: .2rem .6rem; font-size: 12px; margin: 3px; }
    .chip-on { background: #dcfce7; color: #166534; }
    .chip-off { background: #f3f4f6; color: #6b7280; }
    .empty-state { border: 1px dashed #d1d5db; border-radius: 10px; color: #6b7280; padding: .9rem; background: #fafafa; }
    .qa-row { border: 1px solid #eef2f7; border-radius: 10px; padding: .8rem; margin-bottom: .6rem; }
    @media (max-width: 991px) { .kv-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575px) { .kv-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@php
    $displayValue = fn($value) => filled($value) ? e($value) : '—';
    $statusBadgeClass = function ($status) {
        if (in_array(strtolower($status), ['approved', 'accredited', 'submitted', 'submited'])) return 'badge-success';
        if (strtolower($status) === 'pending') return 'badge-warning';
        if (in_array(strtolower($status), ['not approved', 'not accredited', 'draft'])) return 'badge-danger';
        return 'badge-secondary';
    };
    $applicationBadgeClass = function ($type) {
        if (strtolower($type) === 'new application') return 'badge-primary';
        if (strtolower($type) === 'renewal application') return 'badge-info';
        return 'badge-secondary';
    };
    $yn = fn($v) => $v ? 'Yes' : 'No';

    // Helper to find matching section indices
    $findSectionIndex = function (array $keywords, int $defaultIndex) use ($formSchema) {
        if (!$formSchema || !isset($formSchema['sections'])) {
            return $defaultIndex;
        }
        foreach ($formSchema['sections'] as $idx => $sec) {
            $title = strtolower($sec['title'] ?? '');
            foreach ($keywords as $kw) {
                if (str_contains($title, strtolower($kw))) {
                    return $idx;
                }
            }
        }
        return $defaultIndex;
    };

    $mlabOrgIndex = $findSectionIndex(['organisation', 'about yourself', 'about yourselves'], 0);
    $mlabStaffIndex = $findSectionIndex(['technical management', 'about your staff'], 1);
    $mlabScopeIndex = $findSectionIndex(['test scope', 'scope of tests'], 4);
    $mlabCalibIndex = $findSectionIndex(['calibration system', 'quality system', 'about your quality system'], 8);
    $mlabApprovalsIndex = $findSectionIndex(['other approvals'], 10);
    $mlabDeclIndex = $findSectionIndex(['declaration', 'declarations'], 11);

    // Dynamic label helpers
    $getSectionTitle = function (int $sectionIndex, string $defaultTitle) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['title'] ?? $defaultTitle;
    };

    $getFieldLabel = function (int $sectionIndex, int $fieldIndex, string $defaultLabel) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['fields'][$fieldIndex]['label'] ?? $defaultLabel;
    };

    $nonEmpty = function (array $arr) {
        return array_filter($arr, function($val) {
            return filled($val) && trim((string)$val) !== '—';
        });
    };
@endphp

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid"><h1 class="summary-title">Application Review Dashboard</h1></div>
    </div>
    <section class="content pb-4">
        <div class="container-fluid">

            {{-- ── Summary Header Card ── --}}
            <div class="card review-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h4 class="mb-1">{{ $displayValue($application->organisation_name ?? null) }}</h4>
                            <small class="text-muted">Application No: {{ $displayValue($application->application_no) }}</small>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <span class="badge {{ $statusBadgeClass($application->status ?? null) }}">{{ $displayValue(ucfirst($application->status ?? null)) }}</span>
                            <span class="badge badge-dark">Medical Laboratories</span>
                            <span class="badge {{ $applicationBadgeClass($application->application_type ?? null) }}">{{ $displayValue($application->application_type ?? null) }}</span>
                        </div>
                    </div>
                    <div class="kv-grid mt-3">
                        <div class="kv-item"><small>Date Applied</small><div>{{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('d M Y, h:i A') : '—' }}</div></div>
                        <div class="kv-item"><small>Submitted At</small><div>{{ $application->submitted_at ? \Carbon\Carbon::parse($application->submitted_at)->format('d M Y, h:i A') : '—' }}</div></div>
                        <div class="kv-item"><small>Scheme</small><div>{{ $displayValue($application->scheme_name ?? null) }}</div></div>
                    </div>
                </div>
            </div>

            {{-- ── Action Bar ── --}}
            <div class="card review-card mb-3">
                <div class="card-body action-bar d-flex flex-wrap gap-2">
                    <a href="{{ route('application.submited.index') }}" class="btn btn-secondary btn-sm">← Back</a>
                    <button class="btn btn-info btn-sm" onclick="downloadAllCards()">Download PDF</button>
                </div>
            </div>

            <div id="printRoot">

                {{-- ── Section 1: Organisation Information ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabOrgIndex, 'Step 1: Organisation') }}</h5></div>
                    <div class="card-body">
                        @if($step1)
                            <h6 class="text-success mb-2 fw-bold">Contact Details</h6>
                            <div class="kv-grid mb-4">
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 0, 'Title') }} / {{ $getFieldLabel($mlabOrgIndex, 1, 'Name') }}</small><div>{{ trim(($step1->title ?? '') . ' ' . ($step1->contact_name ?? '')) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 2, 'Designation') }}</small><div>{{ $displayValue($step1->contact_designation) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 3, 'Address') }}</small><div>{{ $displayValue($step1->contact_address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 4, 'Tel') }}</small><div>{{ $displayValue($step1->contact_tel) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 5, 'Fax') }}</small><div>{{ $displayValue($step1->contact_fax) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 6, 'E-Mail') }}</small><div>{{ $displayValue($step1->contact_email) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 7, 'Mobile') }}</small><div>{{ $displayValue($step1->contact_mobile) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 34, 'NTN/FTN') }}</small><div>{{ $displayValue($step1->ntn_ftn ?? null) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 35, 'Website') }}</small><div>{{ $displayValue($step1->website ?? null) }}</div></div>
                            </div>

                            @if(filled($step1->parent_organisation))
                                <h6 class="text-success mb-2 fw-bold">Parent Company</h6>
                                <div class="kv-grid mb-4">
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 8, 'Parent Organisation') }}</small><div>{{ $displayValue($step1->parent_organisation) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 9, 'Relationship') }}</small><div>{{ $displayValue($step1->parent_relationship) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 11, 'Address') }}</small><div>{{ $displayValue($step1->parent_address) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 12, 'Postcode') }}</small><div>{{ $displayValue($step1->parent_postcode) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 13, 'Tel') }}</small><div>{{ $displayValue($step1->parent_tel) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 14, 'Fax') }}</small><div>{{ $displayValue($step1->parent_fax) }}</div></div>
                                </div>
                            @endif

                            @if(filled($step1->invoice_organisation))
                                <h6 class="text-success mb-2 fw-bold">Invoicing Information</h6>
                                <div class="kv-grid mb-4">
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 21, 'Organisation') }}</small><div>{{ $displayValue($step1->invoice_organisation) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 22, 'Address') }}</small><div>{{ $displayValue($step1->invoice_address) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 23, 'Postcode') }}</small><div>{{ $displayValue($step1->invoice_postcode) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 24, 'Tel') }}</small><div>{{ $displayValue($step1->invoice_tel) }}</div></div>
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 25, 'Fax') }}</small><div>{{ $displayValue($step1->invoice_fax) }}</div></div>
                                </div>
                            @endif

                            <h6 class="text-success mb-2 fw-bold">Ownership, Facilities & Activities</h6>
                            <div class="kv-grid mb-4">
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 15, 'Ownership Type') }}</small><div>{{ $displayValue($step1->ownership_type) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 16, 'Registration No') }}</small><div>{{ $displayValue($step1->registration_no) }}</div></div>
                                @if(filled($step1->ownership_other_description))
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 17, 'Ownership description') }}</small><div>{{ $displayValue($step1->ownership_other_description) }}</div></div>
                                @endif
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 18, 'Testing main activity of parent company?') }}</small><div>{{ $displayValue($step1->testing_main_activity) }}</div></div>
                                @if(filled($step1->main_activity_description))
                                    <div class="kv-item"><small>{{ $getFieldLabel($mlabOrgIndex, 19, 'Main activities description') }}</small><div>{{ $displayValue($step1->main_activity_description) }}</div></div>
                                @endif
                            </div>

                            <p class="mb-1"><strong>Facilities Held:</strong></p>
                            <div class="qa-row d-flex flex-wrap gap-3">
                                <div>{{ $getFieldLabel($mlabOrgIndex, 27, 'Permanent Facility') }}: <span class="badge {{ $step1->facility_permanent == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ $yn($step1->facility_permanent == 'yes') }}</span></div>
                                <div>{{ $getFieldLabel($mlabOrgIndex, 28, 'Sample Collection Centre') }}: <span class="badge {{ $step1->facility_sample_collection == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ $yn($step1->facility_sample_collection == 'yes') }}</span></div>
                                <div>{{ $getFieldLabel($mlabOrgIndex, 29, 'Temporary Facility') }}: <span class="badge {{ $step1->facility_temporary == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ $yn($step1->facility_temporary == 'yes') }}</span></div>
                                <div>{{ $getFieldLabel($mlabOrgIndex, 30, 'Mobile Laboratory') }}: <span class="badge {{ $step1->facility_mobile == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ $yn($step1->facility_mobile == 'yes') }}</span></div>
                            </div>

                            @if(filled($step1->consultant_name))
                                <h6 class="text-success mb-2 mt-4 fw-bold">Consultant Details</h6>
                                <div class="kv-grid mb-4">
                                    <div class="kv-item"><small>Consultant Name</small><div>{{ $displayValue($step1->consultant_name) }}</div></div>
                                    <div class="kv-item"><small>Consultant Organisation</small><div>{{ $displayValue($step1->consultant_organisation) }}</div></div>
                                    <div class="kv-item"><small>Address</small><div>{{ $displayValue($step1->consultant_address) }}</div></div>
                                    <div class="kv-item"><small>Postcode</small><div>{{ $displayValue($step1->consultant_postcode) }}</div></div>
                                    <div class="kv-item"><small>Tel</small><div>{{ $displayValue($step1->consultant_tel) }}</div></div>
                                    <div class="kv-item"><small>Fax</small><div>{{ $displayValue($step1->consultant_fax) }}</div></div>
                                    <div class="kv-item"><small>Email</small><div>{{ $displayValue($step1->consultant_email) }}</div></div>
                                </div>
                            @endif

                            @if(filled($step1->fields_of_testing))
                                <div class="qa-row mt-3">
                                    <strong>{{ $getFieldLabel($mlabOrgIndex, 32, 'Fields of Testing') }}:</strong>
                                    <div>
                                        @php $fields = is_array(json_decode($step1->fields_of_testing)) ? json_decode($step1->fields_of_testing) : [$step1->fields_of_testing]; @endphp
                                        @foreach($fields as $f)
                                            <span class="badge badge-success">{{ $f }}</span>
                                        @endforeach
                                    </div>
                                    @if(filled($step1->other_field))
                                        <div class="mt-2 text-muted"><small>Other Field:</small> {{ $step1->other_field }}</div>
                                    @endif
                                </div>
                            @endif
                        @else
                            <div class="empty-state">No organisation details submitted.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 2: Management & Lab Staff ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabStaffIndex, 'Step 2: Technical Management, QM, and Staff') }}</h5></div>
                    <div class="card-body">
                        @if(count($techMgmt))
                            <h6 class="text-success mb-2 fw-bold">Technical Management</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Department</th>
                                            <th>Name & Designation</th>
                                            <th>Qualifications</th>
                                            <th>Experience</th>
                                            <th>Authorized Area</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($techMgmt as $row)
                                            <tr>
                                                <td><strong>{{ $displayValue($row->department) }}</strong></td>
                                                <td>{{ $displayValue($row->name_designation) }}</td>
                                                <td>{{ $displayValue($row->qualification) }}</td>
                                                <td>{{ $displayValue($row->experience) }}</td>
                                                <td>{{ $displayValue($row->authorized_area) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(count($qm))
                            <h6 class="text-success mb-2 mt-4 fw-bold">Quality Managers</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Name</th>
                                            <th>Qualifications</th>
                                            <th>Experience</th>
                                            <th>Training Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($qm as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($row->name) }}</td>
                                                <td>{{ $displayValue($row->qualification) }}</td>
                                                <td>{{ $displayValue($row->experience) }}</td>
                                                <td>{{ $displayValue($row->training) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(count($staff))
                            <h6 class="text-success mb-2 mt-4 fw-bold">Laboratory Staff Details</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Section Name</th>
                                            <th>Section Leader</th>
                                            <th>Qualifications</th>
                                            <th>Experience</th>
                                            <th>Authorized Area</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($staff as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->section_name) }}</strong></td>
                                                <td>{{ $displayValue($row->section_leader) }}</td>
                                                <td>{{ $displayValue($row->qualification) }}</td>
                                                <td>{{ $displayValue($row->experience) }}</td>
                                                <td>{{ $displayValue($row->authorized_area) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(!count($techMgmt) && !count($qm) && !count($staff))
                            <div class="empty-state">No staff details have been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 3: Test Scope & Instruments ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabScopeIndex, 'Step 3: Test Scope, Equipment, Reference Materials, & PT') }}</h5></div>
                    <div class="card-body">
                        @if(count($scopes))
                            <h6 class="text-success mb-2 fw-bold">Scope of Tests</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Material / Sample</th>
                                            <th>Test Type</th>
                                            <th>Range</th>
                                            <th>MDL</th>
                                            <th>Uncertainty</th>
                                            <th>Standard / Method</th>
                                            <th>Equipment Used</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($scopes as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->sample_type) }}</strong></td>
                                                <td>{{ $displayValue($row->test_type) }}</td>
                                                <td>{{ $displayValue($row->range) }}</td>
                                                <td>{{ $displayValue($row->detection_limit) }}</td>
                                                <td>{{ $displayValue($row->uncertainty) }}</td>
                                                <td>{{ $displayValue($row->standard_method) }}</td>
                                                <td>{{ $displayValue($row->equipment_used) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(count($equipment))
                            <h6 class="text-success mb-2 mt-4 fw-bold">Equipment List</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Equipment Name</th>
                                            <th>Model</th>
                                            <th>Capacity</th>
                                            <th>Detection Limit</th>
                                            <th>Calibration Dates</th>
                                            <th>Usage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($equipment as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->equipment_name) }}</strong></td>
                                                <td>{{ $displayValue($row->model) }}</td>
                                                <td>{{ $displayValue($row->capacity) }}</td>
                                                <td>{{ $displayValue($row->detection_limit) }}</td>
                                                <td>
                                                    Last: {{ $row->calibration_date ? \Carbon\Carbon::parse($row->calibration_date)->format('d M Y') : '—' }} <br>
                                                    Next: {{ $row->next_calibration ? \Carbon\Carbon::parse($row->next_calibration)->format('d M Y') : '—' }}
                                                </td>
                                                <td>{{ $displayValue($row->usage) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(count($materials))
                            <h6 class="text-success mb-2 mt-4 fw-bold">Reference Materials</h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Material Name</th>
                                            <th>Supplier</th>
                                            <th>Expiry Date</th>
                                            <th>Traceability</th>
                                            <th>Purpose</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($materials as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->name) }}</strong></td>
                                                <td>{{ $displayValue($row->supplier) }}</td>
                                                <td>{{ $row->expiry ? \Carbon\Carbon::parse($row->expiry)->format('d M Y') : '—' }}</td>
                                                <td>{{ $displayValue($row->traceability) }}</td>
                                                <td>{{ $displayValue($row->purpose) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(count($ptLogs))
                            <h6 class="text-success mb-2 mt-4 fw-bold">Proficiency Testing Participation</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Sample Type</th>
                                            <th>Test</th>
                                            <th>Participation Date</th>
                                            <th>Organizing Body</th>
                                            <th>Z-score</th>
                                            <th>Corrective Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ptLogs as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->sample_type) }}</strong></td>
                                                <td>{{ $displayValue($row->test) }}</td>
                                                <td>{{ $row->date ? \Carbon\Carbon::parse($row->date)->format('d M Y') : '—' }}</td>
                                                <td>{{ $displayValue($row->organizing_body) }}</td>
                                                <td>{{ $displayValue($row->z_score) }}</td>
                                                <td>{{ $displayValue($row->corrective_action) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if(!count($scopes) && !count($equipment) && !count($materials) && !count($ptLogs))
                            <div class="empty-state">No scope, RM, or PT details have been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 4: Calibration & ISO Compliance ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabCalibIndex, 'Step 4: Calibration System & ISO Compliance') }}</h5></div>
                    <div class="card-body">
                        @if($calibration)
                            <h6 class="text-success mb-2 fw-bold">Calibration System Info</h6>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 0, 'Does a fully documented calibration program exist?') }}</strong>
                                    <span class="badge {{ $calibration->calibration_program_exists == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->calibration_program_exists) }}</span>
                                </div>
                                @if(filled($calibration->calibration_program_comment))
                                    <div class="mt-1 text-muted small">Ref / Comment: {{ $calibration->calibration_program_comment }}</div>
                                @endif
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 2, 'Is a record maintained for test equipment?') }}</strong>
                                    <span class="badge {{ $calibration->record_maintained == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->record_maintained) }}</span>
                                </div>
                                @if(filled($calibration->record_maintained_comment))
                                    <div class="mt-1 text-muted small">Ref / Comment: {{ $calibration->record_maintained_comment }}</div>
                                @endif
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 4, 'Are adequate facilities and environments provided?') }}</strong>
                                    <span class="badge {{ $calibration->facilities_adequate == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->facilities_adequate) }}</span>
                                </div>
                                @if(filled($calibration->facilities_adequate_comment))
                                    <div class="mt-1 text-muted small">Ref / Comment: {{ $calibration->facilities_adequate_comment }}</div>
                                @endif
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 6, 'Are there documented procedures for internal calibration?') }}</strong>
                                    <span class="badge {{ $calibration->internal_procedure_exists == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->internal_procedure_exists) }}</span>
                                </div>
                                @if(filled($calibration->internal_procedure_comment))
                                    <div class="mt-1 text-muted small">Ref / Comment: {{ $calibration->internal_procedure_comment }}</div>
                                @endif
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 8, 'Are laboratory reference standards traceable to national standard?') }}</strong>
                                    <span class="badge {{ $calibration->traceability_pnac == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->traceability_pnac) }}</span>
                                </div>
                                @if(filled($calibration->traceability_pnac_comment))
                                    <div class="mt-1 text-muted small">Ref / Comment: {{ $calibration->traceability_pnac_comment }}</div>
                                @endif
                            </div>

                            @if(filled($calibration->traceability_other))
                                <div class="qa-row">
                                    <strong>Traceable via other bodies:</strong>
                                    <div class="small mt-1">{{ $calibration->traceability_other }}</div>
                                </div>
                            @endif

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 11, 'Perform in-house calibration?') }}</strong>
                                    <span class="badge {{ $calibration->in_house_calibration == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->in_house_calibration) }}</span>
                                </div>
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 12, 'Identified source of uncertainty measurement?') }}</strong>
                                    <span class="badge {{ $calibration->in_house_uncertainty_identified == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->in_house_uncertainty_identified) }}</span>
                                </div>
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabCalibIndex, 13, 'Incorporate uncertainty of measurement in calibration?') }}</strong>
                                    <span class="badge {{ $calibration->in_house_uncertainty_incorporated == 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($calibration->in_house_uncertainty_incorporated) }}</span>
                                </div>
                            </div>
                        @endif

                        @if($iso)
                            <h6 class="text-success mb-2 mt-4 fw-bold">ISO 15189 and PNAC Compliance</h6>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>Complies with ISO 15189 and PNAC accreditation requirements?</strong>
                                    <span class="badge {{ strtolower($iso->complies) == 'yes' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($iso->complies) }}</span>
                                </div>
                                @if(filled($iso->non_compliance_areas))
                                    <div class="mt-2 text-danger small">Non-compliance details: {{ $iso->non_compliance_areas }}</div>
                                @endif
                            </div>
                        @endif

                        @if(!$calibration && !$iso)
                            <div class="empty-state">No compliance details have been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 5: Other Approvals ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabApprovalsIndex, 'Step 5: Other Approvals') }}</h5></div>
                    <div class="card-body">
                        @if(count($otherApprovals))
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm text-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>S#</th>
                                            <th>Approval Body Name</th>
                                            <th>Scope of Approval</th>
                                            <th>Certificate No</th>
                                            <th>Validity Period</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($otherApprovals as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $displayValue($row->body_name) }}</strong></td>
                                                <td>{{ $displayValue($row->scope) }}</td>
                                                <td>{{ $displayValue($row->certificate_no) }}</td>
                                                <td>
                                                    {{ $row->start_date ? \Carbon\Carbon::parse($row->start_date)->format('d M Y') : '—' }} to 
                                                    {{ $row->expiry_date ? \Carbon\Carbon::parse($row->expiry_date)->format('d M Y') : '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No other approvals have been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 6: Declarations ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle($mlabDeclIndex, 'Step 6: Declarations') }}</h5></div>
                    <div class="card-body">
                        @if($declaration)
                            <div class="qa-row">
                                <strong>{{ $getFieldLabel($mlabDeclIndex, 0, 'Application Types Selected') }}:</strong>
                                <div class="mt-1">
                                    @php $appTypes = is_array(json_decode($declaration->application_types)) ? json_decode($declaration->application_types) : [$declaration->application_types]; @endphp
                                    @foreach($appTypes as $type)
                                        <span class="badge badge-success">{{ $type }}</span>
                                    @endforeach
                                </div>
                                @if(filled($declaration->other_type))
                                    <div class="mt-2 text-muted small">Other Type: {{ $declaration->other_type }}</div>
                                @endif
                            </div>

                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel($mlabDeclIndex, 2, 'Agrees to PNAC terms & conditions') }}</strong>
                                    <span class="badge {{ $declaration->agreement_accepted ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->agreement_accepted) }}</span>
                                </div>
                            </div>

                            <div class="kv-grid mt-4">
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabDeclIndex, 3, 'Applicant Fee PKRs') }}</small><div>{{ $displayValue($declaration->fee) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabDeclIndex, 4, 'Signed By') }}</small><div>{{ $displayValue($declaration->signed_by) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel($mlabDeclIndex, 5, 'Date') }}</small><div>{{ $declaration->signed_date ? \Carbon\Carbon::parse($declaration->signed_date)->format('d M Y') : '—' }}</div></div>
                            </div>
                        @else
                            <div class="empty-state">No declaration details have been provided.</div>
                        @endif
                    </div>
                </div>

            </div>{{-- end #printRoot --}}
        </div>
    </section>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadAllCards() {
    const root = document.getElementById('printRoot');
    if (!root) return;
    html2pdf().from(root).set({
        margin: 0.4,
        filename: 'medical-lab-application-review.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).save();
}
</script>
@endsection
