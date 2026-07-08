@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Application Details')
@section('style')
    <style>
        .content-wrapper {
            background: #f5f7f9;
        }

        .review-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(17, 24, 39, .04);
            background: #fff;
        }

        .review-card .card-header {
            background: #fff;
            border-bottom: 1px solid #eef2f7;
        }

        .summary-title {
            color: #007a3d;
            font-weight: 700;
        }

        .kv-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px 20px;
        }

        .kv-item small {
            color: #6b7280;
            display: block;
        }

        .kv-item div {
            color: #111827;
            font-weight: 600;
            word-break: break-word;
        }

        .action-bar .btn {
            min-height: 40px;
            border-radius: 10px;
        }

        .chip {
            display: inline-flex;
            border-radius: 999px;
            padding: .2rem .6rem;
            font-size: 12px;
            margin: 3px;
        }

        .chip-on {
            background: #dcfce7;
            color: #166534;
        }

        .chip-off {
            background: #f3f4f6;
            color: #6b7280;
        }

        .empty-state {
            border: 1px dashed #d1d5db;
            border-radius: 10px;
            color: #6b7280;
            padding: .9rem;
            background: #fafafa;
        }

        .qa-row {
            border: 1px solid #eef2f7;
            border-radius: 10px;
            padding: .8rem;
            margin-bottom: .6rem;
        }

        @media (max-width: 991px) {
            .kv-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .kv-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@php
    $displayValue = fn($value) => filled($value) ? e($value) : '—';
    $statusBadgeClass = function ($status) {
        if (in_array($status, ['Approved', 'Accredited', 'Submitted', 'submited'])) {
            return 'badge-success';
        }
        if ($status === 'Pending') {
            return 'badge-warning';
        }
        if (in_array($status, ['Not Approved', 'Not Accredited', 'Draft'])) {
            return 'badge-danger';
        }
        return 'badge-secondary';
    };
    $applicationBadgeClass = function ($type) {
        if ($type === 'New Application') {
            return 'badge-primary';
        }
        if ($type === 'Renewal Application') {
            return 'badge-info';
        }
        return 'badge-secondary';
    };
    $yn = fn($v) => $v ? 'Yes' : 'No';

    // Dynamic label helpers from form_schema
    $getLabel = function (int $sec, int $field, string $default) use ($formSchema) {
        return $formSchema['sections'][$sec]['fields'][$field]['label'] ?? $default;
    };
    $getTitle = function (int $sec, string $default) use ($formSchema) {
        return $formSchema['sections'][$sec]['title'] ?? $default;
    };
@endphp

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="summary-title">Application Review Dashboard</h1>
        </div>
    </div>
    <section class="content pb-4">
        <div class="container-fluid">

            {{-- ── Summary Header Card ── --}}
            <div class="card review-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h4 class="mb-1">
                                {{ $displayValue($basicInfo->organization_name ?? $application->organization_name) }}
                            </h4>
                            <small class="text-muted">Application No:
                                {{ $displayValue($application->application_no) }}</small>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <span
                                class="badge {{ $statusBadgeClass($application->status ?? null) }}">{{ $displayValue($application->status ?? null) }}</span>
                            <span class="badge badge-dark">Halal Certification Bodies</span>
                            <span
                                class="badge {{ $applicationBadgeClass($application->application_type ?? null) }}">{{ $displayValue($application->application_type ?? null) }}</span>
                        </div>
                    </div>
                    <div class="kv-grid mt-3">
                        <div class="kv-item"><small>Date Applied</small>
                            <div>
                                {{ $application->created_at ? \Carbon\Carbon::parse($application->created_at)->format('d M Y, h:i A') : '—' }}
                            </div>
                        </div>
                        <div class="kv-item"><small>Submitted At</small>
                            <div>
                                {{ $application->submitted_at ? \Carbon\Carbon::parse($application->submitted_at)->format('d M Y, h:i A') : '—' }}
                            </div>
                        </div>
                        <div class="kv-item"><small>Scheme</small>
                            <div>{{ $displayValue($application->scheme_name ?? null) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Action Bar ── --}}
            <div class="card review-card mb-3">
                <div class="card-body action-bar d-flex flex-wrap gap-2">
                    <a href="{{ route('application.index') }}" class="btn btn-secondary btn-sm">← Back</a>
                    <button class="btn btn-info btn-sm" onclick="downloadAllCards()">Download PDF</button>
                </div>
            </div>

            <div id="printRoot">

                {{-- ── Section 1: Basic Information ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $getTitle(0, 'Section 1: Basic Information') }}</h5>
                    </div>
                    <div class="card-body">
                        @if ($basicInfo)
                            <div class="kv-grid">
                                <div class="kv-item"><small>{{ $getLabel(0, 1, 'Organisation Name') }}</small>
                                    <div>{{ $displayValue($basicInfo->organization_name) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 2, 'Address') }}</small>
                                    <div>{{ $displayValue($basicInfo->address) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 3, 'Postcode') }}</small>
                                    <div>{{ $displayValue($basicInfo->postcode) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 4, 'Telephone') }}</small>
                                    <div>{{ $displayValue($basicInfo->telephone) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 5, 'Fax') }}</small>
                                    <div>{{ $displayValue($basicInfo->fax) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 6, 'Contact Name') }}</small>
                                    <div>{{ $displayValue($basicInfo->contact_name) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 7, 'Designation') }}</small>
                                    <div>{{ $displayValue($basicInfo->designation) }}</div>
                                </div>
                                <div class="kv-item"><small>Contact Address</small>
                                    <div>{{ $displayValue($basicInfo->contact_address) }}</div>
                                </div>
                                <div class="kv-item"><small>Contact Postcode</small>
                                    <div>{{ $displayValue($basicInfo->contact_postcode) }}</div>
                                </div>
                                <div class="kv-item"><small>Contact Tel</small>
                                    <div>{{ $displayValue($basicInfo->contact_tel) }}</div>
                                </div>
                                <div class="kv-item"><small>Contact Fax</small>
                                    <div>{{ $displayValue($basicInfo->contact_fax) }}</div>
                                </div>
                                <div class="kv-item"><small>{{ $getLabel(0, 11, 'Contact Email') }}</small>
                                    <div>
                                        @if (filled($basicInfo->contact_email))
                                            <a
                                                href="mailto:{{ $basicInfo->contact_email }}">{{ $basicInfo->contact_email }}</a>
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-item"><small>New Accreditation</small>
                                    <div>{{ $yn($basicInfo->new_accreditation) }}</div>
                                </div>
                                <div class="kv-item"><small>Extension of Scope</small>
                                    <div>{{ $yn($basicInfo->extension_scope) }}</div>
                                </div>
                                <div class="kv-item"><small>Specific Halal Scope</small>
                                    <div>{{ $displayValue($basicInfo->halal_scope) }}</div>
                                </div>
                            </div>
                        @else
                            <div class="empty-state">No basic information has been submitted.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 1b: Sub-Offices ── --}}
                {{-- <div class="card review-card mb-3">
                    <div class="card-header"><h5 class="mb-0">Sub-Offices</h5></div>
                    <div class="card-body">
                        @if ($subOffices->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead><tr><th>#</th><th>Name & Address</th><th>Postcode</th><th>Tel / Fax</th><th>Email</th></tr></thead>
                                    <tbody>
                                        @foreach ($subOffices as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $displayValue($row->name_address) }}</td>
                                            <td>{{ $displayValue($row->postcode) }}</td>
                                            <td>{{ $displayValue($row->tel_fax) }}</td>
                                            <td>{{ $displayValue($row->email) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No sub-offices have been listed.</div>
                        @endif
                    </div>
                </div> --}}

                {{-- ── Section 2: About HCB ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Section 2: About HCB</h5>
                    </div>
                    <div class="card-body">
                        @if ($aboutHcb)
                            <div class="kv-grid">
                                <div class="kv-item"><small>Title & Name</small>
                                    <div>{{ trim(($aboutHcb->title ?? '') . ' ' . ($aboutHcb->name ?? '')) ?: '—' }}
                                    </div>
                                </div>
                                <div class="kv-item"><small>Position</small>
                                    <div>{{ $displayValue($aboutHcb->position) }}</div>
                                </div>
                                <div class="kv-item"><small>Parent Organization</small>
                                    <div>{{ $displayValue($aboutHcb->parent_organization) }}</div>
                                </div>
                                <div class="kv-item"><small>Relationship</small>
                                    <div>{{ $displayValue($aboutHcb->relationship) }}</div>
                                </div>
                                <div class="kv-item"><small>Parent Address</small>
                                    <div>{{ $displayValue($aboutHcb->parent_address) }}</div>
                                </div>
                                <div class="kv-item"><small>Parent Postcode</small>
                                    <div>{{ $displayValue($aboutHcb->parent_postcode) }}</div>
                                </div>
                                <div class="kv-item"><small>Parent Telephone</small>
                                    <div>{{ $displayValue($aboutHcb->parent_telephone) }}</div>
                                </div>
                                <div class="kv-item"><small>Parent Fax</small>
                                    <div>{{ $displayValue($aboutHcb->parent_fax) }}</div>
                                </div>
                                <div class="kv-item"><small>Invoice Organisation</small>
                                    <div>{{ $displayValue($aboutHcb->invoice_organization) }}</div>
                                </div>
                                <div class="kv-item"><small>Invoice Address</small>
                                    <div>{{ $displayValue($aboutHcb->invoice_address) }}</div>
                                </div>
                                <div class="kv-item"><small>Invoice Postcode</small>
                                    <div>{{ $displayValue($aboutHcb->invoice_postcode) }}</div>
                                </div>
                                <div class="kv-item"><small>Invoice Telephone</small>
                                    <div>{{ $displayValue($aboutHcb->invoice_telephone) }}</div>
                                </div>
                                <div class="kv-item"><small>Invoice Fax</small>
                                    <div>{{ $displayValue($aboutHcb->invoice_fax) }}</div>
                                </div>
                                <div class="kv-item"><small>Ownership Type</small>
                                    <div>{{ $displayValue($aboutHcb->ownership_type) }}</div>
                                </div>
                                <div class="kv-item"><small>Other Description</small>
                                    <div>{{ $displayValue($aboutHcb->other_description) }}</div>
                                </div>
                                <div class="kv-item"><small>Is Halal Main Activity?</small>
                                    <div>{{ $displayValue($aboutHcb->is_halal_main_activity) }}</div>
                                </div>
                                <div class="kv-item"><small>Activity Description</small>
                                    <div>{{ $displayValue($aboutHcb->activity_description) }}</div>
                                </div>
                                @if (filled($aboutHcb->consultant_name))
                                    <div class="kv-item"><small>Consultant Name</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_name) }}</div>
                                    </div>
                                    <div class="kv-item"><small>Consultant Organization</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_organization) }}</div>
                                    </div>
                                    <div class="kv-item"><small>Consultant Address</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_address) }}</div>
                                    </div>
                                    <div class="kv-item"><small>Consultant Tel</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_tel) }}</div>
                                    </div>
                                    <div class="kv-item"><small>Consultant Fax</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_fax) }}</div>
                                    </div>
                                    <div class="kv-item"><small>Consultant Email</small>
                                        <div>{{ $displayValue($aboutHcb->consultant_email) }}</div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="empty-state">No HCB details have been submitted.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 3: Staff & Auditors ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Section 3: Staff & Auditors</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $staffGroups = [
                                [
                                    'title' => 'Chief Executives',
                                    'list' => $chiefExecs,
                                    'cols' => ['name', 'religion', 'qualification', 'experience'],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Experience'],
                                ],
                                [
                                    'title' => 'Shariah Experts',
                                    'list' => $shariahExperts,
                                    'cols' => ['name', 'religion', 'qualification', 'experience'],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Experience'],
                                ],
                                [
                                    'title' => 'Quality Management Representatives',
                                    'list' => $qualityReps,
                                    'cols' => ['name', 'religion', 'qualification', 'experience'],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Experience'],
                                ],
                                [
                                    'title' => 'Management Members',
                                    'list' => $mgmtMembers,
                                    'cols' => ['name', 'religion', 'qualification', 'experience'],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Experience'],
                                ],
                                [
                                    'title' => 'Permanent Auditors',
                                    'list' => $permAuditors,
                                    'cols' => [
                                        'name',
                                        'religion',
                                        'qualification',
                                        'auditing_field',
                                        'audit_experience',
                                    ],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Auditing Field', 'Experience'],
                                ],
                                [
                                    'title' => 'External / Subcontracted Auditors',
                                    'list' => $extAuditors,
                                    'cols' => [
                                        'name',
                                        'religion',
                                        'qualification',
                                        'auditing_field',
                                        'audit_experience',
                                    ],
                                    'headers' => ['Name', 'Religion', 'Qualification', 'Auditing Field', 'Experience'],
                                ],
                            ];
                            $hasAny = collect($staffGroups)->contains(fn($g) => $g['list']->count() > 0);
                        @endphp
                        @if ($hasAny)
                            @foreach ($staffGroups as $group)
                                @if ($group['list']->count())
                                    <p class="mb-1 mt-3"><strong>{{ $group['title'] }}</strong></p>
                                    <div class="table-responsive mb-3">
                                        <table class="table table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    @foreach ($group['headers'] as $h)
                                                        <th>{{ $h }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($group['list'] as $i => $row)
                                                    <tr>
                                                        <td>{{ $i + 1 }}</td>
                                                        @foreach ($group['cols'] as $col)
                                                            <td>{{ $displayValue($row->{$col} ?? null) }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <div class="empty-state">No staff information has been provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 4: Scope of Halal Certification ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">{{ $getTitle(14, 'Section 4: Scope of Halal Certification') }}</h5>
                    </div>
                    <div class="card-body">
                        @if ($scopes->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ $getLabel(14, 0, 'Category Code') }}</th>
                                            <th>{{ $getLabel(14, 1, 'Category') }}</th>
                                            <th>{{ $getLabel(14, 2, 'Sub-Category') }}</th>
                                            <th>{{ $getLabel(14, 3, 'Included Activities / Products') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($scopes as $i => $scope)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($scope->category_code) }}</td>
                                                <td>{{ $displayValue($scope->category) }}</td>
                                                <td>{{ $displayValue($scope->subcategory) }}</td>
                                                <td>{{ $displayValue($scope->included_activities) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No scope of certification has been specified.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 5: Quality System Compliance ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Section 5: Quality System Compliance</h5>
                    </div>
                    <div class="card-body">
                        @if ($qsAnswers->count())
                            @foreach ($qsAnswers as $code => $ans)
                                <div class="qa-row">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <strong>{{ ucwords(str_replace('_', ' ', $code)) }}</strong>
                                        @php $a = strtolower(trim($ans->answer ?? '')); @endphp
                                        <span
                                            class="badge {{ $a === 'yes' ? 'badge-success' : ($a === 'no' ? 'badge-danger' : 'badge-secondary') }}">{{ strtoupper($ans->answer) }}</span>
                                    </div>
                                    @if (filled($ans->comments))
                                        <div class="text-muted mt-1">{{ $ans->comments }}</div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state">No quality system answers have been recorded.</div>
                        @endif

                        @if ($nonCompliances->count())
                            <p class="mb-1 mt-3"><strong>Non-Compliance Areas Identified</strong></p>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Area of Non-Compliance</th>
                                            <th>Rectification Due Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($nonCompliances as $i => $row)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($row->area_of_non_compliance) }}</td>
                                                <td>{{ $row->rectified_by_date ? \Carbon\Carbon::parse($row->rectified_by_date)->format('d M Y') : '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 6: Other Approvals ── --}}
                <div class="card review-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Section 6: Other Approvals / Existing Certificates</h5>
                    </div>
                    <div class="card-body">
                        @if ($otherApprovals->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Approval Body</th>
                                            {{-- <th>Address</th> --}}
                                            <th>Scope</th>
                                            <th>Certificate No.</th>
                                            <th>Valid From</th>
                                            <th>Expiry Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($otherApprovals as $i => $approval)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>{{ $displayValue($approval->approval_body_name) }}</td>
                                                {{-- <td>{{ $displayValue($approval->approval_body_address) }}</td> --}}
                                                <td>{{ $displayValue($approval->scope) }}</td>
                                                <td>{{ $displayValue($approval->certificate_number) }}</td>
                                                <td>{{ $approval->start_date ? \Carbon\Carbon::parse($approval->start_date)->format('d M Y') : '—' }}
                                                </td>
                                                <td>{{ $approval->expiry_date ? \Carbon\Carbon::parse($approval->expiry_date)->format('d M Y') : '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">No approvals/recognition details provided.</div>
                        @endif
                    </div>
                </div>

                {{-- ── Section 7: Declarations ── --}}
                <div class="card review-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Section 7: Declaration</h5>
                    </div>
                    <div class="card-body kv-grid">
                        <div class="kv-item"><small>Quality Manual Enclosed</small>
                            <div>{{ $yn($declaration->quality_manual_confirmed ?? false) }}</div>
                        </div>
                        <div class="kv-item"><small>Declaration Accepted</small>
                            <div>{{ $yn($declaration->declaration_accepted ?? false) }}</div>
                        </div>
                        <div class="kv-item"><small>New Accreditation Applied</small>
                            <div>{{ $yn($declaration->halal_scope ?? false) }}</div>
                        </div>
                        <div class="kv-item"><small>Extension of Scope Applied</small>
                            <div>{{ $yn($declaration->extension_scope ?? false) }}</div>
                        </div>
                        <div class="kv-item"><small>Applicant Fee (PKR)</small>
                            <div>{{ $displayValue($declaration->applicant_fee_amount ?? null) }}</div>
                        </div>
                        <div class="kv-item"><small>Signed By</small>
                            <div>{{ $displayValue($declaration->signed_by ?? null) }}</div>
                        </div>
                        <div class="kv-item"><small>Date of Signing</small>
                            <div>
                                {{ isset($declaration->signed_date) && $declaration->signed_date ? \Carbon\Carbon::parse($declaration->signed_date)->format('d M Y') : '—' }}
                            </div>
                        </div>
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
            filename: 'hcb-application-review.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'in',
                format: 'a4',
                orientation: 'portrait'
            }
        }).save();
    }
</script>
@endsection
