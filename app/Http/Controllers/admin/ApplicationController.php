<?php

namespace App\Http\Controllers\admin;

use App\Factories\ScopeFetcher;
use App\Http\Controllers\Controller;
use App\Models\ApplicationForLab;
use App\Models\ApplicationForm;
use App\Models\ApplicationStatus;
use App\Models\ApplicationTransfer;
use App\Models\AssessmentPlan;
use App\Models\CertificationBody;
use App\Models\CertificationDeclaration;
use App\Models\CertificationGeneral;
use App\Models\Document;
use App\Models\HalalCertificationBody;
use App\Models\InspectionBody;
use App\Models\MedicalLaboratory;
use App\Models\MessageToCab;
use App\Models\PersonnelCertification;
use App\Models\ProductCertification;
use App\Models\ProficiencyTesting;
use App\Models\Role;
use App\Models\Scheme;
use App\Models\User;
use App\Models\UserAccount;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view application')->only(['applicationIndex']);
        // $this->middleware('permission:forward application')->only(['categoryFilter']);
        $this->middleware('permission:view application')->only(['categoryFilter']);
        // $this->middleware(['permission:view Application'])->only(['applicationIndex']);
        // $this->middleware('permission:delete Application')->only(['applicationDestroy']);
    }

    public function applicationIndex()
    {
        $schemes = Scheme::all();
        // dd($schemes);
        $user = Auth::user();
        $pendingCount = 0;
        $approvalCount = 0;
        $userRole = auth()->user()->role_id;

        $assessmentPlans = AssessmentPlan::with([
            'latestTransfers',
            'assessmentType',
            'cabCycle',
            'general',
            'assesssorUser',
        ])->get()->filter(function ($assessment) use ($userRole, &$approvalCount) {
            $transfer = $assessment->latestTransfers;

            if ($transfer && $transfer->to_role === $userRole) {
                if ($assessment->general && $assessment->status === 0) {
                    $approvalCount++;
                }

                return true;
            }

            return false;
        });
        // dd($approvalCount);

        if ($user->role_id == 'superadmin' || $user->role_id == 'QMR') {
            $certificationsRaw = CertificationGeneral::withWhereHas('declaration', function ($query) {
                $query->where('status', 'submited');
            })->get();

            // Exclude categories that have their own dedicated tables & routes.
            // These are handled via $normalizedCustom (cb_applications, inspection_body_applications, etc.)
            // and must NOT appear here with a certification_generals.id, as that would cause wrong routing.
            $customSchemeCategories = [
                'Certification Bodies',
                'Inspection Bodies',
                'Halal Certification Bodies',
                'Medical Laboratories',
            ];

            $normalizedGenerals = collect($certificationsRaw)
                ->filter(fn($item) => !in_array($item->category, $customSchemeCategories))
                ->map(function ($item) {
                return (object) [
                    'id'          => $item->id,
                    'detail_id'   => $item->id,
                    'source_type' => 'general',
                    'cab_name'    => $item->cab_name,
                    'address'     => $item->address,
                    'telephone'   => $item->telephone,
                    'email'       => $item->email,
                    'city'        => $item->city,
                    'created_at'  => $item->created_at,
                    'category'    => $item->category,
                ];
            })->values();


            $labApplications = ApplicationForLab::with('certificationGeneral')->get()->filter(function ($lab) {
                $category = $lab->certificationGeneral->category ?? $lab->category;
                return !in_array($category, [
                    'Certification Bodies',
                    'Inspection Bodies',
                    'Halal Certification Bodies',
                    'Medical Laboratories',
                ], true);
            });
            $normalizedLabs = collect($labApplications)->map(function ($item) {
                $general = $item->certificationGeneral;
                $cabName = $general->cab_name ?? $item->organisation ?? $item->contact_name ?? null;
                $address = $general->address ?? $item->address_laboratory ?? $item->person_address ?? null;
                $telephone = $general->telephone ?? $item->tel ?? $item->person_tel ?? null;
                $email = $general->email ?? $item->person_email ?? null;
                $city = $general->city ?? $item->city ?? null;

                return (object) [
                    'id' => $item->id,
                    'detail_id' => $item->id,
                    'source_type' => 'lab',
                    'cab_name' => $cabName ?: 'N/A',
                    'address' => $address ?: 'N/A',
                    'telephone' => $telephone ?: 'N/A',
                    'email' => $email ?: 'N/A',
                    'city' => $city ?: 'N/A',
                    'created_at' => $general->created_at ?? $item->created_at,
                    'category' => $general->category ?? $item->category ?? '',
                ];
            });

            $normalizedCustom = collect();
            $customTables = [
                [
                    'table' => 'cb_applications',
                    'join_table' => 'cb_contacts',
                    'join_key' => 'application_id',
                    'category_name' => 'Certification Bodies',
                    'fields' => [
                        'cab_name' => 'cb_contacts.certification_body_name',
                        'address' => 'cb_contacts.address',
                        'telephone' => 'cb_contacts.telephone',
                        'email' => 'cb_contacts.email',
                    ],
                ],
                [
                    'table' => 'inspection_body_applications',
                    'join_table' => 'inspection_body_organizations',
                    'join_key' => 'application_id',
                    'category_name' => 'Inspection Bodies',
                    'fields' => [
                        'cab_name' => 'inspection_body_organizations.inspection_body_name',
                        'address' => 'inspection_body_organizations.address',
                        'telephone' => 'inspection_body_organizations.telephone',
                        'email' => 'inspection_body_organizations.contact_email',
                    ],
                ],
                [
                    'table' => 'hcb_applications',
                    'join_table' => 'hcb_basic_information',
                    'join_key' => 'application_id',
                    'category_name' => 'Halal Certification Bodies',
                    'fields' => [
                        'cab_name' => 'hcb_basic_information.organization_name',
                        'address' => 'hcb_basic_information.address',
                        'telephone' => 'hcb_basic_information.telephone',
                        'email' => 'hcb_basic_information.contact_email',
                    ],
                ],
                [
                    'table' => 'mlab_applications',
                    'join_table' => 'mlab_step1_organisation',
                    'join_key' => 'mlab_application_id',
                    'category_name' => 'Medical Laboratories',
                    'fields' => [
                        'cab_name' => 'mlab_step1_organisation.contact_name',
                        'address' => 'mlab_step1_organisation.contact_address',
                        'telephone' => 'mlab_step1_organisation.contact_tel',
                        'email' => 'mlab_step1_organisation.contact_email',
                    ],
                ],
            ];

            foreach ($customTables as $ct) {
                if (Schema::hasTable($ct['table']) && Schema::hasTable($ct['join_table'])) {
                    $selectColumns = [
                        $ct['table'].'.id',
                        $ct['table'].'.status',
                        $ct['table'].'.created_at',
                        $ct['fields']['cab_name'].' as cab_name',
                        $ct['fields']['address'].' as address',
                        $ct['fields']['telephone'].' as telephone',
                        $ct['fields']['email'].' as email'
                    ];

                    $hasGenId = Schema::hasColumn($ct['table'], 'certification_general_id');
                    if ($hasGenId) {
                        $selectColumns[] = $ct['table'].'.certification_general_id';
                    }

                    $results = DB::table($ct['table'])
                        ->leftJoin($ct['join_table'], $ct['table'].'.id', '=', $ct['join_table'].'.'.$ct['join_key'])
                        ->select($selectColumns)->get();

                    foreach ($results as $item) {
                        $cabName = $item->cab_name;
                        $address = $item->address;
                        $telephone = $item->telephone;
                        $email = $item->email;

                        // Fallback to certification_generals if empty
                        if ($hasGenId && !empty($item->certification_general_id)) {
                            $gen = DB::table('certification_generals')->where('id', $item->certification_general_id)->first();
                            if ($gen) {
                                $cabName = $cabName ?: $gen->cab_name;
                                $address = $address ?: $gen->address;
                                $telephone = $telephone ?: $gen->telephone;
                                $email = $email ?: $gen->email;
                            }
                        }

                        $normalizedCustom->push((object) [
                            'id' => $item->id,
                            'detail_id' => $item->id,
                            'source_type' => $ct['table'],
                            'cab_name' => $cabName ?: 'N/A',
                            'address' => $address ?: 'N/A',
                            'telephone' => $telephone ?: 'N/A',
                            'email' => $email ?: 'N/A',
                            'city' => 'N/A',
                            'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                            'category' => $ct['category_name'],
                        ]);
                    }
                }
            }

            $certifications = $normalizedGenerals->merge($normalizedLabs)->merge($normalizedCustom)->sortByDesc('created_at')->values();
        } else {
            $userId = auth()->id();

            $certificationsRaw = CertificationGeneral::with([
                'latestTransfers',
                'declaration' => function ($query) {
                    $query->where('status', 'submited');
                },
            ])->get()->filter(function ($certification) use ($userId, &$pendingCount) {
                $transfer = $certification->latestTransfers;

                if (! $transfer) {
                    return false;
                }

                if ($transfer->user_id != $userId) {
                    return false;
                }

                if ($transfer->type === 'mark' && $certification->status === 'Pending') {
                    $pendingCount++;
                }

                return true;
            });

            $normalizedGenerals = collect($certificationsRaw)->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'detail_id' => $item->id,
                    'source_type' => 'general',
                    'cab_name' => $item->cab_name,
                    'address' => $item->address,
                    'telephone' => $item->telephone,
                    'email' => $item->email,
                    'city' => $item->city,
                    'created_at' => $item->created_at,
                    'category' => $item->category,
                ];
            });

            $certifications = $normalizedGenerals->values();
        }
        $categoryCounts = $certifications->groupBy('category')->map->count();
        // dd($testingCount);

        return view('admin.application.index', compact('schemes', 'certifications', 'user', 'pendingCount', 'approvalCount', 'categoryCounts'));
    }

    public function applicationShow($id, $category)
    {
        // --- Dedicated views for special schemes ---
        // For Certification Bodies, the ID passed from the "All Applications" list
        // is cb_applications.id (source_type = 'cb_applications'). Redirect directly
        // to the dedicated CB detail page instead of the generic show view.
        if ($category === 'Certification Bodies') {
            // First try: treat $id as cb_applications.id directly
            $cbDirect = DB::table('cb_applications')->where('id', $id)->first();
            if ($cbDirect) {
                return $this->viewSubmitedCbBodiesApplication($cbDirect->id);
            }
            // Fallback: $id may be certification_generals.id → resolve to cb_applications.id
            $cgRecord = DB::table('certification_generals')->where('id', $id)->first();
            if ($cgRecord) {
                $cbApp = DB::table('cb_applications')
                    ->where('created_by', $cgRecord->user_id)
                    ->latest('id')
                    ->first();
                if ($cbApp) {
                    return $this->viewSubmitedCbBodiesApplication($cbApp->id);
                }
            }
        }

        $labCategories = [
            'Testing',
            'Calibration',
            'Testing Calibration Laboratories',
            'Testing Calibration Laboratoies',
            'Certification Bodies',
            'Proficiency Testing Provider',
            'Product Certification Bodies',
            'Personnel Certification Bodies',
            'Inspection Bodies',
            'Halal Certification Bodies',
            'Medical Laboratories',
        ];
        $customCategories = ['Halal Certification Bodies', 'Inspection Bodies', 'Medical Laboratories', 'Certification Bodies'];
        $application = null;

        if (in_array($category, $customCategories, true)) {
            $application = $this->getNormalizedCustomApplication($id, $category);
        }

        $isLabCategoryFromUrl = in_array($category, $labCategories, true);
        $labApplication = null;

        if (! $application) {
            // Primary flow: route id represents certification_generals.id
            $application = CertificationGeneral::with(['applicationStatus', 'labApplication'])->find($id);

            // Backward compatibility: old links may pass application_for_labs.id
            if (! $application && $isLabCategoryFromUrl) {
                try {
                    $labById = ApplicationForLab::with('certificationGeneral.applicationStatus')->findOrFail($id);
                    $application = $labById->certificationGeneral;
                    $labApplication = $labById;
                } catch (\Exception $e) {
                    $application = null;
                }
            }
        }

        $form = ApplicationForm::where('application_name', $category)
            ->orWhere('slug', Str::slug($category))
            ->first();

        if (! $application) {
            abort(404);
        }

        $labApplication = null;
        $data = [
            'employees' => collect(),
            'documents' => collect(),
        ];
        $scopes = [];
        $declarations = collect();
        $messages = collect();
        $user = auth()->user();

        if ($application instanceof CertificationGeneral) {
            $labApplication = $labApplication ?: $application->labApplication;
            $effectiveCategory = $application->category ?? $category;
            $category = $effectiveCategory;
            $isLabApplication = in_array($effectiveCategory, $labCategories, true);

            $data = array_merge(
                [
                    'employees' => collect(),
                    'documents' => collect(),
                ],
                ScopeFetcher::getAllByGeneralId($application->id)
            );

            $scopes = ScopeFetcher::getScopesByCategory($effectiveCategory, $application->id);
            $declarations = CertificationDeclaration::where('certification_general_id', $application->id)->get();
            $messages = MessageToCab::with('userAccount')->get();
        } else {
            // It's a normalized custom application object (stdClass)
            $effectiveCategory = $application->category ?? $category;
            $category = $effectiveCategory;
            $data['documents'] = $this->getCustomApplicationDocuments($id, $category);
        }

        $customDetails = null;
        if (! ($application instanceof CertificationGeneral)) {
            if ($category === 'Halal Certification Bodies') {
                $customDetails = [
                    'basic' => DB::table('hcb_basic_information')->where('application_id', $id)->first(),
                    'sub_offices' => DB::table('hcb_sub_offices')->where('application_id', $id)->get(),
                    'about' => DB::table('hcb_about_hcb')->where('application_id', $id)->first(),
                    'chief_executives' => DB::table('hcb_chief_executives')->where('application_id', $id)->get(),
                    'shariah_experts' => DB::table('hcb_shariah_experts')->where('application_id', $id)->get(),
                    'qmr' => DB::table('hcb_quality_management_representatives')->where('application_id', $id)->get(),
                    'management_members' => DB::table('hcb_management_members')->where('application_id', $id)->get(),
                    'permanent_auditors' => DB::table('hcb_permanent_auditors')->where('application_id', $id)->get(),
                    'external_auditors' => DB::table('hcb_external_auditors')->where('application_id', $id)->get(),
                    'scopes' => DB::table('hcb_scopes')->where('application_id', $id)->get(),
                    'quality_system' => DB::table('hcb_quality_system')->where('application_id', $id)->get(),
                    'non_compliances' => DB::table('hcb_non_compliances')->where('application_id', $id)->get(),
                    'other_approvals' => DB::table('hcb_other_approvals')->where('application_id', $id)->get(),
                    'declaration' => DB::table('hcb_declarations')->where('application_id', $id)->first(),
                ];
            } elseif ($category === 'Inspection Bodies') {
                $customDetails = [
                    'org' => DB::table('inspection_body_organizations')->where('application_id', $id)->first(),
                    'staff' => DB::table('inspection_body_staff')->where('application_id', $id)->get(),
                    'inspectors' => DB::table('inspection_body_inspectors')->where('application_id', $id)->get(),
                    'freelance_inspectors' => DB::table('inspection_body_freelance_inspectors')->where('application_id', $id)->get(),
                    'scopes' => DB::table('inspection_body_scopes')->where('application_id', $id)->get(),
                    'equipment' => DB::table('inspection_body_equipment')->where('application_id', $id)->get(),
                    'declaration' => DB::table('inspection_body_declarations')->where('application_id', $id)->first(),
                ];
            } elseif ($category === 'Medical Laboratories') {
                $customDetails = [
                    'org' => DB::table('mlab_step1_organisation')->where('mlab_application_id', $id)->first(),
                    'technical_management' => DB::table('mlab_technical_management')->where('mlab_application_id', $id)->get(),
                    'quality_manager' => DB::table('mlab_quality_manager')->where('mlab_application_id', $id)->get(),
                    'lab_staff' => DB::table('mlab_lab_staff')->where('mlab_application_id', $id)->get(),
                    'scopes' => DB::table('mlab_scope_tests')->where('mlab_application_id', $id)->get(),
                    'equipment' => DB::table('mlab_equipment')->where('mlab_application_id', $id)->get(),
                    'reference_materials' => DB::table('mlab_reference_materials')->where('mlab_application_id', $id)->get(),
                    'proficiency_testing' => DB::table('mlab_proficiency_testing')->where('mlab_application_id', $id)->get(),
                    'calibration_system' => DB::table('mlab_calibration_system')->where('mlab_application_id', $id)->first(),
                    'iso_compliance' => DB::table('mlab_iso_compliance')->where('mlab_application_id', $id)->first(),
                    'other_approvals' => DB::table('mlab_other_approvals')->where('mlab_application_id', $id)->get(),
                    'declaration' => DB::table('mlab_declarations')->where('mlab_application_id', $id)->first(),
                ];
            } elseif ($category === 'Certification Bodies') {
                // cb_applications stores data separately from certification_generals.
                // The $id here is certification_generals.id, so we must find the
                // matching cb_applications.id (created_by = user_id of this general record).
                $cgRecord = DB::table('certification_generals')->where('id', $id)->first();
                $cbAppId = null;
                if ($cgRecord) {
                    $cbApp = DB::table('cb_applications')
                        ->where('created_by', $cgRecord->user_id)
                        ->where('application_type', $cgRecord->application)
                        ->latest('id')
                        ->first();
                    $cbAppId = $cbApp->id ?? null;
                }
                // Fallback: try direct id in case the route was called with cb_applications.id
                if (!$cbAppId) {
                    $cbAppId = $id;
                }

                $customDetails = [
                    'contact'           => DB::table('cb_contacts')->where('application_id', $cbAppId)->first(),
                    'parent'            => DB::table('cb_parent_organizations')->where('application_id', $cbAppId)->first(),
                    'invoice'           => DB::table('cb_invoice_addresses')->where('application_id', $cbAppId)->first(),
                    'authorized'        => DB::table('cb_authorized_persons')->where('application_id', $cbAppId)->get(),
                    'sub_offices'       => DB::table('cb_sub_offices')->where('application_id', $cbAppId)->get(),
                    'permanent_auditors'=> DB::table('cb_permanent_auditors')->where('application_id', $cbAppId)->get(),
                    'freelance_auditors'=> DB::table('cb_freelance_auditors')->where('application_id', $cbAppId)->get(),
                    'staff_roles'       => DB::table('cb_staff_roles')->where('application_id', $cbAppId)->get(),
                    'requested_scopes'  => DB::table('cb_requested_scopes')->where('application_id', $cbAppId)->get(),
                    'other_approvals'   => DB::table('cb_other_approvals')->where('application_id', $cbAppId)->get(),
                    'non_compliance'    => DB::table('cb_non_compliance')->where('application_id', $cbAppId)->get(),
                    'declaration'       => DB::table('cb_declarations')->where('application_id', $cbAppId)->first(),
                ];
            }
        }

        $general = $application;
        // dd($labApplication);

        return view('admin.application.certification.show', compact(
            'application',
            'general',
            'labApplication',
            'messages',
            'user',
            'category',
            'scopes',
            'form',
            'customDetails'
        ));
        // return view('admin.application.show', compact('application', 'certification', 'medical', 'inspection', 'halal', 'proficiency', 'product', 'personnel', 'scheme_name', 'document', 'user', 'messages', 'schemes'));
    }

    private function getNormalizedCustomApplication($id, $category)
    {
        if ($category === 'Certification Bodies') {
            $item = DB::table('cb_applications')
                ->leftJoin('cb_contacts', 'cb_applications.id', '=', 'cb_contacts.application_id')
                ->select(
                    'cb_applications.*',
                    'cb_contacts.certification_body_name',
                    'cb_contacts.address',
                    'cb_contacts.telephone',
                    'cb_contacts.email'
                )
                ->where('cb_applications.id', $id)
                ->first();
            if ($item) {
                return (object) [
                    'id' => $item->id,
                    'cab_name' => $item->certification_body_name ?: $item->organization_name ?: $item->application_no ?: 'N/A',
                    'address' => $item->address ?: 'N/A',
                    'telephone' => $item->telephone ?: 'N/A',
                    'email' => $item->email ?: 'N/A',
                    'city' => 'N/A',
                    'country' => 'N/A',
                    'postal_code' => $item->postcode ?? 'N/A',
                    'reference_no' => $item->application_no,
                    'category' => 'Certification Bodies',
                    'status' => $item->status,
                    'application' => $item->application_type ?? 'New Application',
                    'accreditation_status' => 'Not Accredited',
                    'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'updated_at' => $item->updated_at ? Carbon::parse($item->updated_at) : null,
                    'scheme' => 'Certification Bodies',
                    'ntn_ftn' => 'N/A',
                    'website' => 'N/A',
                    'assigned_role' => 'N/A',
                    'user_id' => $item->created_by ?? null,
                    'labApplication' => null,
                ];
            }
        } elseif ($category === 'Inspection Bodies') {
            $item = DB::table('inspection_body_applications')
                ->leftJoin('inspection_body_organizations', 'inspection_body_applications.id', '=', 'inspection_body_organizations.application_id')
                ->select(
                    'inspection_body_applications.*',
                    'inspection_body_organizations.inspection_body_name',
                    'inspection_body_organizations.address',
                    'inspection_body_organizations.telephone',
                    'inspection_body_organizations.contact_email'
                )
                ->where('inspection_body_applications.id', $id)
                ->first();
            if ($item) {
                return (object) [
                    'id' => $item->id,
                    'cab_name' => $item->inspection_body_name ?: $item->application_no ?: 'N/A',
                    'address' => $item->address ?: 'N/A',
                    'telephone' => $item->telephone ?: 'N/A',
                    'email' => $item->contact_email ?: 'N/A',
                    'city' => 'N/A',
                    'country' => 'N/A',
                    'postal_code' => $item->postcode ?? 'N/A',
                    'reference_no' => $item->application_no,
                    'category' => 'Inspection Bodies',
                    'status' => $item->status,
                    'application' => $item->application_type ?? 'New Application',
                    'accreditation_status' => 'Not Accredited',
                    'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'updated_at' => $item->updated_at ? Carbon::parse($item->updated_at) : null,
                    'scheme' => 'Inspection Bodies',
                    'ntn_ftn' => 'N/A',
                    'website' => 'N/A',
                    'assigned_role' => 'N/A',
                    'user_id' => $item->created_by ?? null,
                    'labApplication' => null,
                ];
            }
        } elseif ($category === 'Halal Certification Bodies') {
            $item = DB::table('hcb_applications')
                ->leftJoin('hcb_basic_information', 'hcb_applications.id', '=', 'hcb_basic_information.application_id')
                ->select(
                    'hcb_applications.*',
                    'hcb_basic_information.organization_name',
                    'hcb_basic_information.address',
                    'hcb_basic_information.telephone',
                    'hcb_basic_information.contact_email'
                )
                ->where('hcb_applications.id', $id)
                ->first();
            if ($item) {
                return (object) [
                    'id' => $item->id,
                    'cab_name' => $item->organization_name ?: $item->application_no ?: 'N/A',
                    'address' => $item->address ?: 'N/A',
                    'telephone' => $item->telephone ?: 'N/A',
                    'email' => $item->contact_email ?: 'N/A',
                    'city' => 'N/A',
                    'country' => 'N/A',
                    'postal_code' => $item->postcode ?? 'N/A',
                    'reference_no' => $item->application_no,
                    'category' => 'Halal Certification Bodies',
                    'status' => $item->status,
                    'application' => $item->application_type ?? 'New Application',
                    'accreditation_status' => 'Not Accredited',
                    'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'updated_at' => $item->updated_at ? Carbon::parse($item->updated_at) : null,
                    'scheme' => 'Halal Certification Bodies',
                    'ntn_ftn' => 'N/A',
                    'website' => 'N/A',
                    'assigned_role' => 'N/A',
                    'user_id' => $item->created_by ?? null,
                    'labApplication' => null,
                ];
            }
        } elseif ($category === 'Medical Laboratories') {
            $item = DB::table('mlab_applications')
                ->leftJoin('mlab_step1_organisation', 'mlab_applications.id', '=', 'mlab_step1_organisation.mlab_application_id')
                ->select(
                    'mlab_applications.*',
                    'mlab_step1_organisation.contact_name',
                    'mlab_step1_organisation.contact_address',
                    'mlab_step1_organisation.contact_tel',
                    'mlab_step1_organisation.contact_email'
                )
                ->where('mlab_applications.id', $id)
                ->first();
            if ($item) {
                return (object) [
                    'id' => $item->id,
                    'cab_name' => $item->organisation_name ?: $item->contact_name ?: $item->application_no ?: 'N/A',
                    'address' => $item->lab_address ?: $item->contact_address ?: 'N/A',
                    'telephone' => $item->tel ?: $item->contact_tel ?: 'N/A',
                    'email' => $item->contact_email ?: 'N/A',
                    'city' => 'N/A',
                    'country' => 'N/A',
                    'postal_code' => $item->postcode ?? 'N/A',
                    'reference_no' => $item->application_no,
                    'category' => 'Medical Laboratories',
                    'status' => $item->status,
                    'application' => $item->application_type ?? 'New Application',
                    'accreditation_status' => 'Not Accredited',
                    'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'updated_at' => $item->updated_at ? Carbon::parse($item->updated_at) : null,
                    'scheme' => 'Medical Laboratories',
                    'ntn_ftn' => 'N/A',
                    'website' => 'N/A',
                    'assigned_role' => 'N/A',
                    'user_id' => $item->created_by ?? null,
                    'labApplication' => null,
                ];
            }
        }

        return null;
    }

    private function getCustomApplicationDocuments($id, $category)
    {
        $tableMap = [
            'Certification Bodies' => 'cb_documents',
            'Inspection Bodies' => 'inspection_body_documents',
            'Halal Certification Bodies' => 'hcb_documents',
            'Medical Laboratories' => 'mlab_documents',
        ];

        if (isset($tableMap[$category])) {
            $table = $tableMap[$category];
            if (Schema::hasTable($table)) {
                $appIdCol = $category === 'Medical Laboratories' ? 'mlab_application_id' : 'application_id';
                $cols = Schema::getColumnListing($table);
                $fileCol = in_array('upload_doc', $cols) ? 'upload_doc' : (in_array('document_path', $cols) ? 'document_path' : (in_array('file_path', $cols) ? 'file_path' : null));
                $nameCol = in_array('name', $cols) ? 'name' : (in_array('document_name', $cols) ? 'document_name' : null);

                if ($fileCol) {
                    $selectCols = ["$table.id", "$table.created_at"];
                    if ($nameCol) {
                        $selectCols[] = "$table.$nameCol as name";
                    } else {
                        $selectCols[] = DB::raw("'$table Document' as name");
                    }
                    $selectCols[] = "$table.$fileCol as upload_doc";

                    return DB::table($table)
                        ->where($appIdCol, $id)
                        ->select($selectCols)
                        ->get()
                        ->map(function ($doc) {
                            $doc->created_at = $doc->created_at ? Carbon::parse($doc->created_at) : null;

                            return $doc;
                        });
                }
            }
        }

        return collect();
    }

    public function applicationUpdate(Request $request, $id)
    {

        if ($request->category == 'Testing' || $request->category == 'Calibration' || $request->category == 'Testing Calibration Laboratories' || $request->category == 'Testing Calibration Laboratoies') {
            $applicationData = $request->only((new ApplicationForLab)->getFillable());
            $applicationData['user_id'] = auth()->user()->id;
            $application = ApplicationForLab::where('id', $id)->update($applicationData);
        } elseif ($request->category == 'Certification Bodies') {

            $certificationData = $request->only((new CertificationBody)->getFillable());
            $certificationData['user_id'] = auth()->user()->id;
            $certification = CertificationBody::where('id', $id)->update($certificationData);
        } elseif ($request->category == 'Medical Laboratories') {

            $certificationData = $request->only((new MedicalLaboratory)->getFillable());
            $certificationData['user_id'] = auth()->user()->id;
            $certification = MedicalLaboratory::where('id', $id)->update($certificationData);
        } elseif ($request->category == 'Inspection Bodies') {

            $certificationData = $request->only((new InspectionBody)->getFillable());
            $certificationData['user_id'] = auth()->user()->id;
            $certification = InspectionBody::where('id', $id)->update($certificationData);
        } elseif ($request->category == 'Halal Certification Bodies') {

            $halalData = $request->only((new HalalCertificationBody)->getFillable());
            $halalData['user_id'] = auth()->user()->id;
            $halal = HalalCertificationBody::where('id', $id)->update($halalData);
        } elseif ($request->category == 'Proficiency Testing Provider') {

            $ProficiencyData = $request->only((new ProficiencyTesting)->getFillable());
            $ProficiencyData['user_id'] = auth()->user()->id;
            $Proficiency = ProficiencyTesting::where('id', $id)->update($ProficiencyData);
        } elseif ($request->category == 'Product Certification Bodies') {

            $ProductData = $request->only((new ProductCertification)->getFillable());
            $ProductData['user_id'] = auth()->user()->id;
            $Product = ProductCertification::where('id', $id)->update($ProductData);
        } elseif ($request->category == 'Personnel Certification Bodies') {

            $PersonnelData = $request->only((new PersonnelCertification)->getFillable());
            $Personnel = PersonnelCertification::where('id', $id)->update($PersonnelData);
        } else {
            dd('Not Found');
        }

        return to_route('application.index')->with('success', 'Application Updated Successfully');
    }

    public function applicationDestroy($id, $category)
    {

        // dd($id);
        if ($category == 'Testing' || $category == 'Calibration' || $category == 'Testing Calibration Laboratories' || $category == 'Testing Calibration Laboratoies') {
            $application = ApplicationForLab::find($id);
            $application->delete();
        } elseif ($category == 'Certification Bodies') {

            $certification = CertificationBody::find($id);
            $certification->delete();
        } elseif ($category == 'Medical Laboratories') {
            $medical = MedicalLaboratory::find($id);
            $medical->delete();
        } elseif ($category == 'Inspection Bodies') {
            $inspection = InspectionBody::find($id);
            $inspection->delete();
        } elseif ($category == 'Halal Certification Bodies') {
            $halal = HalalCertificationBody::find($id);
            $halal->delete();
        } elseif ($category == 'Proficiency Testing Provider') {
            $proficiency = ProficiencyTesting::find($id);
            $proficiency->delete();
        } elseif ($category == 'Product Certification Bodies') {
            $product = ProductCertification::find($id);
            $product->delete();
        } elseif ($category == 'Personnel Certification Bodies') {
            $personnel = PersonnelCertification::find($id);
            $personnel->delete();
        } else {
            dd('Not Found');
        }

        return to_route('application.index')->with('success', 'Application Deleted Successfully');
    }

    public function categoryFilter(Request $request, $category)
    {
        $schemes = Scheme::all();
        $user = auth()->user();
        $userRole = $user->role_id;
        $pendingCount = 0;

        $application = $request->application ?? null;
        $categoryFilter = $request->category ?? null;

        // Categories handled by their own dedicated tables — must not appear in generalApplications
        $customSchemeCategories = [
            'Certification Bodies',
            'Inspection Bodies',
            'Halal Certification Bodies',
            'Medical Laboratories',
        ];

        if ($userRole == 'superadmin' || $userRole == 'QMR') {
            $generalApplications = CertificationGeneral::withWhereHas('declaration', function ($query) {
                $query->where('status', 'submited');
            });

            // Exclude custom scheme categories — they are listed via normalizedCustom below
            $generalApplications->whereNotIn('category', $customSchemeCategories);

            if ($application && $application !== 'All Application') {
                $generalApplications->where('application', $application);
            }

            if ($category && $category !== 'All Application' && $category !== 'Pending' && $category !== 'all') {
                $generalApplications->where('category', $category);
            }

            $generalApplications = $generalApplications->get();
            $labApplications = ApplicationForLab::with('certificationGeneral')->get()->filter(
                function ($lab) use ($category, $application) {
                    $general = $lab->certificationGeneral;
                    $effectiveCategory = $general->category ?? $lab->category;

                    // Exclude custom scheme categories from lab listing
                    $customCategories = ['Certification Bodies', 'Inspection Bodies', 'Halal Certification Bodies', 'Medical Laboratories'];
                    if (in_array($effectiveCategory, $customCategories, true)) {
                        return false;
                    }

                    $effectiveStatus = $general->status ?? null;
                    $effectiveApplication = $general->application ?? null;

                    if ($category === 'Pending' && $effectiveStatus && $effectiveStatus !== 'Pending') {
                        return false;
                    }

                    if ($category && $category !== 'All Application' && $category !== 'Pending' && $category !== 'all' && $effectiveCategory !== $category) {
                        return false;
                    }

                    if ($application && $application !== 'All Application' && $effectiveApplication && $effectiveApplication !== $application) {
                        return false;
                    }

                    return true;
                }

            );
            // dd($labApplications);
        } else {
            $generalApplications = CertificationGeneral::with([
                'latestTransfers',
                'declaration' => function ($query) {
                    $query->where('status', 'submited');
                },

            ])
                ->get()
                ->filter(function ($certification) use ($userRole, $application, $categoryFilter, &$pendingCount) {
                    $transfer = $certification->latestTransfers;
                    if (! $transfer) {
                        return false;
                    }

                    $hasAccess = false;

                    if ($transfer->type === 'transfer') {
                        $hasAccess = $transfer->to_role == $userRole;
                    } elseif ($transfer->type === 'mark') {
                        $hasAccess = $transfer->to_role == $userRole || $transfer->from_role == $userRole;

                        if ($hasAccess && $certification->status === 'Pending') {
                            $pendingCount++;
                        }
                    }

                    if ($hasAccess) {
                        if ($application && $application !== 'All Application' && $certification->application !== $application) {
                            return false;
                        }

                        if ($categoryFilter && $categoryFilter !== 'All Application' && $categoryFilter !== 'Pending' && $certification->category !== $categoryFilter) {
                            return false;
                        }

                        return true;
                    }

                    return false;
                });

            $labApplications = ApplicationForLab::with('certificationGeneral.latestTransfers')
                ->get()
                ->filter(function ($lab) use ($userRole, $application, $categoryFilter) {
                    $general = $lab->certificationGeneral;
                    if (! $general || ! $general->latestTransfers) {
                        return false;
                    }

                    $effectiveCategory = $general->category ?? $lab->category;
                    $customCategories = ['Certification Bodies', 'Inspection Bodies', 'Halal Certification Bodies', 'Medical Laboratories'];
                    if (in_array($effectiveCategory, $customCategories, true)) {
                        return false;
                    }

                    $transfer = $general->latestTransfers;
                    $hasAccess = false;

                    if ($transfer->type === 'transfer') {
                        $hasAccess = $transfer->to_role == $userRole;
                    } elseif ($transfer->type === 'mark') {
                        $hasAccess = $transfer->to_role == $userRole || $transfer->from_role == $userRole;
                    }

                    if (! $hasAccess) {
                        return false;
                    }

                    if ($application && $application !== 'All Application' && $general->application !== $application) {
                        return false;
                    }

                    if ($categoryFilter && $categoryFilter !== 'All Application' && $categoryFilter !== 'Pending' && $general->category !== $categoryFilter) {
                        return false;
                    }

                    return true;
                });
        }

        $normalizedCustom = collect();

        if ($userRole == 'superadmin' || $userRole == 'QMR') {
            $customTables = [
                [
                    'table' => 'cb_applications',
                    'join_table' => 'cb_contacts',
                    'join_key' => 'application_id',
                    'category_name' => 'Certification Bodies',
                    'fields' => [
                        'cab_name' => 'cb_contacts.certification_body_name',
                        'address' => 'cb_contacts.address',
                        'telephone' => 'cb_contacts.telephone',
                        'email' => 'cb_contacts.email',
                    ],
                ],
                [
                    'table' => 'inspection_body_applications',
                    'join_table' => 'inspection_body_organizations',
                    'join_key' => 'application_id',
                    'category_name' => 'Inspection Bodies',
                    'fields' => [
                        'cab_name' => 'inspection_body_organizations.inspection_body_name',
                        'address' => 'inspection_body_organizations.address',
                        'telephone' => 'inspection_body_organizations.telephone',
                        'email' => 'inspection_body_organizations.contact_email',
                    ],
                ],
                [
                    'table' => 'hcb_applications',
                    'join_table' => 'hcb_basic_information',
                    'join_key' => 'application_id',
                    'category_name' => 'Halal Certification Bodies',
                    'fields' => [
                        'cab_name' => 'hcb_basic_information.organization_name',
                        'address' => 'hcb_basic_information.address',
                        'telephone' => 'hcb_basic_information.telephone',
                        'email' => 'hcb_basic_information.contact_email',
                    ],
                ],
                [
                    'table' => 'mlab_applications',
                    'join_table' => 'mlab_step1_organisation',
                    'join_key' => 'mlab_application_id',
                    'category_name' => 'Medical Laboratories',
                    'fields' => [
                        'cab_name' => 'mlab_step1_organisation.contact_name',
                        'address' => 'mlab_step1_organisation.contact_address',
                        'telephone' => 'mlab_step1_organisation.contact_tel',
                        'email' => 'mlab_step1_organisation.contact_email',
                    ],
                ],
            ];

            foreach ($customTables as $ct) {
                $shouldFetch = false;
                if ($category === 'All Application' || $category === 'all') {
                    $shouldFetch = true;
                } elseif ($category === 'Pending') {
                    $shouldFetch = true;
                } elseif ($category === $ct['category_name']) {
                    $shouldFetch = true;
                }

                if ($shouldFetch) {
                    if (Schema::hasTable($ct['table']) && Schema::hasTable($ct['join_table'])) {
                        $query = DB::table($ct['table'])
                            ->leftJoin($ct['join_table'], $ct['table'].'.id', '=', $ct['join_table'].'.'.$ct['join_key']);

                        if ($category === 'Pending') {
                            $query->whereIn(DB::raw('lower('.$ct['table'].'.status)'), ['pending', 'submitted', 'submited']);
                        }

                        if ($application && $application !== 'All Application') {
                            $query->where($ct['table'].'.application_type', $application);
                        }

                        $selectColumns = [
                            $ct['table'].'.id',
                            $ct['table'].'.status',
                            $ct['table'].'.created_at',
                            $ct['fields']['cab_name'].' as cab_name',
                            $ct['fields']['address'].' as address',
                            $ct['fields']['telephone'].' as telephone',
                            $ct['fields']['email'].' as email'
                        ];

                        $hasGenId = Schema::hasColumn($ct['table'], 'certification_general_id');
                        if ($hasGenId) {
                            $selectColumns[] = $ct['table'].'.certification_general_id';
                        }

                        $results = $query->select($selectColumns)->get();

                        foreach ($results as $item) {
                            $cabName = $item->cab_name;
                            $address = $item->address;
                            $telephone = $item->telephone;
                            $email = $item->email;

                            if ($hasGenId && !empty($item->certification_general_id)) {
                                $gen = DB::table('certification_generals')->where('id', $item->certification_general_id)->first();
                                if ($gen) {
                                    $cabName = $cabName ?: $gen->cab_name;
                                    $address = $address ?: $gen->address;
                                    $telephone = $telephone ?: $gen->telephone;
                                    $email = $email ?: $gen->email;
                                }
                            }

                            $normalizedCustom->push((object) [
                                'id' => $item->id,
                                'detail_id' => $item->id,
                                'source_type' => $ct['table'],
                                'cab_name' => $cabName ?: 'N/A',
                                'address' => $address ?: 'N/A',
                                'telephone' => $telephone ?: 'N/A',
                                'email' => $email ?: 'N/A',
                                'city' => 'N/A',
                                'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
                                'category' => $ct['category_name'],
                            ]);
                        }
                    }
                }
            }
        }

        $normalizedGenerals = collect($generalApplications)
            // Safety filter: exclude custom-scheme categories even if query didn't filter them
            ->filter(fn($item) => !in_array($item->category ?? ($item instanceof \stdClass ? ($item->category ?? '') : ''), [
                'Certification Bodies', 'Inspection Bodies', 'Halal Certification Bodies', 'Medical Laboratories'
            ]))
            ->map(function ($item) {
            return (object) [
                'id'          => $item->id,
                'detail_id'   => $item->id,
                'source_type' => 'general',
                'cab_name'    => $item->cab_name,
                'address'     => $item->address,
                'telephone'   => $item->telephone,
                'email'       => $item->email,
                'city'        => $item->city,
                'created_at'  => $item->created_at,
                'category'    => $item->category,
            ];
        })->values();

        $normalizedLabs = collect($labApplications)->map(function ($item) {
            $general = $item->certificationGeneral;
            $cabName = $general->cab_name ?? $item->organisation ?? $item->contact_name ?? null;
            $address = $general->address ?? $item->address_laboratory ?? $item->person_address ?? null;
            $telephone = $general->telephone ?? $item->tel ?? $item->person_tel ?? null;
            $email = $general->email ?? $item->person_email ?? null;
            $city = $general->city ?? $item->city ?? null;

            return (object) [
                'id' => $item->id,
                'detail_id' => $item->id,
                'source_type' => 'lab',
                'cab_name' => $cabName ?: 'N/A',
                'address' => $address ?: 'N/A',
                'telephone' => $telephone ?: 'N/A',
                'email' => $email ?: 'N/A',
                'city' => $city ?: 'N/A',
                'created_at' => $general->created_at ?? $item->created_at,
                'category' => $general->category ?? $item->category ?? '',
            ];
        });

        $certifications = $normalizedGenerals->merge($normalizedLabs)->merge($normalizedCustom)->sortByDesc('created_at')->values();
        // dd($certifications);

        return view('admin.application.index', compact('certifications', 'schemes', 'user', 'pendingCount'));
    }

    public function transferFile($id)
    {
        // dd($id);
        $general = CertificationGeneral::findOrFail($id);
        $schemes = Scheme::all();
        $user = auth()->user();

        $roles = Role::whereNot('name', 'superadmin')->get();
        $users = UserAccount::whereNot('role_id', 'superadmin')->get();
        $users = UserAccount::whereNot('role_id', 'superadmin')->get();
        // dd($user);

        return view('admin.application.tab_files.transfer_file', compact('roles', 'general', 'schemes', 'users', 'user'));
    }

    public function getDepartmentsByRole($roleName)
    {
        $departments = UserAccount::where('role_id', $roleName)
            ->whereNotNull('department')
            ->get(['id', 'department']) // Get both id and department
            ->unique('department')      // Unique by department name
            ->values();
        // dd($departments);

        if ($departments->count()) {
            return response()->json([
                'success' => true,
                'departments' => $departments,
            ]);
        }

        return response()->json([
            'success' => false,
            'departments' => [],
        ]);
    }

    public function transferFileTo(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'role' => 'required|string',
            'comment' => 'nullable|string',
            'department' => 'required',
            // 'action_type' => 'required|in:transfer,mark',
        ]);

        $general = CertificationGeneral::findOrFail($id);

        ApplicationTransfer::create([
            'certification_general_id' => $general->id,
            'from_role' => auth()->user()->role_id,
            'to_role' => $request->role,
            'user_id' => $request->department, // ✅ assign to specific user
            'comment' => $request->comment,
            'type' => $request->action_type,
        ]);

        // ApplicationTransfer::create([
        //     'certification_general_id' => $general->id,
        //     'from_role' => auth()->user()->role_id,
        //     'to_role' => $request->role,
        //     'comment' => $request->comment,
        //     'type' => $request->action_type, // 'transfer' or 'mark'
        // ]);

        $general->assigned_role = $request->role;
        $general->save();

        return redirect()->back()->with('success', 'Application has been '.($request->action_type === 'transfer' ? 'transferred' : 'marked').' successfully.');
    }

    public function messageToCab(Request $request)
    {
        // dd($request->all());
        // $request->validate([
        //     'message_type' => 'required|string',
        //     'message' => 'required|string',
        //     'user_account_id' => 'required|exists:user_accounts,id',
        // ]);

        // dd($request->all());
        $user = User::where('email', $request->user_id)->first();
        // dd($user);
        $message = MessageToCab::create([
            'subject' => $request->message_type,
            'message' => $request->message,
            'user_account_id' => $user->id,
            'date' => date('d-m-Y'),
        ]);

        Mail::send('admin.mail.message_to_cab', ['data' => $message], function ($mail) use ($request) {
            $mail->to($request->cc_email)
                ->subject($request->message_type);
        });

        return redirect()->back()->with('success', 'Message Send Successfully');
    }

    public function cabTrackRecord(Request $request)
    {
        $schemes = Scheme::all();
        $user = Auth::user();
        $pendingCount = 0;
        $mergedApplications = collect();

        $applications = CertificationGeneral::with('latestTransfers.user')->get();
        // dd($applications);

        $filteredApplications = $applications->filter(function ($item) {
            return $item->latestTransfers !== null;
        });

        $mergedApplications = $mergedApplications->merge(
            $filteredApplications->map(function ($item) {

                $userData = UserAccount::where('role_id', $item->latestTransfers->from_role)->first();
                // dd($userData);

                return [
                    'id' => $item->id,
                    'cab_name' => $item->cab_name,
                    'city' => $item->city,
                    'address' => $item->address_laboratory ?? '',
                    'category' => $item->category ?? '',
                    'from_role' => $item->latestTransfers->from_role ?? '',
                    'to_role' => $item->latestTransfers->to_role ?? '',
                    'created_at' => $item->latestTransfers->created_at ?? '',
                    'from_department' => $userData->department ?? '',
                    'department' => $item->latestTransfers->user->department ?? '',
                ];
            })
        );

        //  dd($mergedApplications);
        return view('admin.application.tab_files.track_record', compact('mergedApplications', 'schemes', 'user', 'pendingCount'));
    }

    public function applicationApprovedStatus(Request $request, $id)
    {
        // dd($id);
        // dd($request->all());

        $general = CertificationGeneral::find($id); // directly fetch by ID
        $general->status = $request->status;
        $general->save();

        //         $ApplicationStatus = ApplicationStatus::where('certification_general_id', $id)->first();
        //  // directly fetch by ID

        //         $ApplicationStatus->status = $request->status;
        //         $ApplicationStatus->message = $request->message;
        //         $ApplicationStatus->save();

        $ApplicationStatus = ApplicationStatus::where('certification_general_id', $id)->first();

        if (! $ApplicationStatus) {
            // Create new record
            $ApplicationStatus = new ApplicationStatus;
            $ApplicationStatus->certification_general_id = $id;
            $ApplicationStatus->status = $request->status;
            $ApplicationStatus->message = $request->message;
            $ApplicationStatus->save();
        } else {
            // Update existing record
            $ApplicationStatus->accreditation_status = 'Not Accredited';
            $ApplicationStatus->status = $request->status;
            $ApplicationStatus->message = $request->message;
            $ApplicationStatus->save();
        }

        // $applicationStatus = $request->only((new ApplicationStatus)->getFillable());
        // $applicationStatus['user_account_id'] = auth()->user()->id;
        // $applicationStatus['certification_general_id'] = $request->certification_general_id;
        // $application = ApplicationStatus::create($applicationStatus);

        return redirect()->back()->with('success', 'Application Status Change Successfully');
    }

    /**
     * View a submitted Halal Certification Bodies application step-by-step.
     */
    public function viewSubmitedHcbApplication($id)
    {
        // Fetch Master Application
        $application = DB::table('hcb_applications')->where('id', $id)->first();
        if (! $application) {
            abort(404, 'HCB Application not found.');
        }

        // Step 1: Basic info & sub-offices
        $basicInfo = DB::table('hcb_basic_information')->where('application_id', $id)->first();
        $subOffices = DB::table('hcb_sub_offices')->where('application_id', $id)->get();

        // Step 2: About HCB (parent org, invoice, ownership, consultant)
        $aboutHcb = DB::table('hcb_about_hcb')->where('application_id', $id)->first();

        // Step 3: Staff tables
        $chiefExecs = DB::table('hcb_chief_executives')->where('application_id', $id)->get();
        $shariahExperts = DB::table('hcb_shariah_experts')->where('application_id', $id)->get();
        $qualityReps = DB::table('hcb_quality_management_representatives')->where('application_id', $id)->get();
        $mgmtMembers = DB::table('hcb_management_members')->where('application_id', $id)->get();
        $permAuditors = DB::table('hcb_permanent_auditors')->where('application_id', $id)->get();
        $extAuditors = DB::table('hcb_external_auditors')->where('application_id', $id)->get();

        // Step 4: Scope of Halal Certification
        $scopes = DB::table('hcb_scopes')->where('application_id', $id)->get();

        // Step 5: Quality System
        $qsAnswers = DB::table('hcb_quality_system')->where('application_id', $id)->get()->keyBy('question_code');
        $nonCompliances = DB::table('hcb_non_compliances')->where('application_id', $id)->get();

        // Step 6: Other Approvals
        $otherApprovals = DB::table('hcb_other_approvals')->where('application_id', $id)->get();

        // Step 7: Declarations
        $declaration = DB::table('hcb_declarations')->where('application_id', $id)->first();

        // Load Form Schema for dynamic labels (slug = 'halal-certification-bodies')
        $form = DB::table('application_forms')
            ->where('slug', 'halal-certification-bodies')
            ->orWhere('application_name', 'like', '%Halal%')
            ->first();
        $formSchema = $form ? json_decode($form->form_schema, true) : null;

        return view('admin.application.halal_view_submited', compact(
            'application',
            'basicInfo',
            'subOffices',
            'aboutHcb',
            'chiefExecs',
            'shariahExperts',
            'qualityReps',
            'mgmtMembers',
            'permAuditors',
            'extAuditors',
            'scopes',
            'qsAnswers',
            'nonCompliances',
            'otherApprovals',
            'declaration',
            'formSchema'
        ));
    }

    /**
     * Display a listing of all submitted applications (legacy, HCB, and IB).
     */
    public function submitedApplication()
    {
        // 1. Fetch submitted certification general applications
        // Exclude custom-scheme categories that have their own tables & routes below.
        $customSchemeCategories = [
            'Certification Bodies',
            'Inspection Bodies',
            'Halal Certification Bodies',
            'Medical Laboratories',
        ];

        $certifications = CertificationGeneral::with('applicationStatus')
            ->withWhereHas('declaration', function ($query) {
                $query->whereIn(DB::raw('lower(status)'), ['submitted', 'submited']);
            })
            ->whereNotIn('category', $customSchemeCategories)
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'           => $item->id,
                    'is_special'   => false,
                    'special_type' => null,
                    'cab_name'     => $item->cab_name,
                    'address'      => $item->address,
                    'telephone'    => $item->telephone,
                    'email'        => $item->email,
                    'city'         => $item->city,
                    'created_at'   => $item->created_at,
                    'category'     => $item->category,
                    'application'  => $item->application,
                    'status'       => $item->status,
                    'message'      => $item->status == 'Not Approved' && $item->applicationStatus ? $item->applicationStatus->message : '',
                ];
            });


        // 2. Fetch submitted Halal Certification Body applications
        $hcbApplications = DB::table('hcb_applications')
            ->join('hcb_basic_information', 'hcb_applications.id', '=', 'hcb_basic_information.application_id')
            ->whereIn(DB::raw('lower(hcb_applications.status)'), ['submitted', 'submited'])
            ->select(
                'hcb_applications.id',
                'hcb_basic_information.organization_name as cab_name',
                'hcb_basic_information.address',
                'hcb_basic_information.telephone',
                'hcb_basic_information.contact_email as email',
                'hcb_applications.created_at',
                'hcb_applications.scheme_name as category',
                'hcb_applications.application_type as application',
                'hcb_applications.status'
            )
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'           => $item->id,
                    'is_special'   => true,
                    'special_type' => 'hcb',
                    'cab_name'     => $item->cab_name,
                    'address'      => $item->address,
                    'telephone'    => $item->telephone,
                    'email'        => $item->email,
                    'city'         => '-',
                    'created_at'   => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'category'     => $item->category,
                    'application'  => $item->application,
                    'status'       => $item->status,
                    'message'      => '',
                ];
            });

        // 3. Fetch submitted Inspection Body applications
        $ibApplications = DB::table('inspection_body_applications')
            ->join('inspection_body_organizations', 'inspection_body_applications.id', '=', 'inspection_body_organizations.application_id')
            ->whereIn(DB::raw('lower(inspection_body_applications.status)'), ['submitted', 'submited'])
            ->select(
                'inspection_body_applications.id',
                'inspection_body_organizations.inspection_body_name as cab_name',
                'inspection_body_organizations.address',
                'inspection_body_organizations.telephone',
                'inspection_body_organizations.contact_email as email',
                'inspection_body_applications.created_at',
                'inspection_body_applications.scheme_name as category',
                'inspection_body_applications.application_type as application',
                'inspection_body_applications.status'
            )
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'           => $item->id,
                    'is_special'   => true,
                    'special_type' => 'ib',
                    'cab_name'     => $item->cab_name,
                    'address'      => $item->address,
                    'telephone'    => $item->telephone,
                    'email'        => $item->email,
                    'city'         => '-',
                    'created_at'   => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'category'     => $item->category,
                    'application'  => $item->application,
                    'status'       => $item->status,
                    'message'      => '',
                ];
            });

        // 4. Fetch submitted Medical Laboratory applications
        $mlabApplications = DB::table('mlab_applications')
            ->leftJoin('mlab_step1_organisation', 'mlab_applications.id', '=', 'mlab_step1_organisation.mlab_application_id')
            ->whereIn(DB::raw('lower(mlab_applications.status)'), ['submitted', 'submited'])
            ->select(
                'mlab_applications.id',
                'mlab_applications.organisation_name as cab_name',
                'mlab_applications.lab_address as address',
                'mlab_step1_organisation.contact_tel as telephone',
                'mlab_step1_organisation.contact_email as email',
                'mlab_applications.created_at',
                'mlab_applications.scheme_name as category',
                'mlab_applications.application_type as application',
                'mlab_applications.status'
            )
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'           => $item->id,
                    'is_special'   => true,
                    'special_type' => 'mlab',
                    'cab_name'     => $item->cab_name ?: 'Medical Lab Application',
                    'address'      => $item->address ?: '-',
                    'telephone'    => $item->telephone ?: '-',
                    'email'        => $item->email ?: '-',
                    'city'         => '-',
                    'created_at'   => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'category'     => $item->category,
                    'application'  => $item->application,
                    'status'       => $item->status,
                    'message'      => '',
                ];
            });

        // 5. Fetch submitted Certification Bodies applications
        $cbApplications = DB::table('cb_applications')
            ->whereIn(DB::raw('lower(cb_applications.status)'), ['submitted', 'submited'])
            ->get()
            ->map(function ($item) {
                // Find linked CertificationGeneral
                $gen = DB::table('certification_generals')
                    ->where('user_id', $item->created_by)
                    ->where('category', 'Certification Bodies')
                    ->where('application', $item->application_type)
                    ->latest('id')
                    ->first();

                // Find contact
                $contact = DB::table('cb_contacts')->where('application_id', $item->id)->first();
                $cabName = $gen?->cab_name ?? $contact?->certification_body_name ?? 'Certification Bodies Application';
                $address = $gen?->address ?? $contact?->address ?? '-';
                $telephone = $gen?->telephone ?? $contact?->telephone ?? '-';
                $email = $gen?->email ?? $contact?->email ?? '-';

                return (object)[
                    'id'           => $item->id,
                    'is_special'   => true,
                    'special_type' => 'cb_bodies',
                    'cab_name'     => $cabName,
                    'address'      => $address,
                    'telephone'    => $telephone,
                    'email'        => $email,
                    'city'         => $gen ? $gen->city : '-',
                    'created_at'   => $item->created_at ? Carbon::parse($item->created_at) : null,
                    'category'     => $item->scheme_name,
                    'application'  => $item->application_type,
                    'status'       => $item->status,
                    'message'      => '',
                ];
            });

        // 6. Merge all collections
        $allApplications = $certifications
            ->merge($hcbApplications)
            ->merge($ibApplications)
            ->merge($mlabApplications)
            ->merge($cbApplications)
            ->sortByDesc('created_at');

        return view('admin.application.submited_index', ['certifications' => $allApplications]);
    }

    /**
     * View a submitted legacy application.
     */
    public function viewSubmitedApplication($id, $category = null)
    {
        return $this->applicationShow($id, $category);
    }

    /**
     * View a submitted Inspection Body application.
     */
    public function viewSubmitedIbApplication($id)
    {
        // Fetch Master Application
        $application = DB::table('inspection_body_applications')->where('id', $id)->first();
        if (!$application) {
            abort(404, 'Inspection Body Application not found.');
        }

        // Fetch Step Data with correct column mappings
        $org = DB::table('inspection_body_organizations')->where('application_id', $id)->first();
        $staff = DB::table('inspection_body_staff')->where('application_id', $id)->get();
        $inspectors = DB::table('inspection_body_inspectors')->where('application_id', $id)->get();
        $freelanceInspectors = DB::table('inspection_body_freelance_inspectors')->where('application_id', $id)->get();
        $scopes = DB::table('inspection_body_scopes')->where('application_id', $id)->get();
        $equipment = DB::table('inspection_body_equipment')->where('application_id', $id)->get();
        $declaration = DB::table('inspection_body_declarations')->where('application_id', $id)->first();

        // Load Form Schema to match labels dynamically
        $form = DB::table('application_forms')->where('slug', 'inspection-bodies')->first();
        $formSchema = $form ? json_decode($form->form_schema, true) : null;

        return view('admin.application.inspection_view_submited', compact(
            'application', 'org', 'staff', 'inspectors', 'freelanceInspectors',
            'scopes', 'equipment', 'declaration', 'formSchema'
        ));
    }

    /**
     * View a submitted Medical Laboratory application.
     */
    public function viewSubmitedMlabApplication($id)
    {
        // Fetch Master Application
        $application = DB::table('mlab_applications')->where('id', $id)->first();
        if (!$application) {
            abort(404, 'Medical Laboratory Application not found.');
        }

        // Fetch Step Data
        $step1 = DB::table('mlab_step1_organisation')->where('mlab_application_id', $id)->first();
        $techMgmt = DB::table('mlab_technical_management')->where('mlab_application_id', $id)->get();
        $qm = DB::table('mlab_quality_manager')->where('mlab_application_id', $id)->get();
        $staff = DB::table('mlab_lab_staff')->where('mlab_application_id', $id)->get();
        $scopes = DB::table('mlab_scope_tests')->where('mlab_application_id', $id)->get();
        $equipment = DB::table('mlab_equipment')->where('mlab_application_id', $id)->get();
        $materials = DB::table('mlab_reference_materials')->where('mlab_application_id', $id)->get();
        $ptLogs = DB::table('mlab_proficiency_testing')->where('mlab_application_id', $id)->get();
        $calibration = DB::table('mlab_calibration_system')->where('mlab_application_id', $id)->first();
        $iso = DB::table('mlab_iso_compliance')->where('mlab_application_id', $id)->first();
        $otherApprovals = DB::table('mlab_other_approvals')->where('mlab_application_id', $id)->get();
        $declaration = DB::table('mlab_declarations')->where('mlab_application_id', $id)->first();

        // Load Form Schema to match labels dynamically
        $form = DB::table('application_forms')->where('slug', 'medical-laboratories')->first();
        $formSchema = $form ? json_decode($form->form_schema, true) : null;

        return view('admin.application.medical_lab_view_submited', compact(
            'application', 'step1', 'techMgmt', 'qm', 'staff', 'scopes',
            'equipment', 'materials', 'ptLogs', 'calibration', 'iso', 'otherApprovals', 'declaration', 'formSchema'
        ));
    }

    /**
     * View a submitted Certification Bodies application.
     */
    public function viewSubmitedCbBodiesApplication($id)
    {
        // Fetch Master Application
        $application = DB::table('cb_applications')->where('id', $id)->first();
        if (!$application) {
            abort(404, 'Certification Bodies Application not found.');
        }

        // Fetch linked CertificationGeneral via direct FK (certification_general_id)
        $general = null;
        if (!empty($application->certification_general_id)) {
            $general = DB::table('certification_generals')
                ->where('id', $application->certification_general_id)
                ->first();
        }
        // Fallback: search by user + category if FK is empty
        if (!$general) {
            $general = DB::table('certification_generals')
                ->where('user_id', $application->created_by)
                ->where('category', 'Certification Bodies')
                ->latest('id')
                ->first();
        }

        // Contact / Basic Organisation Info
        $contact = DB::table('cb_contacts')->where('application_id', $id)->first();

        // Sub-offices
        $subOffices = DB::table('cb_sub_offices')->where('application_id', $id)->get();

        // Parent Organisation, Invoice, Consultant
        $parent      = DB::table('cb_parent_organizations')->where('application_id', $id)->first();
        $invoice     = DB::table('cb_invoice_addresses')->where('application_id', $id)->first();
        $consultant  = DB::table('cb_consultants')->where('application_id', $id)->first();

        // Authorized persons & Staff
        $authorizedPersons  = DB::table('cb_authorized_persons')->where('application_id', $id)->get();
        $staffRoles         = DB::table('cb_staff_roles')->where('application_id', $id)->get();
        $managementMembers  = DB::table('cb_management_members')->where('application_id', $id)->get();
        $permanentAuditors  = DB::table('cb_permanent_auditors')->where('application_id', $id)->get();
        $freelanceAuditors  = DB::table('cb_freelance_auditors')->where('application_id', $id)->get();

        // Requested Scopes + Standard-specific scope tables
        $requestedScopes = DB::table('cb_requested_scopes')->where('application_id', $id)->get();
        $qmsScopes       = DB::table('cb_qms_scopes')->where('application_id', $id)->get();
        $emsScopes       = DB::table('cb_ems_scopes')->where('application_id', $id)->get();
        $ohsScopes       = DB::table('cb_ohs_scopes')->where('application_id', $id)->get();
        $fsmsScopes      = DB::table('cb_fsms_scopes')->where('application_id', $id)->get();
        $ismsScopes      = DB::table('cb_isms_scopes')->where('application_id', $id)->get();
        $mdqmsScopes     = DB::table('cb_mdqms_scopes')->where('application_id', $id)->get();

        // Non-compliance
        $nonCompliances = DB::table('cb_non_compliance')->where('application_id', $id)->get();

        // Other Approvals
        $otherApprovals = DB::table('cb_other_approvals')->where('application_id', $id)->get();

        // Declaration
        $declaration = DB::table('cb_declarations')->where('application_id', $id)->first();

        // Load Form Schema for dynamic labels
        $form = DB::table('application_forms')
            ->where('slug', 'certification-bodies')
            ->orWhere('application_name', 'like', '%Certification Bod%')
            ->first();
        $formSchema = $form ? json_decode($form->form_schema, true) : null;

        return view('admin.application.cb_bodies_view_submited', compact(
            'application', 'general', 'contact', 'subOffices',
            'parent', 'invoice', 'consultant',
            'authorizedPersons', 'staffRoles', 'managementMembers',
            'permanentAuditors', 'freelanceAuditors',
            'requestedScopes', 'qmsScopes', 'emsScopes', 'ohsScopes',
            'fsmsScopes', 'ismsScopes', 'mdqmsScopes',
            'nonCompliances', 'otherApprovals', 'declaration', 'formSchema'
        ));
    }
}
