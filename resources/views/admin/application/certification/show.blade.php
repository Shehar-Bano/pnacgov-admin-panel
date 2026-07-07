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
    function pnacValue($value) { return filled($value) ? e($value) : '—'; }
    function pnacStatusClass($value) {
        if (in_array($value, ['Approved', 'Accredited'])) return 'badge-success';
        if ($value === 'Pending') return 'badge-warning';
        if (in_array($value, ['Not Approved', 'Not Accredited'])) return 'badge-danger';
        if ($value === 'New Application') return 'badge-info';
        if ($value === 'Renewal Application') return 'badge-secondary';
        return 'badge-secondary';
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
            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Basic Application / Laboratory Information</h5><small>Common application details</small></div>
                @php $basic = $nonEmpty(['Accreditation Scheme' => $application->scheme, 'CAB Name' => $application->cab_name, 'Address of Laboratory' => $application->address, 'Telephone' => $application->telephone, 'Email' => $application->email, 'NTN/FTN' => $application->ntn_ftn, 'Website' => $application->website, 'City' => $application->city, 'Country' => $application->country, 'Postal Code' => $application->postal_code, 'Reference No' => $application->reference_no]); @endphp
                @if(count($basic))
                    <div class="pnac-detail-grid">@foreach($basic as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">@if($label==='Email')<a href="mailto:{{ $value }}">{{ $value }}</a>@elseif($label==='Website')<a href="{{ str_starts_with($value, 'http') ? $value : ('https://' . $value) }}" target="_blank">{{ $value }}</a>@else{{ pnacValue($value) }}@endif</div></div>@endforeach</div>
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 1: About Yourselves</h5><small>Applicant, parent organization, ownership and activities</small></div>
                @if($lab)
                    @php
                        $step1 = $nonEmpty([
                            'Title'=>$lab->selves_title,'Name'=>$lab->selves_name,'Position'=>$lab->selves_position,'Parent'=>$lab->selves_parent,'Parent Organization'=>$lab->selves_parent_organization,
                            'Relationship'=>$lab->selves_relationship,'With Parent'=>$lab->selves_with_parent,'Address'=>$lab->selves_address,'Postcode'=>$lab->selves_postcode,'Tel'=>$lab->selves_tel,'Fax'=>$lab->selves_fax,
                            'Other Describe'=>$lab->selves_other_describe,'Activities'=>$lab->selves_activities,'Own Organisation'=>$lab->selves_own_organisation,'Other Organisation'=>$lab->selves_other_organisation,
                            'Name Seven'=>$lab->selves_name_seven,'Organisation Any'=>$lab->selves_organisation_any,'Address Seven'=>$lab->selves_address_seven,'Postcode Seven'=>$lab->selves_postcode_seven,'Tel Seven'=>$lab->selves_tel_seven,'Fax Seven'=>$lab->selves_fax_seven,'Email Seven'=>$lab->selves_email_seven
                        ]);
                    @endphp
                    @if(count($step1))
                        <div class="pnac-detail-grid">@foreach($step1 as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>
                        <div class="px-3 pb-3"><span class="pnac-chip {{ $has($lab->selves_individual) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Individual</span><span class="pnac-chip {{ $has($lab->selves_public) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Public</span><span class="pnac-chip {{ $has($lab->selves_private) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Private</span><span class="pnac-chip {{ $has($lab->selves_learned) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Learned</span><span class="pnac-chip {{ $has($lab->selves_industry) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Industry</span><span class="pnac-chip {{ $has($lab->selves_academic) ? 'pnac-chip-on' : 'pnac-chip-off' }}">Academic</span></div>
                    @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 2: About Your Staff</h5><small>Technical and quality staff details</small></div>
                @if($lab)
                    @php $step2 = $nonEmpty(['Staff Name'=>$lab->staff_name,'Qualifications'=>$lab->staff_qualifications,'Relevant Training'=>$lab->staff_relevant,'Experience'=>$lab->staff_experience,'Quality Manager Name'=>$lab->staff_quality_name,'Quality Manager Qualifications'=>$lab->staff_quality_qualifications,'Quality Manager Relevant'=>$lab->staff_quality_relevant,'Quality Manager Experience'=>$lab->staff_quality_experience,'Measured'=>$lab->staff_measured,'Range'=>$lab->staff_range,'Expanded'=>$lab->staff_expanded,'Technique'=>$lab->staff_technique]); @endphp
                    @if(count($step2))<div class="pnac-detail-grid">@foreach($step2 as $label => $value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>@else<div class="pnac-empty-state">No staff information has been provided.</div>@endif
                @else <div class="pnac-empty-state">No staff information has been provided.</div> @endif
            </div>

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

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 4: Scope of Application - Testing</h5><small>Testing scope entries</small></div>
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

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 5: Calibration Facility</h5><small>Facility and compliance questions</small></div>
                @if($lab)
                    @php $step5 = $nonEmpty(['Calibration Program Exists'=>$lab->calibration_fully,'Calibration Program Comment'=>$lab->calibration_fully_comment,'Records Maintained'=>$lab->calibration_record,'Records Comment'=>$lab->calibration_record_comment,'Adequate Facilities'=>$lab->calibration_adequate,'Facilities Comment'=>$lab->calibration_adequate_comment,'Documented Procedures'=>$lab->calibration_procedures,'Procedures Comment'=>$lab->calibration_procedures_comment,'Internal Traceability'=>$lab->calibration_internal,'Internal Traceability Comment'=>$lab->calibration_internal_comment,'PNAC Traceability'=>$lab->calibration_pnac,'PNAC Traceability Comment'=>$lab->calibration_pnac_comment,'Other Bodies Traceability'=>$lab->calibration_other_comment,'PT Participation'=>$lab->calibration_lab_comment,'Calibration Consider'=>$lab->calibration_consider,'ISO/IEC 17025 Compliance'=>$lab->calibration_compliance,'Rectified By Date'=>$lab->calibration_rectified]); @endphp
                    @if(count($step5)) @foreach($step5 as $label=>$value)<div class="pnac-qa"><div class="d-flex justify-content-between align-items-center flex-wrap"><strong>{{ $label }}</strong><span class="badge {{ in_array(strtolower(trim((string)$value)), ['yes','1','true','selected']) ? 'badge-success' : 'badge-secondary' }}">{{ pnacValue($value) }}</span></div></div>@endforeach @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 6: Other Approvals</h5><small>Approvals and validity period</small></div>
                @if($lab && (filled($lab->approvals_name) || filled($lab->approvals_scope) || filled($lab->approvals_start_date) || filled($lab->approvals_end_date)))
                    <div class="pnac-table-wrap"><table class="table table-bordered table-sm"><thead><tr><th>Approval Body</th><th>Scope</th><th>Start Date</th><th>End Date</th></tr></thead><tbody><tr><td>{{ pnacValue($lab->approvals_name) }}</td><td>{{ pnacValue($lab->approvals_scope) }}</td><td>{{ $lab->approvals_start_date ? \Carbon\Carbon::parse($lab->approvals_start_date)->format('d M Y') : '—' }}</td><td>{{ $lab->approvals_end_date ? \Carbon\Carbon::parse($lab->approvals_end_date)->format('d M Y') : '—' }}</td></tr></tbody></table></div>
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>

            <div class="pnac-section-card card">
                <div class="pnac-section-header"><h5>Step 7: Declaration</h5><small>Declaration submission details</small></div>
                @if($lab)
                    @php $step7 = $nonEmpty(['Calibration'=>$lab->declaration_calibration,'Testing'=>$lab->declaration_testing,'Extension'=>$lab->declaration_extension,'Laboratory'=>$lab->declaration_laboratory,'Test Lab'=>$lab->declaration_test_lab,'Signed By'=>$lab->signed,'Date'=>$lab->date]); @endphp
                    @if(count($step7))<div class="pnac-detail-grid">@foreach($step7 as $label=>$value)<div class="pnac-detail-item"><span class="pnac-detail-label">{{ $label }}</span><div class="pnac-detail-value">{{ pnacValue($value) }}</div></div>@endforeach</div>@else<div class="pnac-empty-state">No data has been provided for this section.</div>@endif
                @else <div class="pnac-empty-state">No data has been provided for this section.</div> @endif
            </div>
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
