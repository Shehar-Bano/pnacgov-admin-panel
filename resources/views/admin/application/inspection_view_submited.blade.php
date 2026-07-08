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
        if (in_array($status, ['Approved', 'Accredited', 'Submitted', 'submited'])) return 'badge-success';
        if ($status === 'Pending') return 'badge-warning';
        if (in_array($status, ['Not Approved', 'Not Accredited', 'Draft'])) return 'badge-danger';
        return 'badge-secondary';
    };
    $applicationBadgeClass = function ($type) {
        if ($type === 'New Application') return 'badge-primary';
        if ($type === 'Renewal Application') return 'badge-info';
        return 'badge-secondary';
    };
    $yn = fn($v) => $v ? 'Yes' : 'No';

    // Dynamic label helpers from form_schema
    $getSectionTitle = function (int $sectionIndex, string $defaultTitle) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['title'] ?? $defaultTitle;
    };

    $getFieldLabel = function (int $sectionIndex, int $fieldIndex, string $defaultLabel) use ($formSchema) {
        return $formSchema['sections'][$sectionIndex]['fields'][$fieldIndex]['label'] ?? $defaultLabel;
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
                            <h4 class="mb-1">{{ $displayValue($org->inspection_body_name ?? $application->organization_name ?? null) }}</h4>
                            <small class="text-muted">Application No: {{ $displayValue($application->application_no) }}</small>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <span class="badge {{ $statusBadgeClass($application->status ?? null) }}">{{ $displayValue($application->status ?? null) }}</span>
                            <span class="badge badge-dark">Inspection Bodies</span>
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

                {{-- ── Section 0: Inspection Body Information ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle(0, 'Inspection Body Information') }}</h5></div>
                    <div class="card-body">
                        @if($org)
                            <div class="kv-grid">
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 0, 'Inspection Body') }}</small><div>{{ $displayValue($org->inspection_body_name) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 1, 'Address') }}</small><div>{{ $displayValue($org->address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 2, 'Postcode') }}</small><div>{{ $displayValue($org->postcode) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 3, 'Telephone') }}</small><div>{{ $displayValue($org->telephone) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 4, 'Fax') }}</small><div>{{ $displayValue($org->fax) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 5, 'Contact Name') }}</small><div>{{ $displayValue($org->contact_name) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 6, 'Designation') }}</small><div>{{ $displayValue($org->designation) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 7, 'Contact Email') }}</small><div>@if(filled($org->contact_email))<a href="mailto:{{ $org->contact_email }}">{{ $org->contact_email }}</a>@else — @endif</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 8, 'Contact Address') }}</small><div>{{ $displayValue($org->contact_address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 9, 'Contact Postcode') }}</small><div>{{ $displayValue($org->contact_postcode) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 10, 'Contact Tel') }}</small><div>{{ $displayValue($org->contact_tel) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 11, 'Contact Fax') }}</small><div>{{ $displayValue($org->contact_fax) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 12, 'NTN/FTN') }}</small><div>{{ $displayValue($org->ntn_ftn ?? null) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 13, 'Website') }}</small><div>@if(filled($org->website ?? null))<a href="{{ str_starts_with($org->website, 'http') ? $org->website : ('https://' . $org->website) }}" target="_blank">{{ $org->website }}</a>@else — @endif</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 14, 'City') }}</small><div>{{ $displayValue($org->city ?? null) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(0, 15, 'Country') }}</small><div>{{ $displayValue($org->country ?? null) }}</div></div>
                                <div class="kv-item"><small>New Accreditation</small><div>{{ $yn($org->new_accreditation) }}</div></div>
                                <div class="kv-item"><small>Extension of Scope</small><div>{{ $yn($org->extension_scope) }}</div></div>
                            </div>
                        @else
                            <div class="empty-state">No organization information has been submitted.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 1 & 2: Parent Organization & Invoicing Details ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">Parent Organization & Invoicing Address</h5></div>
                    <div class="card-body">
                        @if($org)
                            <div class="kv-grid">
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 0, 'Parent Organization') }}</small><div>{{ $displayValue($org->parent_organization) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 1, 'Relationship') }}</small><div>{{ $displayValue($org->relationship) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 2, 'Parent Address') }}</small><div>{{ $displayValue($org->parent_address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 3, 'Parent Postcode') }}</small><div>{{ $displayValue($org->parent_postcode) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 4, 'Parent Tel') }}</small><div>{{ $displayValue($org->parent_tel) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(1, 5, 'Parent Fax') }}</small><div>{{ $displayValue($org->parent_fax) }}</div></div>

                                <div class="kv-item"><small>{{ $getFieldLabel(2, 0, 'Invoice Recipient Organization') }}</small><div>{{ $displayValue($org->invoice_organization) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(2, 1, 'Invoice Address') }}</small><div>{{ $displayValue($org->invoice_address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(2, 2, 'Invoice Postcode') }}</small><div>{{ $displayValue($org->invoice_postcode) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(2, 3, 'Invoice Tel') }}</small><div>{{ $displayValue($org->invoice_tel) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(2, 4, 'Invoice Fax') }}</small><div>{{ $displayValue($org->invoice_fax) }}</div></div>
                            </div>
                        @else
                            <div class="empty-state">No parent organization or invoicing details provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 3, 4, 5 & 6: Establishment, Activity & Consultant ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">Establishment, Activity & Consultant Details</h5></div>
                    <div class="card-body">
                        @if($org)
                            <div class="kv-grid">
                                <div class="kv-item"><small>{{ $getFieldLabel(3, 0, 'Date of Establishment') }}</small><div>{{ $org->date_of_establishment ? \Carbon\Carbon::parse($org->date_of_establishment)->format('d M Y') : '—' }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(3, 1, 'Legal Status') }}</small><div>{{ $displayValue($org->legal_status) }}</div></div>

                                <div class="kv-item"><small>{{ $getFieldLabel(4, 0, 'Do you carry out work outside Pakistan?') }}</small><div>{{ $displayValue($org->outside_pakistan) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(4, 1, 'If yes, which countries?') }}</small><div>{{ $displayValue($org->countries_description) }}</div></div>

                                <div class="kv-item"><small>{{ $getFieldLabel(5, 0, 'Is Inspection the Main Activity?') }}</small><div>{{ $displayValue($org->inspection_main_activity) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(5, 1, 'If No, describe main activity') }}</small><div>{{ $displayValue($org->activity_description) }}</div></div>

                                <div class="kv-item"><small>{{ $getFieldLabel(6, 0, 'Consultant Name') }}</small><div>{{ $displayValue($org->consultant_name) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 1, 'Consultant Organization') }}</small><div>{{ $displayValue($org->consultant_organization) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 2, 'Consultant Address') }}</small><div>{{ $displayValue($org->consultant_address) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 3, 'Consultant Postcode') }}</small><div>{{ $displayValue($org->consultant_postcode) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 4, 'Consultant Tel') }}</small><div>{{ $displayValue($org->consultant_tel) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 5, 'Consultant Fax') }}</small><div>{{ $displayValue($org->consultant_fax) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(6, 6, 'Consultant Email') }}</small><div>@if(filled($org->consultant_email))<a href="mailto:{{ $org->consultant_email }}">{{ $org->consultant_email }}</a>@else — @endif</div></div>
                            </div>
                        @else
                            <div class="empty-state">No details provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 7, 8 & 9: Staff Details ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">Management Staff Details</h5></div>
                    <div class="card-body">
                        @if($staff->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Role</th>
                                            <th>Name</th>
                                            <th>Qualifications</th>
                                            <th>Experience</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($staff as $row)
                                            <tr>
                                                <td><strong>{{ $displayValue($row->role) }}</strong></td>
                                                <td>{{ $displayValue($row->name) }}</td>
                                                <td>{{ $displayValue($row->qualifications) }}</td>
                                                <td>{{ $displayValue($row->experience) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No management staff details have been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 10 & 11: Inspectors ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">Inspectors List</h5></div>
                    <div class="card-body">
                        <p class="mb-1"><strong>{{ $getSectionTitle(10, 'Permanent Inspectors') }}</strong></p>
                        @if($inspectors->count())
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ $getFieldLabel(10, 0, 'Name') }}</th>
                                            <th>{{ $getFieldLabel(10, 1, 'Qualification') }}</th>
                                            <th>{{ $getFieldLabel(10, 2, 'Inspection Field') }}</th>
                                            <th>{{ $getFieldLabel(10, 3, 'Experience') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($inspectors as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($row->name) }}</td>
                                                <td>{{ $displayValue($row->qualification) }}</td>
                                                <td>{{ $displayValue($row->inspection_field) }}</td>
                                                <td>{{ $displayValue($row->inspection_experience) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state mb-4">No permanent inspectors have been listed.</div>
                        @endif

                        <p class="mb-1"><strong>{{ $getSectionTitle(11, 'Freelance / Subcontracted Inspectors') }}</strong></p>
                        @if($freelanceInspectors->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ $getFieldLabel(11, 0, 'Name') }}</th>
                                            <th>{{ $getFieldLabel(11, 1, 'Qualification') }}</th>
                                            <th>{{ $getFieldLabel(11, 2, 'Inspection Field') }}</th>
                                            <th>{{ $getFieldLabel(11, 3, 'Experience') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($freelanceInspectors as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($row->name) }}</td>
                                                <td>{{ $displayValue($row->qualification) }}</td>
                                                <td>{{ $displayValue($row->inspection_field) }}</td>
                                                <td>{{ $displayValue($row->inspection_experience) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No freelance inspectors have been listed.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 12: Scope of Inspection ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle(12, 'Scope of Inspection') }}</h5></div>
                    <div class="card-body">
                        @if($scopes->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ $getFieldLabel(12, 0, 'Description of Inspection') }}</th>
                                            <th>{{ $getFieldLabel(12, 1, 'Type and Range') }}</th>
                                            <th>{{ $getFieldLabel(12, 2, 'Methods and Procedures') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($scopes as $i => $scope)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($scope->description_of_inspection) }}</td>
                                                <td>{{ $displayValue($scope->type_and_range) }}</td>
                                                <td>{{ $displayValue($scope->methods_and_procedures) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No scope has been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 13: Equipment ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">{{ $getSectionTitle(13, 'Equipment') }}</h5></div>
                    <div class="card-body">
                        @if($equipment->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ $getFieldLabel(13, 0, 'Equipment Name') }}</th>
                                            <th>{{ $getFieldLabel(13, 1, 'Calibration Organization') }}</th>
                                            <th>{{ $getFieldLabel(13, 2, 'Calibration Frequency') }}</th>
                                            <th>{{ $getFieldLabel(13, 3, 'Last Calibration Date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($equipment as $i => $eq)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($eq->equipment_name) }}</td>
                                                <td>{{ $displayValue($eq->calibration_organization) }}</td>
                                                <td>{{ $displayValue($eq->calibration_frequency) }}</td>
                                                <td>{{ $eq->last_calibration_date ? \Carbon\Carbon::parse($eq->last_calibration_date)->format('d M Y') : '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No equipment listed.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 14, 15 & 16: Declarations & Signatures ── --}}
                <div class="card review-card mb-4">
                    <div class="card-header"><h5 class="mb-0">Declarations & Signatures</h5></div>
                    <div class="card-body">
                        @if($declaration)
                            <p class="mb-1"><strong>{{ $getSectionTitle(14, 'Inspection Body Type Declaration') }}</strong></p>
                            <div class="kv-grid mb-4">
                                <div class="kv-item"><small>{{ $getFieldLabel(14, 0, 'Type A') }}</small><div>{{ $yn($declaration->type_a) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(14, 1, 'Type B') }}</small><div>{{ $yn($declaration->type_b) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(14, 2, 'Type C') }}</small><div>{{ $yn($declaration->type_c) }}</div></div>
                            </div>

                            <p class="mb-1"><strong>{{ $getSectionTitle(15, 'Declarations') }}</strong></p>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel(15, 0, 'Complies / intends to comply with ISO/IEC 17020') }}</strong>
                                    <span class="badge {{ $declaration->iso17020_compliance ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->iso17020_compliance) }}</span>
                                </div>
                            </div>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel(15, 1, 'Understands requirements and process of PNAC') }}</strong>
                                    <span class="badge {{ $declaration->assessment_understanding ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->assessment_understanding) }}</span>
                                </div>
                            </div>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel(15, 2, 'Agrees to comply with PNAC requirements') }}</strong>
                                    <span class="badge {{ $declaration->agreement_acceptance ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->agreement_acceptance) }}</span>
                                </div>
                            </div>
                            <div class="qa-row">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel(15, 3, 'Quality Manual attached') }}</strong>
                                    <span class="badge {{ $declaration->quality_manual_attached ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->quality_manual_attached) }}</span>
                                </div>
                            </div>
                            <div class="qa-row" style="margin-bottom: 2rem;">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ $getFieldLabel(15, 4, 'F-02/30 Document Review Checklist attached') }}</strong>
                                    <span class="badge {{ $declaration->document_review_attached ? 'badge-success' : 'badge-secondary' }}">{{ $yn($declaration->document_review_attached) }}</span>
                                </div>
                            </div>

                            <p class="mb-1"><strong>{{ $getSectionTitle(16, 'Applicant Fee & Signature') }}</strong></p>
                            <div class="kv-grid">
                                <div class="kv-item"><small>{{ $getFieldLabel(16, 0, 'Applicant Fee (PKR)') }}</small><div>{{ $displayValue($declaration->applicant_fee) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(16, 1, 'Name (Signature)') }}</small><div>{{ $displayValue($declaration->declaration_name) }}</div></div>
                                <div class="kv-item"><small>{{ $getFieldLabel(16, 2, 'Date') }}</small><div>{{ $declaration->declaration_date ? \Carbon\Carbon::parse($declaration->declaration_date)->format('d M Y') : '—' }}</div></div>
                            </div>
                        @else
                            <div class="empty-state">No declaration or fee information has been submitted.</div>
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
        filename: 'ib-application-review.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).save();
}
</script>
@endsection
