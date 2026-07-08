@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Certification Bodies – Application Detail')
@section('style')
<style>
    .cb-page { background: #f4f6f9; }
    .cb-summary { border:1px solid #e3e8ef; border-radius:14px; background:#fff; box-shadow:0 4px 18px rgba(17,24,39,.05); }
    .cb-card  { border:1px solid #e3e8ef; border-radius:12px; background:#fff; box-shadow:0 2px 10px rgba(17,24,39,.04); margin-bottom:1rem; }
    .cb-card-header { background:#fff; border-bottom:1px solid #eef2f7; border-radius:12px 12px 0 0; padding:.85rem 1.1rem; }
    .cb-card-header h5 { margin:0; font-size:15px; font-weight:700; color:#1e293b; }
    .cb-card-body { padding:1.1rem; }
    .kv { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px 20px; }
    .kv-item small { color:#6b7280; font-size:11.5px; display:block; text-transform:uppercase; letter-spacing:.04em; }
    .kv-item div  { color:#111827; font-weight:600; word-break:break-word; margin-top:2px; }
    .chip { display:inline-flex; border-radius:999px; padding:.22rem .65rem; font-size:12px; margin:3px; font-weight:600; }
    .chip-yes { background:#dcfce7; color:#166534; }
    .chip-no  { background:#fee2e2; color:#991b1b; }
    .chip-info{ background:#dbeafe; color:#1d4ed8; }
    .empty-box{ border:1px dashed #d1d5db; border-radius:10px; color:#6b7280; padding:.85rem 1rem; background:#f9fafb; font-size:13px; }
    .section-sub { font-size:13px; font-weight:700; color:#374151; margin:1rem 0 .5rem; border-left:3px solid #3b82f6; padding-left:.55rem; }
    .tbl { font-size:13px; }
    .tbl th { background:#f8fafc; font-size:12px; }
    .badge-submitted,.badge-approved { background:#dcfce7; color:#166534; }
    .badge-draft     { background:#f3f4f6; color:#374151; }
    .badge-pending   { background:#fef9c3; color:#713f12; }
    @media(max-width:991px){ .kv{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:575px){ .kv{ grid-template-columns:1fr; } }
</style>
@endsection

@php
    $val = fn($v) => filled($v) ? e($v) : '—';
    $date = fn($v) => filled($v) ? \Carbon\Carbon::parse($v)->format('d M Y') : '—';
    $dateTime = fn($v) => filled($v) ? \Carbon\Carbon::parse($v)->format('d M Y, h:i A') : '—';
    $yn = fn($v) => match(strtolower(trim((string)$v))) {
        'yes','1','true' => '<span class="chip chip-yes">Yes</span>',
        'no','0','false' => '<span class="chip chip-no">No</span>',
        default => '—'
    };

    // Form schema helpers
    $getSec  = fn(int $i, string $d) => $formSchema['sections'][$i]['title'] ?? $d;
    $getLbl  = fn(int $i, int $f, string $d) => $formSchema['sections'][$i]['fields'][$f]['label'] ?? $d;
@endphp

<div class="content-wrapper cb-page">
    {{-- Page Header --}}
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="mb-0 fw-bold" style="color:#1e40af;">Certification Bodies – Application Detail</h4>
                    <small class="text-muted">App No: <strong>{{ $val($application->application_no) }}</strong></small>
                </div>
                <div class="mt-2 mt-md-0">
                    @php
                        $st = strtolower($application->status ?? '');
                        $stClass = match($st) { 'submitted','submited','approved','accredited' => 'badge-success', 'draft' => 'badge-secondary', 'pending' => 'badge-warning', default => 'badge-secondary' };
                    @endphp
                    <span class="badge {{ $stClass }}">{{ $val($application->status) }}</span>
                    <span class="badge badge-info">{{ $val($application->scheme_name) }}</span>
                    <span class="badge badge-primary">{{ $val($application->application_type) }}</span>
                </div>
            </div>
        </div>
    </div>

    <section class="content pb-5">
        <div class="container-fluid">

            {{-- Action Bar --}}
            <div class="cb-card mb-3">
                <div class="cb-card-body d-flex flex-wrap gap-2">
                    <a href="{{ route('application.submited.index') }}" class="btn btn-secondary btn-sm">← Back to All Applications</a>
                    <button class="btn btn-info btn-sm" onclick="window.print()">🖨 Print / PDF</button>
                </div>
            </div>

            <div id="cbPrintRoot">

            {{-- ══════════════════════════════════════
                 SECTION 0 – Basic Application Information
                 (from cb_applications + certification_generals)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(0, 'Basic Application Information') }}</h5></div>
                <div class="cb-card-body">
                    <div class="kv">
                        <div class="kv-item"><small>Application No</small><div>{{ $val($application->application_no) }}</div></div>
                        <div class="kv-item"><small>{{ $getLbl(0, 0, 'Scheme Name') }}</small><div>{{ $val($application->scheme_name) }}</div></div>
                        <div class="kv-item"><small>{{ $getLbl(0, 1, 'Application Type') }}</small><div>{{ $val($application->application_type) }}</div></div>
                        <div class="kv-item"><small>Status</small><div>{{ $val($application->status) }}</div></div>
                        <div class="kv-item"><small>Submitted At</small><div>{{ $dateTime($application->submitted_at) }}</div></div>
                        <div class="kv-item"><small>Created At</small><div>{{ $dateTime($application->created_at) }}</div></div>
                    </div>
                    @if($general)
                        <hr class="my-3">
                        <p class="section-sub">CAB / Organization Details (from certification_generals)</p>
                        <div class="kv">
                            <div class="kv-item"><small>{{ $getLbl(0, 6, 'CAB Name') }}</small><div>{{ $val($general->cab_name) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 7, 'Address') }}</small><div>{{ $val($general->address) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 8, 'Postcode') }}</small><div>{{ $val($general->postal_code) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 9, 'Telephone') }}</small><div>{{ $val($general->telephone) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 10, 'Email') }}</small><div>@if(filled($general->email))<a href="mailto:{{ $general->email }}">{{ $general->email }}</a>@else —@endif</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 11, 'NTN/FTN') }}</small><div>{{ $val($general->ntn_ftn) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 12, 'Website') }}</small><div>@if(filled($general->website))<a href="{{ str_starts_with($general->website,'http') ? $general->website : 'https://'.$general->website }}" target="_blank">{{ $general->website }}</a>@else —@endif</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 13, 'City') }}</small><div>{{ $val($general->city) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(0, 14, 'Country') }}</small><div>{{ $val($general->country) }}</div></div>
                        </div>
                    @else
                        <div class="empty-box mt-3">No basic CAB details found in certification_generals.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 1 – About Yourselves
                 (cb_contacts, cb_authorized_persons, cb_sub_offices,
                  cb_parent_organizations, cb_invoice_addresses, cb_consultants)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(1, 'About Yourselves') }}</h5></div>
                <div class="cb-card-body">

                    {{-- Certification Body Contact --}}
                    <p class="section-sub"><i class="fas fa-building mr-1"></i> Certification Body Contact (cb_contacts)</p>
                    @if($contact)
                        <div class="kv mb-3">
                            <div class="kv-item"><small>CB Name</small><div>{{ $val($contact->certification_body_name) }}</div></div>
                            <div class="kv-item"><small>Address</small><div>{{ $val($contact->address) }}</div></div>
                            <div class="kv-item"><small>Postcode</small><div>{{ $val($contact->postcode) }}</div></div>
                            <div class="kv-item"><small>Telephone</small><div>{{ $val($contact->telephone) }}</div></div>
                            <div class="kv-item"><small>Fax</small><div>{{ $val($contact->fax) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 0, 'Contact Name') }}</small><div>{{ $val($contact->contact_name) }}</div></div>
                            <div class="kv-item"><small>Designation</small><div>{{ $val($contact->designation) }}</div></div>
                            <div class="kv-item"><small>Contact Address</small><div>{{ $val($contact->contact_address) }}</div></div>
                            <div class="kv-item"><small>Contact Postcode</small><div>{{ $val($contact->contact_postcode) }}</div></div>
                            <div class="kv-item"><small>Contact Telephone</small><div>{{ $val($contact->contact_telephone) }}</div></div>
                            <div class="kv-item"><small>Contact Fax</small><div>{{ $val($contact->contact_fax) }}</div></div>
                            <div class="kv-item"><small>Email</small><div>@if(filled($contact->email))<a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>@else —@endif</div></div>
                        </div>
                    @else
                        <div class="empty-box mb-3">No contact information found.</div>
                    @endif

                    {{-- Authorized Persons --}}
                    @if(isset($authorizedPersons) && $authorizedPersons->count())
                        <p class="section-sub"><i class="fas fa-user-tie mr-1"></i> Authorized Representatives (cb_authorized_persons)</p>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>#</th><th>Title</th><th>{{ $getLbl(1, 0, 'Name') }}</th><th>{{ $getLbl(1, 1, 'Position') }}</th></tr></thead>
                                <tbody>
                                    @foreach($authorizedPersons as $ap)
                                        <tr><td>{{ $loop->iteration }}</td><td>{{ $val($ap->title) }}</td><td>{{ $val($ap->name) }}</td><td>{{ $val($ap->position) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    {{-- Sub Offices --}}
                    @if(isset($subOffices) && $subOffices->count())
                        <p class="section-sub"><i class="fas fa-map-marker-alt mr-1"></i> Sub-Offices (cb_sub_offices)</p>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>#</th><th>Office Name</th><th>City</th><th>Address</th></tr></thead>
                                <tbody>
                                    @foreach($subOffices as $so)
                                        <tr><td>{{ $loop->iteration }}</td><td>{{ $val($so->office_name) }}</td><td>{{ $val($so->city) }}</td><td>{{ $val($so->address) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    {{-- Parent Organization --}}
                    <p class="section-sub"><i class="fas fa-sitemap mr-1"></i> Parent Organization (cb_parent_organizations)</p>
                    @if($parent)
                        <div class="kv mb-3">
                            <div class="kv-item"><small>{{ $getLbl(1, 2, 'Parent Organization') }}</small><div>{{ $val($parent->parent_organization) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 3, 'Relationship') }}</small><div>{{ $val($parent->relationship) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 7, 'Address') }}</small><div>{{ $val($parent->address) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 4, 'Postcode') }}</small><div>{{ $val($parent->postcode) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 5, 'Telephone') }}</small><div>{{ $val($parent->telephone) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 6, 'Fax') }}</small><div>{{ $val($parent->fax) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 8, 'Ownership') }}</small><div>{{ $val($parent->ownership_type) }}{{ filled($parent->ownership_other_description) ? ' – '.e($parent->ownership_other_description) : '' }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 9, 'Main Activity') }}</small><div>{!! $yn($parent->main_activity) !!}{{ filled($parent->main_activity_description) ? ' – '.e($parent->main_activity_description) : '' }}</div></div>
                        </div>
                    @else
                        <div class="empty-box mb-3">No parent organization details found.</div>
                    @endif

                    {{-- Invoice Address --}}
                    <p class="section-sub"><i class="fas fa-file-invoice mr-1"></i> Invoice Address (cb_invoice_addresses)</p>
                    @if($invoice)
                        <div class="kv mb-3">
                            <div class="kv-item"><small>{{ $getLbl(1, 10, 'Organization') }}</small><div>{{ $val($invoice->organization) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 11, 'Address') }}</small><div>{{ $val($invoice->address) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 12, 'Postcode') }}</small><div>{{ $val($invoice->postcode) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 13, 'Telephone') }}</small><div>{{ $val($invoice->telephone) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 14, 'Fax') }}</small><div>{{ $val($invoice->fax) }}</div></div>
                        </div>
                    @else
                        <div class="empty-box mb-3">No invoice address found.</div>
                    @endif

                    {{-- Consultant --}}
                    <p class="section-sub"><i class="fas fa-user-graduate mr-1"></i> Consultant (cb_consultants)</p>
                    @if($consultant)
                        <div class="kv">
                            <div class="kv-item"><small>{{ $getLbl(1, 15, 'Consultant Name') }}</small><div>{{ $val($consultant->consultant_name) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 16, 'Organization') }}</small><div>{{ $val($consultant->organization) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 17, 'Address') }}</small><div>{{ $val($consultant->address) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 18, 'Postcode') }}</small><div>{{ $val($consultant->postcode) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 19, 'Telephone') }}</small><div>{{ $val($consultant->telephone) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 20, 'Fax') }}</small><div>{{ $val($consultant->fax) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(1, 21, 'Email') }}</small><div>@if(filled($consultant->email))<a href="mailto:{{ $consultant->email }}">{{ $consultant->email }}</a>@else —@endif</div></div>
                        </div>
                    @else
                        <div class="empty-box">No consultant details found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 2 – Staff Information (cb_staff_roles)
                 Chief Executive + Quality Management Representative
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(2, 'Staff Information') }}</h5></div>
                <div class="cb-card-body">
                    @php
                        $ceStaff  = isset($staffRoles) ? $staffRoles->where('role', 'Chief Executive') : collect();
                        $qmrStaff = isset($staffRoles) ? $staffRoles->where('role', 'Quality Management Representative') : collect();
                    @endphp

                    <p class="section-sub">Chief Executive (cb_staff_roles)</p>
                    @if($ceStaff->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(2,0,'Name') }}</th><th>{{ $getLbl(2,1,'Qualifications') }}</th><th>{{ $getLbl(2,2,'Relevant Experience') }}</th></tr></thead>
                                <tbody>
                                    @foreach($ceStaff as $ce)
                                        <tr><td>{{ $val($ce->name) }}</td><td>{{ $val($ce->qualifications) }}</td><td>{{ $val($ce->relevant_experience) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box mb-3">No Chief Executive details found.</div>
                    @endif

                    <p class="section-sub">Quality Management Representative (cb_staff_roles)</p>
                    @if($qmrStaff->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(2,3,'Name') }}</th><th>{{ $getLbl(2,4,'Qualifications') }}</th><th>{{ $getLbl(2,5,'Relevant Experience') }}</th></tr></thead>
                                <tbody>
                                    @foreach($qmrStaff as $qmr)
                                        <tr><td>{{ $val($qmr->name) }}</td><td>{{ $val($qmr->qualifications) }}</td><td>{{ $val($qmr->relevant_experience) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box">No QMR details found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 3 – Management Members (cb_management_members)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(3, 'Management Members') }}</h5></div>
                <div class="cb-card-body">
                    @if(isset($managementMembers) && $managementMembers->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>#</th><th>{{ $getLbl(3,0,'Name') }}</th><th>{{ $getLbl(3,1,'Qualifications') }}</th><th>{{ $getLbl(3,2,'Relevant Experience') }}</th></tr></thead>
                                <tbody>
                                    @foreach($managementMembers as $m)
                                        <tr><td>{{ $loop->iteration }}</td><td>{{ $val($m->name) }}</td><td>{{ $val($m->qualifications) }}</td><td>{{ $val($m->relevant_experience) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box">No management members found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 4 – Permanent Auditors (cb_permanent_auditors)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(4, 'Permanent Auditors') }}</h5></div>
                <div class="cb-card-body">
                    @if(isset($permanentAuditors) && $permanentAuditors->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>#</th><th>{{ $getLbl(4,0,'Name') }}</th><th>{{ $getLbl(4,1,'Qualifications') }}</th><th>{{ $getLbl(4,2,'Auditing Field') }}</th><th>{{ $getLbl(4,3,'Audit Experience') }}</th></tr></thead>
                                <tbody>
                                    @foreach($permanentAuditors as $a)
                                        <tr><td>{{ $loop->iteration }}</td><td>{{ $val($a->name) }}</td><td>{{ $val($a->qualifications) }}</td><td>{{ $val($a->auditing_field) }}</td><td>{{ $val($a->audit_experience) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box">No permanent auditors found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 5 – Freelance/Subcontracted Auditors (cb_freelance_auditors)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(5, 'Freelance / Subcontracted Auditors') }}</h5></div>
                <div class="cb-card-body">
                    @if(isset($freelanceAuditors) && $freelanceAuditors->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>#</th><th>{{ $getLbl(5,0,'Name') }}</th><th>{{ $getLbl(5,1,'Qualifications') }}</th><th>{{ $getLbl(5,2,'Auditing Field') }}</th><th>{{ $getLbl(5,3,'Audit Experience') }}</th></tr></thead>
                                <tbody>
                                    @foreach($freelanceAuditors as $a)
                                        <tr><td>{{ $loop->iteration }}</td><td>{{ $val($a->name) }}</td><td>{{ $val($a->qualifications) }}</td><td>{{ $val($a->auditing_field) }}</td><td>{{ $val($a->audit_experience) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box">No freelance auditors found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTIONS 6-11 – Scope of Application
                 (cb_requested_scopes + 6 standard scope tables)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>Scope of Application</h5></div>
                <div class="cb-card-body">

                    {{-- Requested Scope Types (cb_requested_scopes) --}}
                    @if(isset($requestedScopes) && $requestedScopes->count())
                        <p class="section-sub">Requested Scope Types (cb_requested_scopes)</p>
                        <div class="mb-3">
                            @foreach($requestedScopes as $rs)
                                <span class="chip chip-info">{{ $val($rs->scope_name) }}{{ filled($rs->scope_type) ? ' ('.$rs->scope_type.')' : '' }}</span>
                            @endforeach
                        </div>
                        <hr>
                    @endif

                    {{-- QMS ISO 9001 --}}
                    <p class="section-sub">{{ $getSec(6, 'Scope of Application – QMS ISO 9001') }} (cb_qms_scopes)</p>
                    @if(isset($qmsScopes) && $qmsScopes->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(6,0,'Technical Cluster') }}</th><th>{{ $getLbl(6,1,'IAF Code') }}</th><th>{{ $getLbl(6,2,'Description') }}</th></tr></thead>
                                <tbody>
                                    @foreach($qmsScopes as $r)
                                        <tr><td>{{ $val($r->technical_cluster) }}</td><td>{{ $val($r->iaf_code) }}</td><td>{{ $val($r->description) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box mb-3">No QMS scope entries.</div> @endif

                    {{-- EMS ISO 14001 --}}
                    <p class="section-sub">{{ $getSec(7, 'Scope of Application – EMS ISO 14001') }} (cb_ems_scopes)</p>
                    @if(isset($emsScopes) && $emsScopes->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(7,0,'Technical Cluster') }}</th><th>{{ $getLbl(7,1,'IAF Code') }}</th><th>{{ $getLbl(7,2,'Description') }}</th></tr></thead>
                                <tbody>
                                    @foreach($emsScopes as $r)
                                        <tr><td>{{ $val($r->technical_cluster) }}</td><td>{{ $val($r->iaf_code) }}</td><td>{{ $val($r->description) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box mb-3">No EMS scope entries.</div> @endif

                    {{-- OH&S ISO 45001 --}}
                    <p class="section-sub">{{ $getSec(8, 'Scope of Application – OH&S ISO 45001') }} (cb_ohs_scopes)</p>
                    @if(isset($ohsScopes) && $ohsScopes->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(8,0,'Technical Cluster') }}</th><th>{{ $getLbl(8,1,'IAF Code') }}</th><th>{{ $getLbl(8,2,'Description') }}</th></tr></thead>
                                <tbody>
                                    @foreach($ohsScopes as $r)
                                        <tr><td>{{ $val($r->technical_cluster) }}</td><td>{{ $val($r->iaf_code) }}</td><td>{{ $val($r->description) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box mb-3">No OH&S scope entries.</div> @endif

                    {{-- FSMS ISO 22000 --}}
                    <p class="section-sub">{{ $getSec(9, 'Scope of Application – FSMS ISO 22000') }} (cb_fsms_scopes)</p>
                    @if(isset($fsmsScopes) && $fsmsScopes->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(9,0,'Cluster') }}</th><th>{{ $getLbl(9,1,'Category') }}</th><th>{{ $getLbl(9,2,'Sub Category') }}</th><th>{{ $getLbl(9,3,'Activities') }}</th></tr></thead>
                                <tbody>
                                    @foreach($fsmsScopes as $r)
                                        <tr><td>{{ $val($r->cluster) }}</td><td>{{ $val($r->category) }}</td><td>{{ $val($r->sub_category) }}</td><td>{{ $val($r->activities) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box mb-3">No FSMS scope entries.</div> @endif

                    {{-- MD-QMS ISO 13485 --}}
                    <p class="section-sub">{{ $getSec(10, 'Scope of Application – MD-QMS ISO 13485') }} (cb_mdqms_scopes)</p>
                    @if(isset($mdqmsScopes) && $mdqmsScopes->count())
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(10,0,'Main Technical Area') }}</th><th>{{ $getLbl(10,1,'Technical Area') }}</th><th>{{ $getLbl(10,2,'Product Category') }}</th></tr></thead>
                                <tbody>
                                    @foreach($mdqmsScopes as $r)
                                        <tr><td>{{ $val($r->main_technical_area) }}</td><td>{{ $val($r->technical_area) }}</td><td>{{ $val($r->product_category) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box mb-3">No MD-QMS scope entries.</div> @endif

                    {{-- ISMS ISO 27001 --}}
                    <p class="section-sub">{{ $getSec(11, 'Scope of Application – ISMS ISO 27001') }} (cb_isms_scopes)</p>
                    @if(isset($ismsScopes) && $ismsScopes->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead><tr><th>{{ $getLbl(11,0,'Scope') }}</th><th>{{ $getLbl(11,1,'Standard') }}</th></tr></thead>
                                <tbody>
                                    @foreach($ismsScopes as $r)
                                        <tr><td>{{ $val($r->scope) }}</td><td>{{ $val($r->standard) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else <div class="empty-box">No ISMS scope entries.</div> @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 12 & 13 – Quality System & Non-Compliance
                 (cb_non_compliance: complies, area_of_non_compliance, rectification_date)
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(12, 'About Your Quality System') }}</h5></div>
                <div class="cb-card-body">
                    @if(isset($nonCompliances) && $nonCompliances->count())
                        @php $firstNc = $nonCompliances->first(); @endphp
                        <div class="kv mb-3">
                            <div class="kv-item">
                                <small>{{ $getLbl(12,0,'Does the CB comply with ISO/IEC 17021-1 and PNAC requirements?') }}</small>
                                <div>{!! $yn($firstNc->complies ?? null) !!}</div>
                            </div>
                        </div>

                        @php $ncRows = $nonCompliances->filter(fn($r) => filled($r->area_of_non_compliance)); @endphp
                        @if($ncRows->count())
                            <p class="section-sub">{{ $getSec(13, 'Non Compliance Details') }}</p>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered tbl">
                                    <thead><tr><th>#</th><th>{{ $getLbl(13,0,'Area of Non Compliance') }}</th><th>{{ $getLbl(13,1,'Rectification Date') }}</th></tr></thead>
                                    <tbody>
                                        @foreach($ncRows as $nc)
                                            <tr><td>{{ $loop->iteration }}</td><td>{{ $val($nc->area_of_non_compliance) }}</td><td>{{ $date($nc->rectification_date) }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @else
                        <div class="empty-box">No quality system compliance information found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 14 – Other Approvals (cb_other_approvals)
                 Fields: approval_body_name, address, scope, certificate_number, start_date, expiry_date
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(14, 'Other Approvals') }}</h5></div>
                <div class="cb-card-body">
                    @if(isset($otherApprovals) && $otherApprovals->count())
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered tbl">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ $getLbl(14,0,'Approval Body Name') }}</th>
                                        <th>{{ $getLbl(14,1,'Address') }}</th>
                                        <th>{{ $getLbl(14,2,'Scope') }}</th>
                                        <th>{{ $getLbl(14,3,'Certificate Number') }}</th>
                                        <th>{{ $getLbl(14,4,'Start Date') }}</th>
                                        <th>{{ $getLbl(14,5,'Expiry Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($otherApprovals as $oa)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $val($oa->approval_body_name) }}</td>
                                            <td>{{ $val($oa->address) }}</td>
                                            <td>{{ $val($oa->scope) }}</td>
                                            <td>{{ $val($oa->certificate_number) }}</td>
                                            <td>{{ $date($oa->start_date) }}</td>
                                            <td>{{ $date($oa->expiry_date) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-box">No other approvals found.</div>
                    @endif
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 SECTION 15 – Declaration (cb_declarations)
                 Fields: declaration_accepted, applicant_fee_amount, digital_signature_name, signed_date
                 ══════════════════════════════════════ --}}
            <div class="cb-card">
                <div class="cb-card-header"><h5>{{ $getSec(15, 'Declaration') }}</h5></div>
                <div class="cb-card-body">
                    @if($declaration)
                        <div class="kv">
                            <div class="kv-item">
                                <small>{{ $getLbl(15,0,'Declaration Accepted') }}</small>
                                <div>{!! $yn($declaration->declaration_accepted) !!}</div>
                            </div>
                            <div class="kv-item"><small>{{ $getLbl(15,1,'Applicant Fee Amount') }}</small><div>{{ $val($declaration->applicant_fee_amount) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(15,2,'Digital Signature Name') }}</small><div>{{ $val($declaration->digital_signature_name) }}</div></div>
                            <div class="kv-item"><small>{{ $getLbl(15,3,'Signed Date') }}</small><div>{{ $date($declaration->signed_date) }}</div></div>
                        </div>
                    @else
                        <div class="empty-box">No declaration found.</div>
                    @endif
                </div>
            </div>

            </div>{{-- #cbPrintRoot --}}
        </div>
    </section>
</div>
@endsection
