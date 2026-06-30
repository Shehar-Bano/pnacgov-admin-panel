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
    $application = $application ?? $general;
    $lab = $labApplication ?? null;
    $employees = $data['employees'] ?? collect();
    $documents = $data['documents'] ?? collect();

    $displayValue = fn($value) => filled($value) ? e($value) : '—';
    $statusBadgeClass = function ($status) {
        if (in_array($status, ['Approved', 'Accredited'])) return 'badge-success';
        if ($status === 'Pending') return 'badge-warning';
        if (in_array($status, ['Not Approved', 'Not Accredited'])) return 'badge-danger';
        return 'badge-secondary';
    };
    $applicationBadgeClass = function ($type) {
        if ($type === 'New Application') return 'badge-primary';
        if ($type === 'Renewal Application') return 'badge-info';
        return 'badge-secondary';
    };
    $isSelected = function ($value) {
        $v = strtolower(trim((string) $value));
        return in_array($v, ['1','yes','selected','checked','true','on']);
    };
    $explodeField = function ($value) {
        if (!filled($value)) return [];
        $raw = trim((string)$value);
        if ($raw === '') return [];
        $json = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
            return array_values(array_filter(array_map(fn($v) => trim((string)$v), $json), fn($v) => $v !== ''));
        }
        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw)), fn($v) => $v !== ''));
    };
    $rowsFrom = function (array $fields) use ($explodeField) {
        $lists = [];
        $max = 0;
        foreach ($fields as $field) {
            $arr = $explodeField($field);
            $lists[] = $arr;
            $max = max($max, count($arr));
        }
        if ($max === 0) {
            $single = array_map(fn($v) => filled($v) ? (string)$v : '', $fields);
            return count(array_filter($single, fn($v) => trim($v) !== '')) ? [$single] : [];
        }
        $rows = [];
        for ($i=0; $i<$max; $i++) {
            $row = [];
            foreach ($lists as $items) $row[] = $items[$i] ?? '';
            $rows[] = $row;
        }
        return $rows;
    };
    $testingRows = $lab ? $rowsFrom([$lab->scop_materials, $lab->scop_types, $lab->scop_range, $lab->scop_detection, $lab->scop_uncertainty, $lab->scop_standard, $lab->scop_description]) : [];
    $calibrationRows = $lab ? $rowsFrom([$lab->scop_calib_measurement, $lab->scop_calib_range, $lab->scop_calib_expanded, $lab->scop_calib_technique]) : [];
@endphp

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid"><h1 class="summary-title">Application Review Dashboard</h1></div>
    </div>
    <section class="content pb-4">
        <div class="container-fluid">
            <div class="card review-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div><h4 class="mb-1">{{ $displayValue($application->cab_name) }}</h4><small class="text-muted">Reference: {{ $displayValue($application->reference_no ?? null) }}</small></div>
                        <div class="mt-2 mt-md-0">
                            <span class="badge {{ $statusBadgeClass($application->status ?? null) }}">{{ $displayValue($application->status ?? null) }}</span>
                            <span class="badge {{ $statusBadgeClass($application->accreditation_status ?? null) }}">{{ $displayValue($application->accreditation_status ?? null) }}</span>
                            <span class="badge badge-dark">{{ $displayValue($application->category ?? null) }}</span>
                            <span class="badge {{ $applicationBadgeClass($application->application ?? null) }}">{{ $displayValue($application->application ?? null) }}</span>
                        </div>
                    </div>
                    <div class="kv-grid mt-3">
                        <div class="kv-item"><small>Date Applied</small><div>{{ optional($application->created_at)->format('d M Y, h:i A') ?: '—' }}</div></div>
                        <div class="kv-item"><small>Last Updated</small><div>{{ optional($application->updated_at)->format('d M Y, h:i A') ?: '—' }}</div></div>
                        <div class="kv-item"><small>Assigned Role</small><div>{{ $displayValue($application->assigned_role ?? null) }}</div></div>
                    </div>
                </div>
            </div>

            <div class="card review-card mb-3">
                <div class="card-body action-bar d-flex flex-wrap gap-2">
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
                    @can('assessment button')<a href="{{ route('assessment.index', $application->id) }}" class="btn btn-success btn-sm">Assessment</a>@endcan
                    @can('invoice button')<button class="btn btn-dark btn-sm" data-toggle="modal" data-target="#createInvoiceModal">Invoice</button>@endcan
                </div>
            </div>

            <div id="printRoot">
                <div class="card review-card mb-3" id="generalCard"><div class="card-header"><h5 class="mb-0">Section 1: CAB Basic Details</h5></div>
                    <div class="card-body kv-grid">
                        <div class="kv-item"><small>Scheme</small><div>{{ $displayValue($application->scheme ?? null) }}</div></div>
                        <div class="kv-item"><small>CAB Name</small><div>{{ $displayValue($application->cab_name ?? null) }}</div></div>
                        <div class="kv-item"><small>Address</small><div>{{ $displayValue($application->address ?? ($lab->address_laboratory ?? null)) }}</div></div>
                        <div class="kv-item"><small>Telephone</small><div>{{ $displayValue($application->telephone ?? ($lab->tel ?? null)) }}</div></div>
                        <div class="kv-item"><small>Email</small><div>@if(filled($application->email ?? $lab->person_email ?? null))<a href="mailto:{{ $application->email ?? $lab->person_email }}">{{ $application->email ?? $lab->person_email }}</a>@else — @endif</div></div>
                        <div class="kv-item"><small>NTN/FTN</small><div>{{ $displayValue($application->ntn_ftn ?? ($lab->ntn_ftn ?? null)) }}</div></div>
                        <div class="kv-item"><small>Website</small><div>@if(filled($application->website ?? $lab->website ?? null))<a target="_blank" href="{{ str_starts_with(($application->website ?? $lab->website), 'http') ? ($application->website ?? $lab->website) : ('https://' . ($application->website ?? $lab->website)) }}">{{ $application->website ?? $lab->website }}</a>@else — @endif</div></div>
                        <div class="kv-item"><small>City</small><div>{{ $displayValue($application->city ?? ($lab->city ?? null)) }}</div></div>
                        <div class="kv-item"><small>Country</small><div>{{ $displayValue($application->country ?? ($lab->country ?? null)) }}</div></div>
                        <div class="kv-item"><small>Postal Code</small><div>{{ $displayValue($application->postal_code ?? ($lab->postcode ?? null)) }}</div></div>
                        <div class="kv-item"><small>Reference No</small><div>{{ $displayValue($application->reference_no ?? null) }}</div></div>
                        <div class="kv-item"><small>Assigned Role</small><div>{{ $displayValue($application->assigned_role ?? null) }}</div></div>
                        <div class="kv-item"><small>User ID</small><div>{{ $displayValue($application->user_id ?? null) }}</div></div>
                    </div>
                </div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 2: Contact / Authorized Person</h5></div><div class="card-body">
                    @if($lab)
                        <div class="kv-grid">
                            <div class="kv-item"><small>Contact Name</small><div>{{ $displayValue($lab->contact_name ?? null) }}</div></div>
                            <div class="kv-item"><small>Designation</small><div>{{ $displayValue($lab->designation ?? null) }}</div></div>
                            <div class="kv-item"><small>Person Address</small><div>{{ $displayValue($lab->person_address ?? null) }}</div></div>
                            <div class="kv-item"><small>Person Postcode</small><div>{{ $displayValue($lab->person_postcode ?? null) }}</div></div>
                            <div class="kv-item"><small>Person Telephone</small><div>{{ $displayValue($lab->person_tel ?? null) }}</div></div>
                            <div class="kv-item"><small>Person Fax</small><div>{{ $displayValue($lab->person_fax ?? null) }}</div></div>
                            <div class="kv-item"><small>Person Email</small><div>@if(filled($lab->person_email))<a href="mailto:{{ $lab->person_email }}">{{ $lab->person_email }}</a>@else — @endif</div></div>
                        </div>
                    @else <div class="empty-state">No contact person details provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 3: Application Scope Checklist</h5></div><div class="card-body">
                    @if($lab)
                        @foreach(['chack_calibration'=>'Calibration','chack_laboratory'=>'Laboratory','chack_extension'=>'Extension','chack_permanent'=>'Permanent','chack_mobile'=>'Mobile','chack_renewal'=>'Renewal','chack_quality'=>'Quality','chack_participation'=>'Participation','chack_plan'=>'Plan','chack_agreement'=>'Agreement','chack_filled'=>'Filled','chack_staff'=>'Staff','chack_applicant'=>'Applicant'] as $field => $label)
                            <span class="chip {{ $isSelected($lab->{$field} ?? null) ? 'chip-on' : 'chip-off' }}">{{ $label }}: {{ $isSelected($lab->{$field} ?? null) ? 'Selected' : 'Not Selected' }}</span>
                        @endforeach
                    @else <div class="empty-state">No checklist data provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 4: About / Organisation Ownership</h5></div><div class="card-body">
                    @if($lab)
                        <div class="kv-grid">
                        @foreach([
                            'about',
                            'selves_title',
                            'selves_name',
                            'selves_position',
                            'selves_parent',
                            'selves_parent_organization',
                            'selves_relationship',
                            'selves_with_parent',
                            'selves_address',
                            'selves_postcode',
                            'selves_tel',
                            'selves_fax',
                            'selves_individual',
                            'selves_public',
                            'selves_private',
                            'selves_learned',
                            'selves_industry',
                            'selves_academic',
                            'selves_other_describe',
                            'selves_activities',
                            'selves_own_organisation',
                            'selves_other_organisation'
                        ] as $field)
                            <div class="kv-item"><small>{{ ucwords(str_replace('_',' ', $field)) }}</small><div>{{ $displayValue($lab->{$field} ?? null) }}</div></div>
                        @endforeach
                        </div>
                    @else <div class="empty-state">No organisation ownership details provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3" id="employeeCard"><div class="card-header"><h5 class="mb-0">Section 5: Staff / Technical Personnel</h5></div><div class="card-body">
                    @if($lab && (filled($lab->staff_name) || filled($lab->staff_quality_name)))
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Name</th><th>Qualifications</th><th>Relevant Training</th><th>Experience</th></tr></thead><tbody>
                            <tr><td>{{ $displayValue($lab->staff_name) }}</td><td>{{ $displayValue($lab->staff_qualifications) }}</td><td>{{ $displayValue($lab->staff_relevant) }}</td><td>{{ $displayValue($lab->staff_experience) }}</td></tr>
                            <tr><td>{{ $displayValue($lab->staff_quality_name) }}</td><td>{{ $displayValue($lab->staff_quality_qualifications) }}</td><td>{{ $displayValue($lab->staff_quality_relevant) }}</td><td>{{ $displayValue($lab->staff_quality_experience) }}</td></tr>
                        </tbody></table></div>
                    @else <div class="empty-state">No staff information provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 6: Testing Scope</h5></div><div class="card-body">
                    @if(count($testingRows))
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>S#</th><th>Materials / Products Tested</th><th>Testing Field / Type</th><th>Range</th><th>Detection Limit</th><th>Uncertainty</th><th>Standard / Method</th><th>Description</th></tr></thead><tbody>
                            @foreach($testingRows as $i => $row)
                            <tr><td>{{ $i + 1 }}</td><td>{{ $displayValue($row[0] ?? null) }}</td><td>{{ $displayValue($row[1] ?? null) }}</td><td>{{ $displayValue($row[2] ?? null) }}</td><td>{{ $displayValue($row[3] ?? null) }}</td><td>{{ $displayValue($row[4] ?? null) }}</td><td>{{ $displayValue($row[5] ?? null) }}</td><td>{{ $displayValue($row[6] ?? null) }}</td></tr>
                            @endforeach
                        </tbody></table></div>
                    @else <div class="empty-state">No testing scope provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 7: Calibration Scope</h5></div><div class="card-body">
                    @if(count($calibrationRows))
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>S#</th><th>Measurement / Instrument</th><th>Range</th><th>Expanded Uncertainty</th><th>Technique / Method</th></tr></thead><tbody>
                            @foreach($calibrationRows as $i => $row)
                            <tr><td>{{ $i + 1 }}</td><td>{{ $displayValue($row[0] ?? null) }}</td><td>{{ $displayValue($row[1] ?? null) }}</td><td>{{ $displayValue($row[2] ?? null) }}</td><td>{{ $displayValue($row[3] ?? null) }}</td></tr>
                            @endforeach
                        </tbody></table></div>
                    @else <div class="empty-state">No calibration scope provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 8: Calibration / Equipment / Compliance</h5></div><div class="card-body">
                    @if($lab)
                        @foreach([['Calibration program fully established','calibration_fully','calibration_fully_comment'],['Calibration records maintained','calibration_record','calibration_record_comment'],['Facilities adequate','calibration_adequate','calibration_adequate_comment'],['Documented procedures available','calibration_procedures','calibration_procedures_comment'],['Internal traceability','calibration_internal','calibration_internal_comment'],['PNAC traceability','calibration_pnac','calibration_pnac_comment'],['Other traceability comments',null,'calibration_other_comment'],['Lab/PT comments',null,'calibration_lab_comment'],['Considerations','calibration_consider',null],['Compliance','calibration_compliance',null],['Rectified','calibration_rectified',null]] as [$label, $answerField, $commentField])
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap"><strong>{{ $label }}</strong>@if($answerField)<span class="badge {{ $statusBadgeClass($lab->{$answerField} ?? null) }}">{{ $displayValue($lab->{$answerField} ?? null) }}</span>@endif</div>
                                @if($commentField && filled($lab->{$commentField} ?? null))<div class="text-muted mt-1">{{ $lab->{$commentField} }}</div>@endif
                            </div>
                        @endforeach
                    @else <div class="empty-state">No calibration/compliance details provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3"><div class="card-header"><h5 class="mb-0">Section 9: Approvals / Recognition</h5></div><div class="card-body">
                    @if($lab && (filled($lab->approvals_name) || filled($lab->approvals_scope) || filled($lab->approvals_start_date) || filled($lab->approvals_end_date)))
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Approval Body</th><th>Scope</th><th>Start Date</th><th>End Date</th></tr></thead><tbody><tr><td>{{ $displayValue($lab->approvals_name) }}</td><td>{{ $displayValue($lab->approvals_scope) }}</td><td>{{ $displayValue($lab->approvals_start_date) }}</td><td>{{ $displayValue($lab->approvals_end_date) }}</td></tr></tbody></table></div>
                    @else <div class="empty-state">No approvals/recognition details provided.</div> @endif
                </div></div>

                <div class="card review-card mb-3" id="declarationCard"><div class="card-header"><h5 class="mb-0">Section 10: Declaration</h5></div><div class="card-body kv-grid">
                    <div class="kv-item"><small>Declaration Calibration</small><div>{{ $displayValue($lab->declaration_calibration ?? null) }}</div></div>
                    <div class="kv-item"><small>Declaration Testing</small><div>{{ $displayValue($lab->declaration_testing ?? null) }}</div></div>
                    <div class="kv-item"><small>Declaration Extension</small><div>{{ $displayValue($lab->declaration_extension ?? null) }}</div></div>
                    <div class="kv-item"><small>Declaration Laboratory</small><div>{{ $displayValue($lab->declaration_laboratory ?? null) }}</div></div>
                    <div class="kv-item"><small>Declaration Test Lab</small><div>{{ $displayValue($lab->declaration_test_lab ?? null) }}</div></div>
                    <div class="kv-item"><small>Signed</small><div>{{ $displayValue($lab->signed ?? null) }}</div></div>
                    <div class="kv-item"><small>Date</small><div>{{ $displayValue($lab->date ?? null) }}</div></div>
                </div></div>

                <div class="card review-card mb-3" id="documentCard"><div class="card-header"><h5 class="mb-0">Section 11: Documents</h5></div><div class="card-body">
                    @if($documents->count())
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Name</th><th>Upload Date</th><th>Action</th></tr></thead><tbody>
                            @foreach($documents as $document)
                                <tr><td>{{ $displayValue($document->name ?? null) }}</td><td>{{ optional($document->created_at)->format('d M Y, h:i A') ?: '—' }}</td><td>@if(!empty($document->upload_doc))<a target="_blank" href="{{ asset('storage/' . $document->upload_doc) }}">View</a>@else — @endif</td></tr>
                            @endforeach
                        </tbody></table></div>
                    @else <div class="empty-state">No documents available for this application.</div> @endif
                </div></div>

                <div class="card review-card mb-4"><div class="card-header"><h5 class="mb-0">Section 12: Employment Record</h5></div><div class="card-body">
                    @if($employees->count())
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Employee Name</th><th>Designation</th><th>Telephone</th><th>Email</th></tr></thead><tbody>
                            @foreach($employees as $employee)
                                <tr><td>{{ $displayValue($employee->employee_name ?? null) }}</td><td>{{ $displayValue($employee->designation ?? null) }}</td><td>{{ $displayValue($employee->telephone ?? null) }}</td><td>{{ $displayValue($employee->email ?? null) }}</td></tr>
                            @endforeach
                        </tbody></table></div>
                    @else <div class="empty-state">No employment records available.</div> @endif
                </div></div>
            </div>
        </div>
    </section>
</div>

@include('admin.application.partials.show_modals')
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
