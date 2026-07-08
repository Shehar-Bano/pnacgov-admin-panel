@if($category === 'Halal Certification Bodies')
    @php
        $hcbBasic = $customDetails['basic'];
        $hcbAbout = $customDetails['about'];
        $hcbDecl = $customDetails['declaration'];

        $secOrg = $findSectionIndex(['halal body / organisation name', 'organization name'], 0);
        $secHeadOffice = $findSectionIndex(['head office details'], 1);
        $secSubOffices = $findSectionIndex(['sub-offices'], 2);
        $secContact = $findSectionIndex(['contact person details'], 3);
        $secInvoice = $findSectionIndex(['invoice address'], 4);
        $secOwnership = $findSectionIndex(['ownership'], 5);
        $secMainActivity = $findSectionIndex(['main activity'], 6);
        $secConsultant = $findSectionIndex(['consultant'], 7);
        
        $secCE = $findSectionIndex(['chief executive'], 8);
        $secShariah = $findSectionIndex(['shariah expert'], 9);
        $secQMR = $findSectionIndex(['quality management representative'], 10);
        $secMgmt = $findSectionIndex(['management members'], 11);
        $secPermAuditors = $findSectionIndex(['permanent auditors'], 12);
        $secExtAuditors = $findSectionIndex(['external / subcontracted auditors'], 13);
        
        $secScope = $findSectionIndex(['scope of halal certification'], 14);
        
        // Quality System indices
        $secOrgMgmt = $findSectionIndex(['organisation & management'], 15);
        $secAuditReview = $findSectionIndex(['quality audit & review'], 16);
        $secStaff = $findSectionIndex(['hcb staff'], 17);
        $secProcedures = $findSectionIndex(['procedures'], 18);
        $secRecords = $findSectionIndex(['records'], 19);
        $secComplaints = $findSectionIndex(['complaints and anomalies'], 20);
        $secSubContracting = $findSectionIndex(['sub contracting'], 21);
        $secOutside = $findSectionIndex(['outside support services'], 22);
        
        $secCompliance = $findSectionIndex(['overall compliance'], 23);
        $secNonCompliance = $findSectionIndex(['non-compliance areas'], 24);
        $secOtherApprovals = $findSectionIndex(['other approvals / existing certificates'], 25);
        $secAppType = $findSectionIndex(['application type'], 26);
        $secDecl = $findSectionIndex(['declarations'], 27);
        $secFeeSign = $findSectionIndex(['applicant fee & signature'], 28);
    @endphp

    <!-- Step 1: Organisation & Contact Information -->
    @if(!$formSchema || $findSectionIndex(['halal body / organisation name', 'organization name'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secOrg, 'Step 1: Halal Body / Organisation Name & Address') }}</h5><small>Main organisation contact and address details</small></div>
        @if($hcbBasic)
            @php
                $orgFields = $nonEmpty([
                    $getFieldLabel($secOrg, 0, 'Halal Body / Organisation Name') => $hcbBasic->organization_name,
                    $getFieldLabel($secOrg, 1, 'Address') => $hcbBasic->address,
                    $getFieldLabel($secOrg, 2, 'Postal Code') => $hcbBasic->postcode,
                    $getFieldLabel($secOrg, 3, 'Telephone') => $hcbBasic->telephone,
                    $getFieldLabel($secOrg, 4, 'Fax') => $hcbBasic->fax,
                ]);
            @endphp
            @if(count($orgFields))
                <div class="pnac-detail-grid">
                    @foreach($orgFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No basic information has been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 2: Head Office Details -->
    @if(!$formSchema || $findSectionIndex(['head office details'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secHeadOffice, 'Step 2: Head Office Details') }}</h5><small>Head office addresses (if different)</small></div>
        @if($hcbBasic)
            @php
                $headOfficeFields = $nonEmpty([
                    $getFieldLabel($secHeadOffice, 0, 'Head Office Name') => $hcbBasic->organization_name,
                    $getFieldLabel($secHeadOffice, 1, 'Address') => $hcbBasic->address,
                    $getFieldLabel($secHeadOffice, 2, 'Postcode') => $hcbBasic->postcode,
                    $getFieldLabel($secHeadOffice, 3, 'Telephone') => $hcbBasic->telephone,
                    $getFieldLabel($secHeadOffice, 4, 'Fax') => $hcbBasic->fax,
                ]);
            @endphp
            <div class="pnac-detail-grid">
                @foreach($headOfficeFields as $label => $value)
                    <div class="pnac-detail-item">
                        <span class="pnac-detail-label">{{ $label }}</span>
                        <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pnac-empty-state">No head office details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 3: Sub-Offices -->
    @if(!$formSchema || $findSectionIndex(['sub-offices'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secSubOffices, 'Step 3: Sub-Offices') }}</h5><small>Sub-office locations and contact details</small></div>
        @if(count($customDetails['sub_offices']))
            <div class="pnac-table-wrap">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>Name & Address</th>
                            <th>Postcode</th>
                            <th>Tel / Fax</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customDetails['sub_offices'] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ pnacValue($row->name_address) }}</td>
                                <td>{{ pnacValue($row->postcode) }}</td>
                                <td>{{ pnacValue($row->tel_fax) }}</td>
                                <td>{{ pnacValue($row->email) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="pnac-empty-state">No sub-offices have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 4: Contact Person Details -->
    @if(!$formSchema || $findSectionIndex(['contact person details'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secContact, 'Step 4: Contact Person Details') }}</h5><small>Authorized contact person details</small></div>
        @if($hcbBasic)
            @php
                $contactFields = $nonEmpty([
                    $getFieldLabel($secContact, 0, 'Name of Contact') => $hcbBasic->contact_name,
                    $getFieldLabel($secContact, 1, 'Designation') => $hcbBasic->designation,
                    $getFieldLabel($secContact, 2, 'Contact Address') => $hcbBasic->contact_address,
                    $getFieldLabel($secContact, 3, 'Contact Postcode') => $hcbBasic->contact_postcode,
                    $getFieldLabel($secContact, 4, 'Contact Tel') => $hcbBasic->contact_tel,
                    $getFieldLabel($secContact, 5, 'Contact Fax') => $hcbBasic->contact_fax,
                    $getFieldLabel($secContact, 6, 'Contact Email') => $hcbBasic->contact_email,
                ]);
            @endphp
            @if(count($contactFields))
                <div class="pnac-detail-grid">
                    @foreach($contactFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">
                                @if(str_contains(strtolower($label), 'email'))
                                    <a href="mailto:{{ $value }}">{{ $value }}</a>
                                @else
                                    {{ pnacValue($value) }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No contact details have been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No contact person details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 5: Invoice Address -->
    @if(!$formSchema || $findSectionIndex(['invoice address'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secInvoice, 'Step 5: Invoice Address') }}</h5><small>Billing and invoicing address (if different)</small></div>
        @if($hcbAbout)
            @php
                $invoiceFields = $nonEmpty([
                    $getFieldLabel($secInvoice, 0, 'Organization') => $hcbAbout->invoice_organization,
                    $getFieldLabel($secInvoice, 1, 'Address') => $hcbAbout->invoice_address,
                    $getFieldLabel($secInvoice, 2, 'Postcode') => $hcbAbout->invoice_postcode,
                    $getFieldLabel($secInvoice, 3, 'Telephone') => $hcbAbout->invoice_telephone,
                    $getFieldLabel($secInvoice, 4, 'Fax') => $hcbAbout->invoice_fax,
                ]);
            @endphp
            @if(count($invoiceFields))
                <div class="pnac-detail-grid">
                    @foreach($invoiceFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No invoice details have been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No invoice details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 6: Ownership & Main Activity -->
    @if(!$formSchema || $findSectionIndex(['ownership'], -1) !== -1 || $findSectionIndex(['main activity'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secOwnership, 'Step 6: Ownership & Main Activity') }}</h5><small>Legal status and certification activities</small></div>
        @if($hcbAbout)
            @php
                $ownershipFields = $nonEmpty([
                    $getFieldLabel($secOwnership, 0, 'Ownership Type') => $hcbAbout->ownership_type,
                    $getFieldLabel($secOwnership, 1, 'Other Description') => $hcbAbout->other_description,
                    $getFieldLabel($secMainActivity, 0, 'Is Halal main activity?') => $hcbAbout->is_halal_main_activity,
                    $getFieldLabel($secMainActivity, 1, 'Activity Description') => $hcbAbout->activity_description,
                ]);
            @endphp
            @if(count($ownershipFields))
                <div class="pnac-detail-grid">
                    @foreach($ownershipFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No details have been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 7: Consultant details -->
    @if(!$formSchema || $findSectionIndex(['consultant'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secConsultant, 'Step 7: Consultant / Consultancy Firm') }}</h5><small>Consultant details (if any used)</small></div>
        @if($hcbAbout && filled($hcbAbout->consultant_name))
            @php
                $consultantFields = $nonEmpty([
                    $getFieldLabel($secConsultant, 0, 'Consultant Name') => $hcbAbout->consultant_name,
                    $getFieldLabel($secConsultant, 1, 'Organization') => $hcbAbout->consultant_organization,
                    $getFieldLabel($secConsultant, 2, 'Address') => $hcbAbout->consultant_address,
                    $getFieldLabel($secConsultant, 3, 'Postcode') => $hcbAbout->consultant_postcode,
                    $getFieldLabel($secConsultant, 4, 'Tel') => $hcbAbout->consultant_tel,
                    $getFieldLabel($secConsultant, 5, 'Fax') => $hcbAbout->consultant_fax,
                    $getFieldLabel($secConsultant, 6, 'Email') => $hcbAbout->consultant_email,
                ]);
            @endphp
            <div class="pnac-detail-grid">
                @foreach($consultantFields as $label => $value)
                    <div class="pnac-detail-item">
                        <span class="pnac-detail-label">{{ $label }}</span>
                        <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pnac-empty-state">No consultant was used or details have not been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 8: Staff & Management -->
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>Staff & Management</h5><small>Details of all HCB personnel</small></div>
        @php
            $staffTables = [
                $getSectionTitle($secCE, 'Chief Executive(s)') => $customDetails['chief_executives'],
                $getSectionTitle($secShariah, 'Shariah Expert(s)') => $customDetails['shariah_experts'],
                $getSectionTitle($secQMR, 'Quality Management Representative(s)') => $customDetails['qmr'],
                $getSectionTitle($secMgmt, 'Management Members') => $customDetails['management_members'],
                $getSectionTitle($secPermAuditors, 'Permanent Auditors') => $customDetails['permanent_auditors'],
                $getSectionTitle($secExtAuditors, 'External / Subcontracted Auditors') => $customDetails['external_auditors'],
            ];
            $hasAnyStaff = false;
            foreach($staffTables as $title => $list) { if (count($list)) $hasAnyStaff = true; }
        @endphp
        @if($hasAnyStaff)
            @foreach($staffTables as $title => $list)
                @if(count($list))
                    <div class="mt-3 px-3 pb-3">
                        <h6 class="text-success mb-2 fw-bold">{{ $title }}</h6>
                        <div class="pnac-table-wrap">
                            <table class="table table-bordered table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>S#</th>
                                        <th>Name</th>
                                        <th>Religion</th>
                                        <th>Qualifications</th>
                                        @if(str_contains(strtolower($title), 'auditor'))
                                            <th>Auditing Field</th>
                                            <th>Audit Experience</th>
                                        @else
                                            <th>Relevant Experience</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($list as $i => $row)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ pnacValue($row->name) }}</td>
                                            <td>{{ pnacValue($row->religion ?? '—') }}</td>
                                            <td>{{ pnacValue($row->qualification) }}</td>
                                            @if(str_contains(strtolower($title), 'auditor'))
                                                <td>{{ pnacValue($row->auditing_field ?? '—') }}</td>
                                                <td>{{ pnacValue($row->audit_experience ?? '—') }}</td>
                                            @else
                                                <td>{{ pnacValue($row->experience ?? '—') }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="pnac-empty-state">No staff details have been provided.</div>
        @endif
    </div>

    <!-- Step 9: Scope of Halal Certification -->
    @if(!$formSchema || $findSectionIndex(['scope of halal certification'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secScope, 'Step 9: Scope of Halal Certification') }}</h5><small>Categories and subcategories requested for halal accreditation</small></div>
        @if(count($customDetails['scopes']))
            <div class="pnac-table-wrap">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>{{ $getFieldLabel($secScope, 0, 'Cat. Code') }}</th>
                            <th>{{ $getFieldLabel($secScope, 1, 'Category') }}</th>
                            <th>{{ $getFieldLabel($secScope, 2, 'Sub Category') }}</th>
                            <th>{{ $getFieldLabel($secScope, 3, 'Included Activities') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customDetails['scopes'] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ pnacValue($row->category_code) }}</td>
                                <td>{{ pnacValue($row->category) }}</td>
                                <td>{{ pnacValue($row->subcategory) }}</td>
                                <td>{{ pnacValue($row->included_activities) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="pnac-empty-state">No scope records have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 10: Quality System Compliance -->
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>Quality System Compliance</h5><small>HCB operational compliance and management manual</small></div>
        @if(count($customDetails['quality_system']))
            @php
                $qualitySections = [
                    $getSectionTitle($secOrgMgmt, 'Organisation & Management') => [$secOrgMgmt, 'organisation & management'],
                    $getSectionTitle($secAuditReview, 'Quality Audit & Review') => [$secAuditReview, 'quality audit & review'],
                    $getSectionTitle($secStaff, 'HCB Staff') => [$secStaff, 'hcb staff'],
                    $getSectionTitle($secProcedures, 'Procedures') => [$secProcedures, 'procedures'],
                    $getSectionTitle($secRecords, 'Records') => [$secRecords, 'records'],
                    $getSectionTitle($secComplaints, 'Complaints and Anomalies') => [$secComplaints, 'complaints and anomalies'],
                    $getSectionTitle($secSubContracting, 'Sub Contracting') => [$secSubContracting, 'sub contracting'],
                    $getSectionTitle($secOutside, 'Outside Support Services') => [$secOutside, 'outside support services'],
                ];
            @endphp
            @foreach($qualitySections as $sectionTitle => $meta)
                @php
                    $sIndex = $meta[0];
                    $keyword = $meta[1];
                    $filteredQuestions = collect($customDetails['quality_system'])->filter(function($q) use ($keyword) {
                        return str_contains(strtolower($q->question_code), strtolower(str_replace(' & ', '_', str_replace(' ', '_', $keyword))));
                    });
                @endphp
                @if(count($filteredQuestions))
                    <div class="mt-3 px-3 pb-3 border-bottom">
                        <h6 class="text-success mb-2 fw-bold">{{ $sectionTitle }}</h6>
                        @foreach($filteredQuestions as $q)
                            <div class="pnac-qa py-2">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <strong>{{ ucwords(str_replace('_', ' ', $q->question_code)) }}</strong>
                                    <span class="badge {{ strtolower(trim($q->answer)) === 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ strtoupper($q->answer) }}</span>
                                </div>
                                @if(filled($q->comments))
                                    <div class="text-muted mt-1 small">Comment: {{ $q->comments }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @else
            <div class="pnac-empty-state">No quality system data has been provided.</div>
        @endif
    </div>

    <!-- Step 11: Overall Compliance & Non-Compliance Areas -->
    @if(!$formSchema || $findSectionIndex(['overall compliance'], -1) !== -1 || $findSectionIndex(['non-compliance areas'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>Overall Compliance & Non-Compliance</h5><small>PNAC compliance standards and rectifications</small></div>
        
        @if(count($customDetails['quality_system']))
            @php
                $overallQ = collect($customDetails['quality_system'])->first(function($q) {
                    return str_contains(strtolower($q->question_code), 'compliance');
                });
            @endphp
            @if($overallQ)
                <div class="px-3 pb-3 border-bottom">
                    <h6 class="text-success mb-2 fw-bold">{{ $getSectionTitle($secCompliance, 'Overall Compliance') }}</h6>
                    <div class="pnac-qa py-2">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <strong>Does the HCB comply with PNAC requirements for Halal Certification Bodies?</strong>
                            <span class="badge {{ strtolower(trim($overallQ->answer)) === 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ strtoupper($overallQ->answer) }}</span>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        @if(count($customDetails['non_compliances']))
            <div class="mt-3 px-3 pb-2">
                <h6 class="text-danger mb-3 fw-bold">{{ $getSectionTitle($secNonCompliance, 'Non-Compliance Areas') }}</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Area of Non-Compliance</th>
                                <th>Rectification Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['non_compliances'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->area_of_non_compliance) }}</td>
                                    <td>{{ $row->rectified_by_date ? \Carbon\Carbon::parse($row->rectified_by_date)->format('d M Y') : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
    @endif

    <!-- Step 12: Other Approvals -->
    @if(!$formSchema || $findSectionIndex(['other approvals / existing certificates'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($secOtherApprovals, 'Step 12: Other Approvals / Existing Certificates') }}</h5><small>Other certifications or national registrations</small></div>
        @if(count($customDetails['other_approvals']))
            <div class="pnac-table-wrap">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>{{ $getFieldLabel($secOtherApprovals, 0, 'Approval Body Name') }}</th>
                            <th>{{ $getFieldLabel($secOtherApprovals, 1, 'Address') }}</th>
                            <th>{{ $getFieldLabel($secOtherApprovals, 2, 'Scope') }}</th>
                            <th>{{ $getFieldLabel($secOtherApprovals, 3, 'Certificate No.') }}</th>
                            <th>Validity Period</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customDetails['other_approvals'] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ pnacValue($row->approval_body_name) }}</td>
                                <td>{{ pnacValue($row->approval_body_address) }}</td>
                                <td>{{ pnacValue($row->scope) }}</td>
                                <td>{{ pnacValue($row->certificate_number) }}</td>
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
            <div class="pnac-empty-state">No other approvals have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 13: Application Type, Declarations & Fees -->
    @if(!$formSchema || $findSectionIndex(['application type'], -1) !== -1 || $findSectionIndex(['declarations'], -1) !== -1 || $findSectionIndex(['applicant fee & signature'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>Accreditation Confirmation</h5><small>Application types, signed declarations and fees</small></div>
        
        @if($hcbBasic)
            <div class="px-3 pb-3 border-bottom">
                <h6 class="text-success mb-2 fw-bold">{{ $getSectionTitle($secAppType, 'Application Type') }}</h6>
                @php
                    $appTypeFields = $nonEmpty([
                        $getFieldLabel($secAppType, 0, 'New Accreditation') => $hcbBasic->new_accreditation ? 'Yes' : 'No',
                        $getFieldLabel($secAppType, 1, 'Extension of Scope') => $hcbBasic->extension_scope ? 'Yes' : 'No',
                    ]);
                @endphp
                <div class="pnac-detail-grid">
                    @foreach($appTypeFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($hcbDecl)
            <div class="mt-3 px-3 pb-3 border-bottom">
                <h6 class="text-success mb-2 fw-bold">{{ $getSectionTitle($secDecl, 'Declarations') }}</h6>
                @php
                    $declarationFields = $nonEmpty([
                        $getFieldLabel($secDecl, 0, 'Quality Manual Enclosed') => $hcbDecl->quality_manual_confirmed ? 'Yes' : 'No',
                        $getFieldLabel($secDecl, 1, 'Agreed to Terms') => $hcbDecl->declaration_accepted ? 'Accepted' : 'Not Accepted',
                    ]);
                @endphp
                <div class="pnac-detail-grid">
                    @foreach($declarationFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($hcbDecl)
            <div class="mt-3 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">{{ $getSectionTitle($secFeeSign, 'Applicant Fee & Signature') }}</h6>
                @php
                    $feeSignFields = $nonEmpty([
                        $getFieldLabel($secFeeSign, 0, 'Applicant Fee (PKR)') => $hcbDecl->applicant_fee_amount,
                        $getFieldLabel($secFeeSign, 1, 'Signed By') => $hcbDecl->signed_by,
                        $getFieldLabel($secFeeSign, 2, 'Date') => $hcbDecl->signed_date ? \Carbon\Carbon::parse($hcbDecl->signed_date)->format('d M Y') : '—',
                    ]);
                @endphp
                <div class="pnac-detail-grid">
                    @foreach($feeSignFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    @endif

@elseif($category === 'Inspection Bodies')
    @php
        $ibOrg = $customDetails['org'];
        $ibDecl = $customDetails['declaration'];

        $ibOrgIndex = $findSectionIndex(['inspection body information', 'about yourself'], 0);
        $ibStaffIndex = $findSectionIndex(['about your staff', 'staff information'], 1);
        $ibScopeIndex = $findSectionIndex(['scope of inspection', 'inspection scope'], 2);
        $ibDeclIndex = $findSectionIndex(['declaration', 'declarations'], 3);
    @endphp

    <!-- Step 1: Inspection Body Information -->
    @if(!$formSchema || $findSectionIndex(['inspection body information', 'about yourself'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($ibOrgIndex, 'Step 1: Inspection Body Information') }}</h5><small>General structure and registration details</small></div>
        @if($ibOrg)
            @php
                $ibOrgFields = $nonEmpty([
                    $getFieldLabel($ibOrgIndex, 0, 'Inspection Body Name') => $ibOrg->inspection_body_name,
                    $getFieldLabel($ibOrgIndex, 1, 'Address') => $ibOrg->address,
                    $getFieldLabel($ibOrgIndex, 2, 'Postal Code') => $ibOrg->postcode,
                    $getFieldLabel($ibOrgIndex, 3, 'Telephone') => $ibOrg->telephone,
                    $getFieldLabel($ibOrgIndex, 4, 'Fax') => $ibOrg->fax,
                    $getFieldLabel($ibOrgIndex, 5, 'Contact Person') => $ibOrg->contact_name,
                    $getFieldLabel($ibOrgIndex, 6, 'Designation') => $ibOrg->designation,
                    $getFieldLabel($ibOrgIndex, 7, 'Contact Address') => $ibOrg->contact_address,
                    $getFieldLabel($ibOrgIndex, 8, 'Contact Postcode') => $ibOrg->contact_postcode,
                    $getFieldLabel($ibOrgIndex, 9, 'Contact Tel') => $ibOrg->contact_tel,
                    $getFieldLabel($ibOrgIndex, 10, 'Contact Fax') => $ibOrg->contact_fax,
                    $getFieldLabel($ibOrgIndex, 11, 'Contact Email') => $ibOrg->contact_email,
                    $getFieldLabel($ibOrgIndex, 12, 'New Accreditation') => $ibOrg->new_accreditation ? 'Yes' : 'No',
                    $getFieldLabel($ibOrgIndex, 13, 'Extension of Scope') => $ibOrg->extension_scope ? 'Yes' : 'No',
                    $getFieldLabel($ibOrgIndex, 14, 'Parent Organization') => $ibOrg->parent_organization,
                    $getFieldLabel($ibOrgIndex, 15, 'Relationship') => $ibOrg->relationship,
                    $getFieldLabel($ibOrgIndex, 16, 'Parent Address') => $ibOrg->parent_address,
                    $getFieldLabel($ibOrgIndex, 17, 'Parent Postcode') => $ibOrg->parent_postcode,
                    $getFieldLabel($ibOrgIndex, 18, 'Parent Tel') => $ibOrg->parent_tel,
                    $getFieldLabel($ibOrgIndex, 19, 'Parent Fax') => $ibOrg->parent_fax,
                    $getFieldLabel($ibOrgIndex, 20, 'Invoice Recipient') => $ibOrg->invoice_organization,
                    $getFieldLabel($ibOrgIndex, 21, 'Invoice Address') => $ibOrg->invoice_address,
                    $getFieldLabel($ibOrgIndex, 22, 'Invoice Postcode') => $ibOrg->invoice_postcode,
                    $getFieldLabel($ibOrgIndex, 23, 'Invoice Tel') => $ibOrg->invoice_tel,
                    $getFieldLabel($ibOrgIndex, 24, 'Invoice Fax') => $ibOrg->invoice_fax,
                    $getFieldLabel($ibOrgIndex, 25, 'Date of Establishment') => $ibOrg->date_of_establishment ? \Carbon\Carbon::parse($ibOrg->date_of_establishment)->format('d M Y') : '—',
                    $getFieldLabel($ibOrgIndex, 26, 'Legal Status') => $ibOrg->legal_status,
                    $getFieldLabel($ibOrgIndex, 27, 'Outside Pakistan') => $ibOrg->outside_pakistan,
                    $getFieldLabel($ibOrgIndex, 28, 'Countries Description') => $ibOrg->countries_description,
                    $getFieldLabel($ibOrgIndex, 29, 'Inspection Main Activity') => $ibOrg->inspection_main_activity,
                    $getFieldLabel($ibOrgIndex, 30, 'Activity Description') => $ibOrg->activity_description,
                    $getFieldLabel($ibOrgIndex, 31, 'Inspection Body Type') => $ibOrg->body_type,
                    'Consultant Name' => $ibOrg->consultant_name,
                    'Consultant Organization' => $ibOrg->consultant_organization,
                    'Consultant Address' => $ibOrg->consultant_address,
                    'Consultant Postcode' => $ibOrg->consultant_postcode,
                    'Consultant Tel' => $ibOrg->consultant_tel,
                    'Consultant Fax' => $ibOrg->consultant_fax,
                    'Consultant Email' => $ibOrg->consultant_email,
                ]);
            @endphp
            @if(count($ibOrgFields))
                <div class="pnac-detail-grid">
                    @foreach($ibOrgFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No inspection body details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 2: About Your Staff -->
    @if(!$formSchema || $findSectionIndex(['about your staff', 'staff information'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($ibStaffIndex, 'Step 2: About Your Staff') }}</h5><small>Technical, managerial, and inspector details</small></div>
        @if(count($customDetails['staff']))
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Key Staff Members</h6>
                <div class="pnac-table-wrap">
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
                            @foreach($customDetails['staff'] as $row)
                                <tr>
                                    <td><strong>{{ pnacValue($row->role) }}</strong></td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualifications) }}</td>
                                    <td>{{ pnacValue($row->experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['inspectors']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Permanent Inspectors</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Name</th>
                                <th>Qualification</th>
                                <th>Inspection Field</th>
                                <th>Inspection Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['inspectors'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualification) }}</td>
                                    <td>{{ pnacValue($row->inspection_field) }}</td>
                                    <td>{{ pnacValue($row->inspection_experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['freelance_inspectors']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Freelance / Subcontracted Inspectors</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Name</th>
                                <th>Qualification</th>
                                <th>Inspection Field</th>
                                <th>Inspection Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['freelance_inspectors'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualification) }}</td>
                                    <td>{{ pnacValue($row->inspection_field) }}</td>
                                    <td>{{ pnacValue($row->inspection_experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['staff']) && !count($customDetails['inspectors']) && !count($customDetails['freelance_inspectors']))
            <div class="pnac-empty-state">No staff details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 3: Scope of Inspection & Equipment -->
    @if(!$formSchema || $findSectionIndex(['scope of inspection', 'inspection scope'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($ibScopeIndex, 'Step 3: Scope of Inspection & Equipment') }}</h5><small>Inspection dynamic items and major equipment</small></div>
        @if(count($customDetails['scopes']))
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Inspection Items / Methods</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Description of Inspection</th>
                                <th>Type & Range</th>
                                <th>Methods / Procedures</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['scopes'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->description_of_inspection) }}</td>
                                    <td>{{ pnacValue($row->type_and_range) }}</td>
                                    <td>{{ pnacValue($row->methods_and_procedures) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['equipment']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Equipment List</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Equipment Name</th>
                                <th>Calibration Organization</th>
                                <th>Calibration Frequency</th>
                                <th>Last Calibration Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['equipment'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->equipment_name) }}</td>
                                    <td>{{ pnacValue($row->calibration_organization ?? '—') }}</td>
                                    <td>{{ pnacValue($row->calibration_frequency ?? '—') }}</td>
                                    <td>{{ $row->last_calibration_date ? \Carbon\Carbon::parse($row->last_calibration_date)->format('d M Y') : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['scopes']) && !count($customDetails['equipment']))
            <div class="pnac-empty-state">No scope or equipment details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 4: Declarations -->
    @if(!$formSchema || $findSectionIndex(['declaration', 'declarations'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($ibDeclIndex, 'Step 4: Declarations') }}</h5><small>Signed declarations and criteria compliance</small></div>
        @if($ibDecl)
            @php
                $ibDeclFields = $nonEmpty([
                    $getFieldLabel($ibDeclIndex, 0, 'Type A body') => $ibDecl->type_a ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 1, 'Type B body') => $ibDecl->type_b ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 2, 'Type C body') => $ibDecl->type_c ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 3, 'Complies with ISO17020') => $ibDecl->iso17020_compliance ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 4, 'Agrees to Assessment Terms') => $ibDecl->assessment_understanding ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 5, 'Enclosed Signed Agreement') => $ibDecl->agreement_acceptance ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 6, 'Quality Manual Attached') => $ibDecl->quality_manual_attached ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 7, 'Document Review Attached') => $ibDecl->document_review_attached ? 'Yes' : 'No',
                    $getFieldLabel($ibDeclIndex, 8, 'Applicant Fee') => $ibDecl->applicant_fee,
                    $getFieldLabel($ibDeclIndex, 9, 'Signatory Name') => $ibDecl->declaration_name,
                    $getFieldLabel($ibDeclIndex, 10, 'Signature Date') => $ibDecl->declaration_date ? \Carbon\Carbon::parse($ibDecl->declaration_date)->format('d M Y') : '—',
                ]);
            @endphp
            @if(count($ibDeclFields))
                <div class="pnac-detail-grid">
                    @foreach($ibDeclFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No declaration details have been provided.</div>
        @endif
    </div>
    @endif

@elseif($category === 'Medical Laboratories')
    @php
        $mlabOrg = $customDetails['org'];
        $mlabCalib = $customDetails['calibration_system'];
        $mlabIso = $customDetails['iso_compliance'];
        $mlabDecl = $customDetails['declaration'];

        $mlabOrgIndex = $findSectionIndex(['organisation', 'about yourself', 'about yourselves'], 0);
        $mlabStaffIndex = $findSectionIndex(['technical management', 'about your staff'], 1);
        $mlabScopeIndex = $findSectionIndex(['test scope', 'scope of tests'], 4);
        $mlabCalibIndex = $findSectionIndex(['calibration system', 'quality system', 'about your quality system'], 8);
        $mlabApprovalsIndex = $findSectionIndex(['other approvals'], 10);
        $mlabDeclIndex = $findSectionIndex(['declaration', 'declarations'], 11);
    @endphp

    <!-- Step 1: Organisation -->
    @if(!$formSchema || $findSectionIndex(['organisation', 'about yourself'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabOrgIndex, 'Step 1: Organisation') }}</h5><small>Organisation Structure and Contact details</small></div>
        @if($mlabOrg)
            @php
                $mlabOrgFields = $nonEmpty([
                    $getFieldLabel($mlabOrgIndex, 0, 'Contact Title/Name') => trim(($mlabOrg->title ?? '') . ' ' . ($mlabOrg->contact_name ?? '')),
                    $getFieldLabel($mlabOrgIndex, 2, 'Contact Designation') => $mlabOrg->contact_designation,
                    $getFieldLabel($mlabOrgIndex, 3, 'Contact Address') => $mlabOrg->contact_address,
                    $getFieldLabel($mlabOrgIndex, 4, 'Contact Telephone') => $mlabOrg->contact_tel,
                    $getFieldLabel($mlabOrgIndex, 5, 'Contact Fax') => $mlabOrg->contact_fax,
                    $getFieldLabel($mlabOrgIndex, 6, 'Contact Email') => $mlabOrg->contact_email,
                    $getFieldLabel($mlabOrgIndex, 7, 'Contact Mobile') => $mlabOrg->contact_mobile,
                    $getFieldLabel($mlabOrgIndex, 8, 'Parent Organisation') => $mlabOrg->parent_organisation,
                    $getFieldLabel($mlabOrgIndex, 9, 'Parent Relationship') => $mlabOrg->parent_relationship,
                    $getFieldLabel($mlabOrgIndex, 11, 'Parent Address') => $mlabOrg->parent_address,
                    $getFieldLabel($mlabOrgIndex, 12, 'Parent Postcode') => $mlabOrg->parent_postcode,
                    $getFieldLabel($mlabOrgIndex, 13, 'Parent Tel') => $mlabOrg->parent_tel,
                    $getFieldLabel($mlabOrgIndex, 14, 'Parent Fax') => $mlabOrg->parent_fax,
                    $getFieldLabel($mlabOrgIndex, 21, 'Invoice Organisation') => $mlabOrg->invoice_organisation,
                    $getFieldLabel($mlabOrgIndex, 22, 'Invoice Address') => $mlabOrg->invoice_address,
                    $getFieldLabel($mlabOrgIndex, 23, 'Invoice Postcode') => $mlabOrg->invoice_postcode,
                    $getFieldLabel($mlabOrgIndex, 24, 'Invoice Tel') => $mlabOrg->invoice_tel,
                    $getFieldLabel($mlabOrgIndex, 25, 'Invoice Fax') => $mlabOrg->invoice_fax,
                    $getFieldLabel($mlabOrgIndex, 15, 'Ownership Type') => $mlabOrg->ownership_type,
                    $getFieldLabel($mlabOrgIndex, 16, 'Registration No') => $mlabOrg->registration_no,
                    $getFieldLabel($mlabOrgIndex, 17, 'Ownership Other Describe') => $mlabOrg->ownership_other_description,
                    $getFieldLabel($mlabOrgIndex, 18, 'Testing Main Activity') => $mlabOrg->testing_main_activity,
                    $getFieldLabel($mlabOrgIndex, 19, 'Main Activity Description') => $mlabOrg->main_activity_description,
                    'Consultant Name' => $mlabOrg->consultant_name,
                    'Consultant Organisation' => $mlabOrg->consultant_organisation,
                    'Consultant Address' => $mlabOrg->consultant_address,
                    'Consultant Postcode' => $mlabOrg->consultant_postcode,
                    'Consultant Tel' => $mlabOrg->consultant_tel,
                    'Consultant Fax' => $mlabOrg->consultant_fax,
                    'Consultant Email' => $mlabOrg->consultant_email,
                    'Has Permanent Facility' => $mlabOrg->facility_permanent,
                    'Has Sample Collection Center' => $mlabOrg->facility_sample_collection,
                    'Has Temporary Facility' => $mlabOrg->facility_temporary,
                    'Has Mobile Laboratory' => $mlabOrg->facility_mobile,
                    'Testing Fields' => is_array(json_decode($mlabOrg->fields_of_testing)) ? implode(', ', json_decode($mlabOrg->fields_of_testing)) : $mlabOrg->fields_of_testing,
                    'Other Testing Field' => $mlabOrg->other_field,
                ]);
            @endphp
            @if(count($mlabOrgFields))
                <div class="pnac-detail-grid">
                    @foreach($mlabOrgFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No organisation details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 2: Technical Management, QM, and Staff -->
    @if(!$formSchema || $findSectionIndex(['technical management', 'about your staff'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabStaffIndex, 'Step 2: Technical Management, QM, and Staff') }}</h5><small>Technical managers, Quality manager, and Lab staff</small></div>
        @if(count($customDetails['technical_management']))
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Technical Management</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Name & Designation</th>
                                <th>Qualifications</th>
                                <th>Experience</th>
                                <th>Authorized Area</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['technical_management'] as $row)
                                <tr>
                                    <td><strong>{{ pnacValue($row->department) }}</strong></td>
                                    <td>{{ pnacValue($row->name_designation) }}</td>
                                    <td>{{ pnacValue($row->qualification) }}</td>
                                    <td>{{ pnacValue($row->experience) }}</td>
                                    <td>{{ pnacValue($row->authorized_area) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['quality_manager']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Quality Managers</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Name</th>
                                <th>Qualifications</th>
                                <th>Experience</th>
                                <th>Training Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['quality_manager'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualification) }}</td>
                                    <td>{{ pnacValue($row->experience) }}</td>
                                    <td>{{ pnacValue($row->training) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['lab_staff']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Lab Staff Details</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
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
                            @foreach($customDetails['lab_staff'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->section_name) }}</td>
                                    <td>{{ pnacValue($row->section_leader) }}</td>
                                    <td>{{ pnacValue($row->qualification) }}</td>
                                    <td>{{ pnacValue($row->experience) }}</td>
                                    <td>{{ pnacValue($row->authorized_area) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['technical_management']) && !count($customDetails['quality_manager']) && !count($customDetails['lab_staff']))
            <div class="pnac-empty-state">No staff details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 3: Test Scope, Equipment, Reference Materials, & PT -->
    @if(!$formSchema || $findSectionIndex(['test scope', 'calibration system'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabScopeIndex, 'Step 3: Test Scope, Equipment, Reference Materials, & PT') }}</h5><small>Scope, instruments, RM, and proficiency testing</small></div>
        @if(count($customDetails['scopes']))
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Scope of Tests</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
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
                            @foreach($customDetails['scopes'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->sample_type) }}</td>
                                    <td>{{ pnacValue($row->test_type) }}</td>
                                    <td>{{ pnacValue($row->range) }}</td>
                                    <td>{{ pnacValue($row->detection_limit) }}</td>
                                    <td>{{ pnacValue($row->uncertainty) }}</td>
                                    <td>{{ pnacValue($row->standard_method) }}</td>
                                    <td>{{ pnacValue($row->equipment_used) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['equipment']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Equipment List</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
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
                            @foreach($customDetails['equipment'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->equipment_name) }}</td>
                                    <td>{{ pnacValue($row->model) }}</td>
                                    <td>{{ pnacValue($row->capacity) }}</td>
                                    <td>{{ pnacValue($row->detection_limit) }}</td>
                                    <td>
                                        Last: {{ $row->calibration_date ? \Carbon\Carbon::parse($row->calibration_date)->format('d M Y') : '—' }} <br>
                                        Next: {{ $row->next_calibration ? \Carbon\Carbon::parse($row->next_calibration)->format('d M Y') : '—' }}
                                    </td>
                                    <td>{{ pnacValue($row->usage) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['reference_materials']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Reference Materials</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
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
                            @foreach($customDetails['reference_materials'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->supplier) }}</td>
                                    <td>{{ $row->expiry ? \Carbon\Carbon::parse($row->expiry)->format('d M Y') : '—' }}</td>
                                    <td>{{ pnacValue($row->traceability) }}</td>
                                    <td>{{ pnacValue($row->purpose) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['proficiency_testing']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Proficiency Testing Participation</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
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
                            @foreach($customDetails['proficiency_testing'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->sample_type) }}</td>
                                    <td>{{ pnacValue($row->test) }}</td>
                                    <td>{{ $row->date ? \Carbon\Carbon::parse($row->date)->format('d M Y') : '—' }}</td>
                                    <td>{{ pnacValue($row->organizing_body) }}</td>
                                    <td>{{ pnacValue($row->z_score) }}</td>
                                    <td>{{ pnacValue($row->corrective_action) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['scopes']) && !count($customDetails['equipment']) && !count($customDetails['reference_materials']) && !count($customDetails['proficiency_testing']))
            <div class="pnac-empty-state">No scope, RM, or PT details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 4: Calibration System & ISO Compliance -->
    @if(!$formSchema || $findSectionIndex(['calibration system', 'iso compliance'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabCalibIndex, 'Step 4: Calibration System & ISO Compliance') }}</h5><small>Compliance details and calibration procedures</small></div>
        @if($mlabCalib)
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Calibration System Info</h6>
                @php
                    $csFields = $nonEmpty([
                        'Calibration Program Exists' => $mlabCalib->calibration_program_exists,
                        'Calibration Program Comment' => $mlabCalib->calibration_program_comment,
                        'Record Maintained' => $mlabCalib->record_maintained,
                        'Record Maintained Comment' => $mlabCalib->record_maintained_comment,
                        'Facilities Adequate' => $mlabCalib->facilities_adequate,
                        'Facilities Comment' => $mlabCalib->facilities_adequate_comment,
                        'Internal Procedure Exists' => $mlabCalib->internal_procedure_exists,
                        'Internal Procedure Comment' => $mlabCalib->internal_procedure_comment,
                        'Traceability to National Standards via PNAC' => $mlabCalib->traceability_pnac,
                        'Traceability Comment' => $mlabCalib->traceability_pnac_comment,
                        'Other Traceability Details' => $mlabCalib->traceability_other,
                        'In-House Calibration Performed' => $mlabCalib->in_house_calibration,
                        'In-House Uncertainty Identified' => $mlabCalib->in_house_uncertainty_identified,
                        'Uncertainties Incorporated in Test Results' => $mlabCalib->in_house_uncertainty_incorporated,
                    ]);
                @endphp
                @if(count($csFields))
                    <div class="pnac-detail-grid">
                        @foreach($csFields as $label => $value)
                            <div class="pnac-detail-item">
                                <span class="pnac-detail-label">{{ $label }}</span>
                                <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if($mlabIso)
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">ISO 15189 and PNAC Compliance</h6>
                <div class="pnac-qa">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <strong>Complies with ISO 15189 and PNAC requirements?</strong>
                        <span class="badge {{ strtolower(trim($mlabIso->complies)) === 'yes' ? 'badge-success' : 'badge-secondary' }}">{{ strtoupper($mlabIso->complies) }}</span>
                    </div>
                    @if(filled($mlabIso->non_compliance_areas))
                        <div class="text-danger mt-2 small">Non-compliance details: {{ $mlabIso->non_compliance_areas }}</div>
                    @endif
                </div>
            </div>
        @endif

        @if(!$mlabCalib && !$mlabIso)
            <div class="pnac-empty-state">No compliance details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 5: Other Approvals -->
    @if(!$formSchema || $findSectionIndex(['other approvals'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabApprovalsIndex, 'Step 5: Other Approvals') }}</h5><small>Approval bodies and certificates</small></div>
        @if(count($customDetails['other_approvals']))
            <div class="pnac-table-wrap">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>Approval Body Name</th>
                            <th>Scope of Approval</th>
                            <th>Certificate No</th>
                            <th>Validity Period</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customDetails['other_approvals'] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ pnacValue($row->body_name) }}</td>
                                <td>{{ pnacValue($row->scope) }}</td>
                                <td>{{ pnacValue($row->certificate_no) }}</td>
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
            <div class="pnac-empty-state">No other approvals have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 6: Declarations -->
    @if(!$formSchema || $findSectionIndex(['declaration', 'declarations'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($mlabDeclIndex, 'Step 6: Declarations') }}</h5><small>Fee details and signature confirmation</small></div>
        @if($mlabDecl)
            @php
                $mlabDeclFields = $nonEmpty([
                    $getFieldLabel($mlabDeclIndex, 0, 'Application Types') => is_array(json_decode($mlabDecl->application_types)) ? implode(', ', json_decode($mlabDecl->application_types)) : $mlabDecl->application_types,
                    $getFieldLabel($mlabDeclIndex, 1, 'Other Type') => $mlabDecl->other_type,
                    $getFieldLabel($mlabDeclIndex, 2, 'Conforms with PNAC Agreement') => $mlabDecl->agreement_accepted ? 'Yes' : 'No',
                    $getFieldLabel($mlabDeclIndex, 3, 'Fee Details') => $mlabDecl->fee,
                    $getFieldLabel($mlabDeclIndex, 4, 'Signed By') => $mlabDecl->signed_by,
                    $getFieldLabel($mlabDeclIndex, 5, 'Signed Date') => $mlabDecl->signed_date ? \Carbon\Carbon::parse($mlabDecl->signed_date)->format('d M Y') : '—',
                ]);
            @endphp
            @if(count($mlabDeclFields))
                <div class="pnac-detail-grid">
                    @foreach($mlabDeclFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No declaration details have been provided.</div>
        @endif
    </div>
    @endif

@elseif($category === 'Certification Bodies')
    @php
        $cbContact = $customDetails['contact'];
        $cbParent = $customDetails['parent'];
        $cbInvoice = $customDetails['invoice'];
        $cbDecl = $customDetails['declaration'];

        $cbContactIndex = $findSectionIndex(['contact information', 'about yourself', 'basic information'], 0);
        $cbParentIndex = $findSectionIndex(['parent organization', 'about yourselves'], 1);
        $cbStaffIndex = $findSectionIndex(['staff & management', 'about your staff', 'staff information'], 2);
        $cbScopeIndex = $findSectionIndex(['requested scopes', 'scope of application'], 3);
        $cbComplianceIndex = $findSectionIndex(['quality system', 'non-compliance'], 4);
        $cbDeclIndex = $findSectionIndex(['declaration', 'declarations'], 5);
    @endphp

    <!-- Step 1: Contact Information -->
    @if(!$formSchema || $findSectionIndex(['contact information', 'about yourself', 'basic information'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbContactIndex, 'Step 1: Contact Information') }}</h5><small>Organization and primary contact details</small></div>
        @if($cbContact)
            @php
                $cbContactFields = $nonEmpty([
                    'Certification Body Name' => $cbContact->certification_body_name,
                    'Address' => $cbContact->address,
                    'Postal Code' => $cbContact->postcode,
                    'Telephone' => $cbContact->telephone,
                    'Fax' => $cbContact->fax,
                    'Contact Name' => $cbContact->contact_name,
                    'Designation' => $cbContact->designation,
                    'Contact Address' => $cbContact->contact_address,
                    'Contact Postcode' => $cbContact->contact_postcode,
                    'Contact Tel' => $cbContact->contact_tel,
                    'Contact Fax' => $cbContact->contact_fax,
                    'Contact Email' => $cbContact->email,
                    'New Accreditation' => $cbContact->new_accreditation ? 'Yes' : 'No',
                    'Extension of Scope' => $cbContact->extension_scope ? 'Yes' : 'No',
                ]);
            @endphp
            @if(count($cbContactFields))
                <div class="pnac-detail-grid">
                    @foreach($cbContactFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No contact details have been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No contact details have been provided.</div>
        @endif

        @if(count($customDetails['sub_offices']))
            <div class="mt-4 px-3 pb-3">
                <h6 class="text-success mb-3 fw-bold">Sub Offices</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Office Name</th>
                                <th>City</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['sub_offices'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->office_name) }}</td>
                                    <td>{{ pnacValue($row->city) }}</td>
                                    <td>{{ pnacValue($row->address) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
    @endif

    <!-- Step 2: About Parent Organization & Invoice Details -->
    @if(!$formSchema || $findSectionIndex(['parent organization', 'about yourselves'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbParentIndex, 'Step 2: Parent Organization & Invoice Details') }}</h5><small>Parent company and billing details</small></div>
        @if($cbParent)
            @php
                $cbParentFields = $nonEmpty([
                    'Parent Organization Name' => $cbParent->parent_organization,
                    'Relationship' => $cbParent->relationship,
                    'Address' => $cbParent->address,
                    'Postcode' => $cbParent->postcode,
                    'Telephone' => $cbParent->telephone,
                    'Fax' => $cbParent->fax,
                    'Ownership Type' => $cbParent->ownership_type,
                    'Ownership Other Description' => $cbParent->ownership_other_description,
                    'Main Activity' => $cbParent->main_activity,
                    'Main Activity Description' => $cbParent->main_activity_description,
                ]);
            @endphp
            @if(count($cbParentFields))
                <div class="pnac-detail-grid">
                    @foreach($cbParentFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        @if($cbInvoice)
            <div class="mt-4 px-3 pb-3 border-top pt-3">
                <h6 class="text-success mb-3 fw-bold">Invoicing Details</h6>
                @php
                    $cbInvoiceFields = $nonEmpty([
                        'Invoicing Organization' => $cbInvoice->organization,
                        'Invoicing Address' => $cbInvoice->address,
                        'Invoicing Postcode' => $cbInvoice->postcode,
                        'Invoicing Telephone' => $cbInvoice->telephone,
                        'Invoicing Fax' => $cbInvoice->fax,
                    ]);
                @endphp
                @if(count($cbInvoiceFields))
                    <div class="pnac-detail-grid">
                        @foreach($cbInvoiceFields as $label => $value)
                            <div class="pnac-detail-item">
                                <span class="pnac-detail-label">{{ $label }}</span>
                                <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if(!$cbParent && !$cbInvoice)
            <div class="pnac-empty-state">No parent organization or invoicing details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 3: Staff & Management -->
    @if(!$formSchema || $findSectionIndex(['staff & management', 'about your staff', 'staff information'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbStaffIndex, 'Step 3: Staff & Management') }}</h5><small>Key personnel, permanent auditors, freelance auditors, and authorized persons</small></div>
        
        @if(count($customDetails['authorized']))
            <div class="px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Authorized Representatives</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Title</th>
                                <th>Name</th>
                                <th>Position</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['authorized'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->title) }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->position) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['staff_roles']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Key Staff Roles</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Name</th>
                                <th>Qualifications</th>
                                <th>Relevant Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['staff_roles'] as $row)
                                <tr>
                                    <td><strong>{{ pnacValue($row->role) }}</strong></td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualifications) }}</td>
                                    <td>{{ pnacValue($row->relevant_experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['permanent_auditors']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Permanent Auditors</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Name</th>
                                <th>Qualifications</th>
                                <th>Auditing Field</th>
                                <th>Audit Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['permanent_auditors'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualifications) }}</td>
                                    <td>{{ pnacValue($row->auditing_field) }}</td>
                                    <td>{{ pnacValue($row->audit_experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['freelance_auditors']))
            <div class="mt-4 px-3 pb-2">
                <h6 class="text-success mb-2 fw-bold">Freelance / Subcontracted Auditors</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Name</th>
                                <th>Qualifications</th>
                                <th>Auditing Field</th>
                                <th>Audit Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['freelance_auditors'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->name) }}</td>
                                    <td>{{ pnacValue($row->qualifications) }}</td>
                                    <td>{{ pnacValue($row->auditing_field) }}</td>
                                    <td>{{ pnacValue($row->audit_experience) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['authorized']) && !count($customDetails['staff_roles']) && !count($customDetails['permanent_auditors']) && !count($customDetails['freelance_auditors']))
            <div class="pnac-empty-state">No staff details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 4: Requested Scopes -->
    @if(!$formSchema || $findSectionIndex(['requested scopes', 'scope of application'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbScopeIndex, 'Step 4: Requested Scopes') }}</h5><small>Scope types and management systems requested for accreditation</small></div>
        @if(count($customDetails['requested_scopes']))
            <div class="pnac-table-wrap">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>S#</th>
                            <th>Scope Type</th>
                            <th>Scope / Standard Name</th>
                            <th>Other Management System</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customDetails['requested_scopes'] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ pnacValue($row->scope_type) }}</td>
                                <td>{{ pnacValue($row->scope_name) }}</td>
                                <td>{{ pnacValue($row->other_management_system) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="pnac-empty-state">No scope details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 5: Quality System & Other Approvals -->
    @if(!$formSchema || $findSectionIndex(['quality system', 'compliance'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbComplianceIndex, 'Step 5: Quality System & Other Approvals') }}</h5><small>Compliances, non-compliances, and other registrations</small></div>
        
        @if(count($customDetails['non_compliance']))
            <div class="px-3 pb-2">
                <h6 class="text-danger mb-3 fw-bold">Non-Compliances Identified</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Complies</th>
                                <th>Area of Non-Compliance</th>
                                <th>Rectification Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['non_compliance'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->complies) }}</td>
                                    <td>{{ pnacValue($row->area_of_non_compliance) }}</td>
                                    <td>{{ $row->rectification_date ? \Carbon\Carbon::parse($row->rectification_date)->format('d M Y') : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(count($customDetails['other_approvals']))
            <div class="mt-4 px-3 pb-2 border-top pt-3">
                <h6 class="text-success mb-3 fw-bold">Other Approvals</h6>
                <div class="pnac-table-wrap">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>S#</th>
                                <th>Approval Body</th>
                                <th>Address</th>
                                <th>Scope</th>
                                <th>Certificate No</th>
                                <th>Validity Period</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDetails['other_approvals'] as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ pnacValue($row->approval_body_name) }}</td>
                                    <td>{{ pnacValue($row->address) }}</td>
                                    <td>{{ pnacValue($row->scope) }}</td>
                                    <td>{{ pnacValue($row->certificate_number) }}</td>
                                    <td>
                                        {{ $row->start_date ? \Carbon\Carbon::parse($row->start_date)->format('d M Y') : '—' }} to 
                                        {{ $row->expiry_date ? \Carbon\Carbon::parse($row->expiry_date)->format('d M Y') : '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if(!count($customDetails['non_compliance']) && !count($customDetails['other_approvals']))
            <div class="pnac-empty-state">No quality system or other approval details have been provided.</div>
        @endif
    </div>
    @endif

    <!-- Step 6: Declarations -->
    @if(!$formSchema || $findSectionIndex(['declaration', 'declarations'], -1) !== -1)
    <div class="pnac-section-card card">
        <div class="pnac-section-header"><h5>{{ $getSectionTitle($cbDeclIndex, 'Step 6: Declarations') }}</h5><small>Signed declarations and fee confirmation</small></div>
        @if($cbDecl)
            @php
                $cbDeclFields = $nonEmpty([
                    'Declaration Accepted' => $cbDecl->declaration_accepted ? 'Yes' : 'No',
                    'Applicant Fee Amount' => $cbDecl->applicant_fee_amount,
                    'Digital Signature Name' => $cbDecl->digital_signature_name,
                    'Signature Date' => $cbDecl->signed_date ? \Carbon\Carbon::parse($cbDecl->signed_date)->format('d M Y') : '—',
                ]);
            @endphp
            @if(count($cbDeclFields))
                <div class="pnac-detail-grid">
                    @foreach($cbDeclFields as $label => $value)
                        <div class="pnac-detail-item">
                            <span class="pnac-detail-label">{{ $label }}</span>
                            <div class="pnac-detail-value">{{ pnacValue($value) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="pnac-empty-state">No data has been provided.</div>
            @endif
        @else
            <div class="pnac-empty-state">No declaration details have been provided.</div>
        @endif
    </div>
    @endif

@endif
