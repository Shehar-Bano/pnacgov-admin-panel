@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Details')
@section('style')
<style>
    .pnac-show-page { background: #f5f7f9; padding-bottom: 1rem; }
    .pnac-summary-card, .pnac-section-card { border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 4px 14px rgba(17, 24, 39, .04); margin-bottom: 1rem; }
    .pnac-section-header { border-bottom: 1px solid #eef2f7; padding: .9rem 1rem; }
    .pnac-section-header h5 { margin: 0; color: #111827; }
    .pnac-section-header small { color: #6b7280; }
    .pnac-summary-card .card-body { padding: 1rem; }
    .pnac-detail-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px 18px; padding: 1rem; }
    .pnac-detail-item { min-width: 0; }
    .pnac-detail-label { color: #6b7280; font-size: 12px; display: block; }
    .pnac-detail-value { color: #111827; font-weight: 600; word-break: break-word; }
    .pnac-empty-state { margin: 1rem; border: 1px dashed #d1d5db; border-radius: 10px; padding: .8rem; color: #6b7280; background: #fafafa; }
    .pnac-action-toolbar { padding: 1rem; display: flex; flex-wrap: wrap; gap: .5rem; }
    .pnac-action-toolbar .btn { min-height: 40px; border-radius: 10px; }
    .pnac-badge { font-size: 12px; margin-left: .3rem; }
    .pnac-chip { display: inline-flex; padding: .2rem .6rem; border-radius: 999px; margin: 3px; font-size: 12px; }
    .pnac-chip-on { background: #dcfce7; color: #166534; }
    .pnac-chip-off { background: #f3f4f6; color: #6b7280; }
    .pnac-table-wrap { padding: 1rem; overflow-x: auto; }
    .pnac-qa { margin: 1rem; border: 1px solid #eef2f7; border-radius: 10px; padding: .8rem; }
    .pnac-green { color: #187a4c; }
    @media (max-width: 992px) { .pnac-detail-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 576px) { .pnac-detail-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@php
    if (!function_exists('pnacValue')) {
        function pnacValue($value) { return filled($value) ? e($value) : '—'; }
    }
    if (!function_exists('pnacStatusClass')) {
        function pnacStatusClass($value) {
            if (in_array($value, ['Approved', 'Accredited'])) return 'badge-success';
            if ($value === 'Pending') return 'badge-warning';
            if (in_array($value, ['Not Approved', 'Not Accredited'])) return 'badge-danger';
            if ($value === 'New Application') return 'badge-info';
            if ($value === 'Renewal Application') return 'badge-secondary';
            return 'badge-secondary';
        }
    }
    $lab = $labApplication ?? null;
    $has = fn($v) => filled($v);
    $nonEmpty = function(array $items) use ($has) {
        return array_filter($items, fn($v) => $has($v));
    };
    $split = function($value) {
        if (!filled($value)) return [];
        $raw = trim((string)$value);
        $json = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($json)) return array_values(array_filter(array_map('trim', $json)));
        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw))));
    };
    $buildRows = function(array $cols) use ($split) {
        $lists = []; $max = 0;
        foreach ($cols as $col) { $arr = $split($col); $lists[] = $arr; $max = max($max, count($arr)); }
        if ($max === 0) {
            $single = array_map(fn($c) => filled($c) ? (string)$c : '', $cols);
            return count(array_filter($single, fn($v) => trim($v) !== '')) ? [$single] : [];
        }
        $rows = [];
        for ($i = 0; $i < $max; $i++) { $r = []; foreach ($lists as $items) $r[] = $items[$i] ?? ''; $rows[] = $r; }
        return $rows;
    };
    $calibRows = $lab ? $buildRows([$lab->scop_calib_measurement, $lab->scop_calib_range, $lab->scop_calib_expanded, $lab->scop_calib_technique]) : [];
    $testRows = $lab ? $buildRows([$lab->scop_materials, $lab->scop_types, $lab->scop_range, $lab->scop_detection, $lab->scop_uncertainty, $lab->scop_standard, $lab->scop_description, $lab->scop_working, $lab->scop_limit]) : [];

    // Dynamic schema helpers
    $formSchema = isset($form) && $form->form_schema
        ? (is_array($form->form_schema)
            ? $form->form_schema
            : json_decode($form->form_schema, true))
        : null;

    $getSectionTitle = function (int $sectionIndex, string $defaultTitle) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['title'] ?? $defaultTitle;
    };

    $getFieldLabel = function (int $sectionIndex, int $fieldIndex, string $defaultLabel) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['fields'][$fieldIndex]['label'] ?? $defaultLabel;
    };

    $findSectionIndex = function(array $keywords, int $defaultIndex) use ($formSchema) {
        if (!$formSchema || !isset($formSchema['sections'])) {
            return $defaultIndex;
        }
        foreach ($formSchema['sections'] as $index => $sec) {
            if (isset($sec['title'])) {
                foreach ($keywords as $keyword) {
                    if (stripos($sec['title'], $keyword) !== false) {
                        return $index;
                    }
                }
            }
        }
        return $defaultIndex;
    };

    $basicInfoIndex = $findSectionIndex(['basic', 'laboratory information'], 0);
    $aboutYourselfIndex = $findSectionIndex(['about yourself', 'about yourselves'], 1);
    $aboutStaffIndex = $findSectionIndex(['about your staff', 'staff information'], 2);
    $calibScopeIndex = $findSectionIndex(['scope of application - calibration', 'calibration scope'], 3);
    $testingScopeIndex = $findSectionIndex(['scope of application - testing', 'testing scope'], 4);
    $personnelScopeIndex = $findSectionIndex(['personnel certification', 'personnel scope'], 3);
    $pcbScopeIndex = $findSectionIndex(['product certification', 'pcb'], 3);
    $ptpScopeIndex = $findSectionIndex(['proficiency testing provider', 'ptp'], 3);
    $calibFacilityIndex = $findSectionIndex(['calibration facility', 'facility form'], 5);
    $otherApprovalsIndex = $findSectionIndex(['other approvals'], 6);
    $declarationIndex = $findSectionIndex(['declaration'], 7);
@endphp

<div class="content-wrapper pnac-show-page">
    <div class="content-header"><div class="container-fluid"><h3 class="pnac-green mb-2">Application For Laboratory Accreditation ISO/IEC 17025</h3></div></div>
    <section class="content"><div class="container-fluid">

        <div class="pnac-summary-card card">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-wrap">
                    <div>
                        <h4 class="mb-1">{{ pnacValue($application->cab_name) }}</h4>
                        <small class="text-muted">Reference: {{ pnacValue($application->reference_no) }}</small>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <span class="badge {{ pnacStatusClass($application->category) }} pnac-badge">{{ pnacValue($application->category) }}</span>
                        <span class="badge {{ pnacStatusClass($application->application) }} pnac-badge">{{ pnacValue($application->application) }}</span>
                        <span class="badge {{ pnacStatusClass($application->status) }} pnac-badge">{{ pnacValue($application->status) }}</span>
                        <span class="badge {{ pnacStatusClass($application->accreditation_status) }} pnac-badge">{{ pnacValue($application->accreditation_status) }}</span>
                    </div>
                </div>
                <div class="pnac-detail-grid pt-3 px-0 pb-0">
                    <div class="pnac-detail-item"><span class="pnac-detail-label">Date Applied</span><div class="pnac-detail-value">{{ optional($application->created_at)->format('d M Y, h:i A') ?: '—' }}</div></div>
                    <div class="pnac-detail-item"><span class="pnac-detail-label">Last Updated</span><div class="pnac-detail-value">{{ optional($application->updated_at)->format('d M Y, h:i A') ?: '—' }}</div></div>
                    <div class="pnac-detail-item"><span class="pnac-detail-label">Category</span><div class="pnac-detail-value">{{ pnacValue($category ?? $application->category) }}</div></div>
                </div>
            </div>
        </div>

        <div class="pnac-summary-card card">
            <div class="pnac-action-toolbar">
                @if((@$application->status !== 'Approved' && auth()->user()->role_id == 'DG') || auth()->user()->role_id == 'superadmin')
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#ApprovedStatusModal">Approved Status</button>
                @endif
                @can('assign file button')<a href="{{ route('application.transfer.file', $application->id) }}" class="btn btn-primary btn-sm">Assign File</a>@endcan
                <button class="btn btn-outline-success btn-sm" data-toggle="modal" data-target="#commentModal">Comments</button>
                <button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#messageModal">Message To CABs</button>
                <button class="btn btn-outline-secondary btn-sm" data-toggle="modal" data-target="#viewMessageModal">View Message</button>
                <button class="btn btn-info btn-sm" onclick="downloadAllCards()">Download PDF</button>
                @can('client satisfication button')<a href="{{ route('client-satisfication.index', $application->id) }}" class="btn btn-warning btn-sm">Client Satisfaction</a>@endcan
                @can('assessment plan button')<a href="{{ route('assessment.create', $application->id) }}" class="btn btn-success btn-sm">Assessment Plan</a>@endcan
                @can('assessment button')<a href="{{ route('assessment.index' , $application->id) }}" class="btn btn-success btn-sm">Assessment</a>@endcan
                @can('invoice button')<button class="btn btn-dark btn-sm" data-toggle="modal" data-target="#createInvoiceModal">Invoice</button>@endcan
            </div>
        </div>

        <div id="printRoot">
            @if($customDetails && in_array($category, ['Halal Certification Bodies', 'Inspection Bodies', 'Medical Laboratories', 'Certification Bodies'], true))
                @include('admin.application.certification.partials.custom_schemes_detail')
            @else
                @if(!$formSchema || $findSectionIndex(['basic', 'laboratory information'], -1) !== -1)
                <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($basicInfoIndex, 'Basic Application / Laboratory Information') }}</h5><small>Common application details</small></div>
                @php 
                    $basicLabelEmail = $getFieldLabel($basicInfoIndex, 4, 'Email');
                    $basicLabelWebsite = $getFieldLabel($basicInfoIndex, 6, 'Website');
                    $basic = $nonEmpty([
                        $getFieldLabel($basicInfoIndex, 0, 'Accreditation Scheme') => $application->scheme,
                        $getFieldLabel($basicInfoIndex, 1, 'CAB Name') => $application->cab_name,
                        $getFieldLabel($basicInfoIndex, 2, 'Address of Laboratory') => $application->address,
                        $getFieldLabel($basicInfoIndex, 3, 'Telephone') => $application->telephone,
                        $basicLabelEmail => $application->email,
                        $getFieldLabel($basicInfoIndex, 5, 'NTN/FTN') => $application->ntn_ftn,
                        $basicLabelWebsite => $application->website,
                        $getFieldLabel($basicInfoIndex, 7, 'City') => $application->city,
                        $getFieldLabel($basicInfoIndex, 8, 'Country') => $application->country,
                        $getFieldLabel($basicInfoIndex, 9, 'Postal Code') => $application->postal_code,
                        'Reference No' => $application->reference_no
                    ]); 
                @endphp
                @if(count($basic))
                    <div class="pnac-detail-grid">@foreach($basic as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">@if($label===$basicLabelEmail)<a href="mailto:{{ $value }}">{{ $value }}</a>@elseif($label===$basicLabelWebsite)<a href="{{ str_starts_with($value, 'http') ? $value : ('https://' . $value) }}" target="_blank">{{ $value }}</a>@else{{ pnacValue($value) }}@endif</div></div>@endforeach</div>
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['about yourself', 'about yourselves'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($aboutYourselfIndex, 'Step 1: About Yourselves') }}</h5><small>Applicant, parent organization, ownership and activities</small></div>
                @if($lab)
                    @php
                        $step1 = $nonEmpty([
                            $getFieldLabel($aboutYourselfIndex, 0, 'Title') => $lab->selves_title,
                            $getFieldLabel($aboutYourselfIndex, 1, 'Name') => $lab->selves_name,
                            $getFieldLabel($aboutYourselfIndex, 2, 'Position') => $lab->selves_position,
                            $getFieldLabel($aboutYourselfIndex, 3, 'Parent') => $lab->selves_parent,
                            $getFieldLabel($aboutYourselfIndex, 4, 'Parent Organization') => $lab->selves_parent_organization,
                            $getFieldLabel($aboutYourselfIndex, 5, 'Relationship') => $lab->selves_relationship,
                            $getFieldLabel($aboutYourselfIndex, 6, 'With Parent') => $lab->selves_with_parent,
                            $getFieldLabel($aboutYourselfIndex, 7, 'Address') => $lab->selves_address,
                            $getFieldLabel($aboutYourselfIndex, 8, 'Postcode') => $lab->selves_postcode,
                            $getFieldLabel($aboutYourselfIndex, 9, 'Tel') => $lab->selves_tel,
                            $getFieldLabel($aboutYourselfIndex, 10, 'Fax') => $lab->selves_fax,
                            $getFieldLabel($aboutYourselfIndex, 11, 'Other Describe') => $lab->selves_other_describe,
                            $getFieldLabel($aboutYourselfIndex, 12, 'Activities') => $lab->selves_activities,
                            $getFieldLabel($aboutYourselfIndex, 13, 'Own Organisation') => $lab->selves_own_organisation,
                            $getFieldLabel($aboutYourselfIndex, 14, 'Other Organisation') => $lab->selves_other_organisation,
                            $getFieldLabel($aboutYourselfIndex, 15, 'Name Seven') => $lab->selves_name_seven,
                            $getFieldLabel($aboutYourselfIndex, 16, 'Organisation Any') => $lab->selves_organisation_any,
                            $getFieldLabel($aboutYourselfIndex, 17, 'Address Seven') => $lab->selves_address_seven,
                            $getFieldLabel($aboutYourselfIndex, 18, 'Postcode Seven') => $lab->selves_postcode_seven,
                            $getFieldLabel($aboutYourselfIndex, 19, 'Tel Seven') => $lab->selves_tel_seven,
                            $getFieldLabel($aboutYourselfIndex, 20, 'Fax Seven') => $lab->selves_fax_seven,
                            $getFieldLabel($aboutYourselfIndex, 21, 'Email Seven') => $lab->selves_email_seven
                        ]);
                    @endphp
                    @if(count($step1))
                        <div class="pnac-detail-grid">@foreach($step1 as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>
                        <div class="px-3 pb-3"><span class="pnac-chip {{ $has($lab->selves_individual) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Individual</span><span class="pnac-chip {{ $has($lab->selves_public) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Public</span><span class="pnac-chip {{ $has($lab->selves_private) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Private</span><span class="pnac-chip {{ $has($lab->selves_learned) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Learned</span><span class="pnac-chip {{ $has($lab->selves_industry) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Industry</span><span class="pnac-chip {{ $has($lab->selves_academic) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Academic</span></div>
                    @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['about your staff', 'staff information'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($aboutStaffIndex, 'Step 2: About Your Staff') }}</h5><small>Technical and quality staff details</small></div>
                @if($lab)
                    @php 
                        $step2 = $nonEmpty([
                            $getFieldLabel($aboutStaffIndex, 0, 'Staff Name') => $lab->staff_name,
                            $getFieldLabel($aboutStaffIndex, 1, 'Qualifications') => $lab->staff_qualifications,
                            $getFieldLabel($aboutStaffIndex, 2, 'Relevant Training') => $lab->staff_relevant,
                            $getFieldLabel($aboutStaffIndex, 3, 'Experience') => $lab->staff_experience,
                            $getFieldLabel($aboutStaffIndex, 4, 'Quality Manager Name') => $lab->staff_quality_name,
                            $getFieldLabel($aboutStaffIndex, 5, 'Quality Manager Qualifications') => $lab->staff_quality_qualifications,
                            $getFieldLabel($aboutStaffIndex, 6, 'Quality Manager Relevant') => $lab->staff_quality_relevant,
                            $getFieldLabel($aboutStaffIndex, 7, 'Quality Manager Experience') => $lab->staff_quality_experience,
                            $getFieldLabel($aboutStaffIndex, 8, 'Measured') => $lab->staff_measured,
                            $getFieldLabel($aboutStaffIndex, 9, 'Range') => $lab->staff_range,
                            $getFieldLabel($aboutStaffIndex, 10, 'Expanded') => $lab->staff_expanded,
                            $getFieldLabel($aboutStaffIndex, 11, 'Technique') => $lab->staff_technique
                        ]); 
                    @endphp
                    @if(count($step2))<div class="pnac-detail-grid">@foreach($step2 as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>@else<div class="pnac-empty-state">No staff information has been provided.</div>@endif
                @else <div class="pnac-empty-state">No staff information has been provided.</div> @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['scope of application - calibration', 'calibration scope'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 3: Scope of Application - Calibration</h5><small>Calibration scope entries</small></div>
                @if((isset($scopes['calibration']) && count($scopes['calibration'])) || count($calibRows))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>S#</th>
                                    <th>Field of Measurement</th>
                                    <th>Range</th>
                                    <th>Expanded Uncertainty</th>
                                    <th>Technique / Equipment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($scopes['calibration']) && count($scopes['calibration']))
                                    @foreach($scopes['calibration'] as $i => $r)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ pnacValue($r->measurement) }}</td>
                                            <td>{{ pnacValue($r->range) }}</td>
                                            <td>{{ pnacValue($r->expanded) }}</td>
                                            <td>{{ pnacValue($r->technique) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    @foreach($calibRows as $i => $r)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ pnacValue($r[0] ?? null) }}</td>
                                            <td>{{ pnacValue($r[1] ?? null) }}</td>
                                            <td>{{ pnacValue($r[2] ?? null) }}</td>
                                            <td>{{ pnacValue($r[3] ?? null) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="pnac-empty-state">No data has been provided for this section.</div>
                @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['scope of application - testing', 'testing scope'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($testingScopeIndex, 'Step 4: Scope of Application - Testing') }}</h5><small>Testing scope entries</small></div>
                @if((isset($scopes['testing']) && count($scopes['testing'])) || count($testRows))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>S#</th>
                                    <th>Materials / Products Tested</th>
                                    <th>Types of Test</th>
                                    <th>Range</th>
                                    <th>Minimum Detection Limit</th>
                                    <th>Uncertainty</th>
                                    <th>Standard / Techniques</th>
                                    <th>Equipment Description</th>
                                    <th>Working Range</th>
                                    <th>Limit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($scopes['testing']) && count($scopes['testing']))
                                    @foreach($scopes['testing'] as $i => $r)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ pnacValue($r->materials) }}</td>
                                            <td>{{ pnacValue($r->mechanical) }}</td>
                                            <td>{{ pnacValue($r->property_measured) }}</td>
                                            <td>—</td>
                                            <td>—</td>
                                            <td>{{ pnacValue($r->standard) }}</td>
                                            <td>—</td>
                                            <td>—</td>
                                            <td>—</td>
                                        </tr>
                                    @endforeach
                                @else
                                    @foreach($testRows as $i => $r)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ pnacValue($r[0] ?? null) }}</td>
                                            <td>{{ pnacValue($r[1] ?? null) }}</td>
                                            <td>{{ pnacValue($r[2] ?? null) }}</td>
                                            <td>{{ pnacValue($r[3] ?? null) }}</td>
                                            <td>{{ pnacValue($r[4] ?? null) }}</td>
                                            <td>{{ pnacValue($r[5] ?? null) }}</td>
                                            <td>{{ pnacValue($r[6] ?? null) }}</td>
                                            <td>{{ pnacValue($r[7] ?? null) }}</td>
                                            <td>{{ pnacValue($r[8] ?? null) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="pnac-empty-state">No testing scope has been provided.</div>
                @endif
            </div>
            @endif

            @if($formSchema && $findSectionIndex(['personnel certification', 'personnel scope'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($personnelScopeIndex, 'Scope of Personnel Certification – Categories') }}</h5><small>Personnel scope entries</small></div>
                @if(isset($scopes['personnel']) && count($scopes['personnel']))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>S#</th>
                                    <th>{{ $getFieldLabel($personnelScopeIndex, 0, 'Technical Cluster / Categories') }}</th>
                                    <th>{{ $getFieldLabel($personnelScopeIndex, 1, 'Description of scope / IAF code') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($scopes['personnel'] as $i => $r)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ pnacValue($r->technical_cluster) }}</td>
                                        <td>{{ pnacValue($r->description_iaf) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="pnac-empty-state">No scope of personnel certification has been provided.</div>
                @endif
            </div>
            @endif

            @if($formSchema && $findSectionIndex(['product certification', 'pcb'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($pcbScopeIndex, 'Scope of Product Certification Body (PCB)') }}</h5><small>Product scope entries</small></div>
                @if(isset($scopes['product']) && count($scopes['product']))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>S#</th>
                                    <th>{{ $getFieldLabel($pcbScopeIndex, 0, 'Product Category / Product Description') }}</th>
                                    <th>{{ $getFieldLabel($pcbScopeIndex, 1, 'Standard / Specifications') }}</th>
                                    <th>{{ $getFieldLabel($pcbScopeIndex, 2, 'Countries of export / destination') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($scopes['product'] as $i => $r)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ pnacValue($r->product) }}</td>
                                        <td>{{ pnacValue($r->standard) }}</td>
                                        <td>{{ pnacValue($r->countries) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="pnac-empty-state">No scope of product certification has been provided.</div>
                @endif
            </div>
            @endif

            @if($formSchema && $findSectionIndex(['proficiency testing provider', 'ptp'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($ptpScopeIndex, 'Scope of Proficiency Testing Provider') }}</h5><small>Proficiency scope entries</small></div>
                @if(isset($scopes['proficiency']) && count($scopes['proficiency']))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>S#</th>
                                    <th>{{ $getFieldLabel($ptpScopeIndex, 0, 'Item / Material / Matrix / Product') }}</th>
                                    <th>{{ $getFieldLabel($ptpScopeIndex, 1, 'Scheme / Test / Property / Characteristic') }}</th>
                                    <th>{{ $getFieldLabel($ptpScopeIndex, 2, 'Protocol / Procedure / Technique') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($scopes['proficiency'] as $i => $r)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ pnacValue($r->item_material_matrix_product) }}</td>
                                        <td>{{ pnacValue($r->scheme_test_properties) }}</td>
                                        <td>{{ pnacValue($r->protocol_procedure_technique) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="pnac-empty-state">No scope of proficiency testing provider has been provided.</div>
                @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['calibration facility', 'facility form'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header">
                    <h5>{{ $getSectionTitle($calibFacilityIndex, 'Step 5: Calibration Facility Form') }}</h5>
                    <small>Facility compliance questions and comments</small>
                </div>
                @if($lab)
                    @php
                        // Each item: [question label, yes/no field, comment field]
                        $calibQuestions = [
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 0, 'Does the laboratory have a fully documented calibration program for all measuring and test equipment used in or affecting test/calibration results?'),
                                'answer'  => $lab->calibration_fully ?? null,
                                'comment' => $lab->calibration_fully_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 1, 'Are calibration records maintained for measuring equipment, including relevant instrumentation?'),
                                'answer'  => $lab->calibration_record ?? null,
                                'comment' => $lab->calibration_record_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 2, 'Are facilities adequate to control environment conditions and prevent contamination?'),
                                'answer'  => $lab->calibration_adequate ?? null,
                                'comment' => $lab->calibration_adequate_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 3, 'Are documented procedures in place for all calibration activities?'),
                                'answer'  => $lab->calibration_procedures ?? null,
                                'comment' => $lab->calibration_procedures_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 4, 'Does the laboratory have internal traceability of measurements to national/international standards?'),
                                'answer'  => $lab->calibration_internal ?? null,
                                'comment' => $lab->calibration_internal_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 5, 'Is traceability through PNAC accredited calibration laboratory?'),
                                'answer'  => $lab->calibration_pnac ?? null,
                                'comment' => $lab->calibration_pnac_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 6, 'Traceability through other accreditation bodies / National Metrology Institute?'),
                                'answer'  => null,
                                'comment' => $lab->calibration_other_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 7, 'Does the laboratory participate in PT / ILC schemes?'),
                                'answer'  => null,
                                'comment' => $lab->calibration_lab_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 8, 'Does the laboratory consider itself in compliance with ISO/IEC 17025?'),
                                'answer'  => $lab->calibration_compliance ?? null,
                                'comment' => $lab->calibration_compliance_comment ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 9, 'Areas of non-compliance noted'),
                                'answer'  => null,
                                'comment' => $lab->calibration_non_compliance ?? null,
                            ],
                            [
                                'q'       => $getFieldLabel($calibFacilityIndex, 10, 'Rectification / target date'),
                                'answer'  => null,
                                'comment' => $lab->calibration_rectified ?? null,
                            ],
                        ];

                        $hasAnyCalibData = collect($calibQuestions)->contains(
                            fn($item) => filled($item['answer']) || filled($item['comment'])
                        );
                    @endphp

                    @if($hasAnyCalibData)
                        <div class="p-3">
                            @foreach($calibQuestions as $item)
                                @if(filled($item['answer']) || filled($item['comment']))
                                <div class="pnac-qa mb-2" style="border:1px solid #e5e7eb; border-radius:10px; padding:.85rem 1rem; background:#fafbfc;">
                                    {{-- Question + Yes/No badge --}}
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                                        <strong class="text-dark" style="flex:1; font-size:13.5px;">{{ $item['q'] }}</strong>
                                        @if(filled($item['answer']))
                                            @php
                                                $ans = strtolower(trim((string)$item['answer']));
                                                $isYes = in_array($ans, ['yes','1','true','selected']);
                                            @endphp
                                            <span class="badge {{ $isYes ? 'badge-success' : 'badge-danger' }}"
                                                  style="font-size:12px; padding:.35em .7em; white-space:nowrap; align-self:flex-start;">
                                                {{ $isYes ? 'Yes' : 'No' }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Comment / description --}}
                                    @if(filled($item['comment']))
                                        <div class="mt-2 pt-2" style="border-top:1px dashed #e5e7eb;">
                                            <small class="text-muted d-block mb-1" style="font-size:11px; text-transform:uppercase; letter-spacing:.04em;">Comment / Description</small>
                                            <div class="text-secondary" style="font-size:13px; line-height:1.6;">
                                                {!! strip_tags($item['comment'], '<p><br><b><strong><em><ul><li><ol>') !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="pnac-empty-state">No calibration facility data has been provided for this section.</div>
                    @endif
                @else
                    <div class="pnac-empty-state">No lab application data found.</div>
                @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['other approvals'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($otherApprovalsIndex, 'Step 6: Other Approvals') }}</h5><small>Approvals and validity period</small></div>
                @if($lab && (filled($lab->approvals_name) || filled($lab->approvals_scope) || filled($lab->approvals_start_date) || filled($lab->approvals_end_date)))
                    <div class="pnac-table-wrap">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>{{ $getFieldLabel($otherApprovalsIndex, 0, 'Approval Body') }}</th>
                                    <th>{{ $getFieldLabel($otherApprovalsIndex, 1, 'Scope') }}</th>
                                    <th>{{ $getFieldLabel($otherApprovalsIndex, 2, 'Start Date') }}</th>
                                    <th>{{ $getFieldLabel($otherApprovalsIndex, 3, 'End Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ pnacValue($lab->approvals_name) }}</td>
                                    <td>{{ pnacValue($lab->approvals_scope) }}</td>
                                    <td>{{ $lab->approvals_start_date ? \Carbon\Carbon::parse($lab->approvals_start_date)->format('d M Y') : '—' }}</td>
                                    <td>{{ $lab->approvals_end_date ? \Carbon\Carbon::parse($lab->approvals_end_date)->format('d M Y') : '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>
            @endif

            @if(!$formSchema || $findSectionIndex(['declaration'], -1) !== -1)
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>{{ $getSectionTitle($declarationIndex, 'Step 7: Declaration') }}</h5><small>Declaration submission details</small></div>
                @if($lab)
                    @php 
                        $step7 = $nonEmpty([
                            $getFieldLabel($declarationIndex, 0, 'Calibration') => $lab->declaration_calibration,
                            $getFieldLabel($declarationIndex, 1, 'Testing') => $lab->declaration_testing,
                            $getFieldLabel($declarationIndex, 2, 'Extension') => $lab->declaration_extension,
                            $getFieldLabel($declarationIndex, 3, 'Laboratory') => $lab->declaration_laboratory,
                            $getFieldLabel($declarationIndex, 4, 'Test Lab') => $lab->declaration_test_lab,
                            $getFieldLabel($declarationIndex, 5, 'Signed By') => $lab->signed,
                            $getFieldLabel($declarationIndex, 6, 'Date') => $lab->date
                        ]); 
                    @endphp
                    @if(count($step7))<div class="pnac-detail-grid">@foreach($step7 as $label=>$value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>@else<div class="pnac-empty-state">No data has been provided for this section.</div>@endif
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>
            @endif
            @endif
        </div>
    </div></section>
</div>

@include('admin.application.certification.partials.show_modals')
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadAllCards() {
    const root = document.getElementById('printRoot');
    if (!root) return;
    html2pdf().from(root).set({
        margin: 0.4,
        filename: 'application-review.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).save();
}
</script>
@endsection
