<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentPlan;
use App\Models\AssessmentType;
use App\Models\AssesssorUser;
use App\Models\CabCycle;
use App\Models\CertificationGeneral;
use App\Models\Role;
use App\Models\Scheme;
use App\Models\UserAccount;
use App\Models\AssessmentTransfer;
use App\Models\AssessorUser;
use App\Models\InvoiceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{   
    
    
    public function index_specific($id)
    { 
        //  dd($id);
        
        $user = Auth::user();

        if ($user->role_id == 'superadmin') {
            $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general', 'assesssorUser')->where('certification_general_id',$id)->get();

        } else {
            
            $userRole = auth()->user()->role_id;

            $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general', 'assesssorUser')->where('certification_general_id',$id)->get();
}

        $assessorUser = AssesssorUser::with('assessmentPlan')->get();
        
$updatedAuthorizations = DB::connection('assessor_mysql')
    ->table('users')
    ->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->select(
        'users.id as user_id',
        'users.name',
        'users.email',
        'user_details.nationality',
        'user_details.address',
        'user_details.level',
        'user_details.reviewer'
    )
    ->get();

$usersByAuthorization = json_decode(json_encode($updatedAuthorizations), true);


        return view('admin.assessment.index', compact('assessmentPlans', 'assessorUser', 'usersByAuthorization'));
    }
    public function indexAssessmentPlan()
    { 
        
        $user = Auth::user();

        if ($user->role_id == 'superadmin') {
            $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general', 'assesssorUser')->get();

        } else {
            // $certifications = CertificationGeneral::where('assigned_role', $user->role_id)->get();
            $userRole = auth()->user()->role_id;

            $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general', 'assesssorUser')->get();

            // $assessmentPlans = AssessmentPlan::with([
            //     'latestTransfers', 'assessmentType', 'cabCycle', 'general', 'assesssorUser'
            // ])->get()->filter(function ($assessment) use ($userRole) {
            //     $transfer = $assessment->latestTransfers;

            //     return $transfer &&
            //         $transfer->type === 'mark' &&
            //         $transfer->to_role === $userRole;
            // });

            // $assessmentPlans = AssessmentPlan::with([
            //     'latestTransfers', 'assessmentType', 'cabCycle', 'general', 'assesssorUser'
            // ])->get()->filter(function ($assessment) use ($userRole) {
            //     $transfer = $assessment->latestTransfers;

            //     if (!$transfer) {
            //         return false;
            //     }

            //     if ($transfer->type === 'mark') {
            //         return $transfer->to_role == $userRole || $transfer->from_role == $userRole;
            //     }

            //     return false;
            // });
            // dd($assessmentPlans);
        }

        // $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general')->get();
        $assessorUser = AssesssorUser::with('assessmentPlan')->get();
        // dd($assessorUser);
$updatedAuthorizations = DB::connection('assessor_mysql')
    ->table('users')
    ->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->select(
        'users.id as user_id',
        'users.name',
        'users.email',
        'user_details.nationality',
        'user_details.address',
        'user_details.level',
        'user_details.reviewer'
    )
    ->get();

// Entire result ko ARRAY mein convert karega
$usersByAuthorization = json_decode(json_encode($updatedAuthorizations), true);


        // $updatedAuthorizations = DB::connection('assessor_mysql')->table('authorization_user')
        // ->join('users', 'authorization_user.user_id', '=', 'users.id')
        // ->join('authorizations', 'authorization_user.authorization_id', '=', 'authorizations.id')
        // ->join('user_details', 'user_details.user_id', '=', 'users.id')
        // ->select(
        //     'authorizations.id as authorization_id',
        //     'authorizations.title',
        //     'users.id as user_id',
        //     'users.name',
        //     'users.email',
        //     'user_details.nationality',
        //     'user_details.address'
        // )
        // ->get();

        // $usersByAuthorization = [];

        // foreach ($updatedAuthorizations as $row) {
        //     $authId = $row->authorization_id;

        //     // Store authorization info only once
        //     if (!isset($usersByAuthorization[$authId])) {
        //         $usersByAuthorization[$authId]['authorization'] = [
        //             'id' => $row->authorization_id,
        //             'title' => $row->title
        //         ];
        //         $usersByAuthorization[$authId]['users'] = [];
        //     }

        //     $usersByAuthorization[$authId]['users'][] = [
        //         'id' => $row->user_id,
        //         'name' => $row->name,
        //         'email' => $row->email,
        //         'nationality' => $row->nationality,
        //         'address' => $row->address
        //     ];
        // }

        // dd($usersByAuthorization);

        return view('admin.assessment.index', compact('assessmentPlans', 'assessorUser', 'usersByAuthorization'));
    }

    public function createAssessmentPlan($id)
    {
        $general = CertificationGeneral::where('id', $id)->first();
        // dd($general);
        $assessmentType = AssessmentType::all();
        $cabCycle = CabCycle::all();

        return view('admin.assessment.create', compact('cabCycle', 'assessmentType', 'general'));
    }

    public function storeAssessmentPlan(Request $request)
    {
        // dd($request->all());
        $assessmentPlan = $request->only((new AssessmentPlan)->getFillable());
        $assessment = AssessmentPlan::create($assessmentPlan);
 
        return to_route('assessment.index',$assessment->certification_general_id) ->with('success', 'Assessment Plan addedd successfully');
    }


    public function editAssessmentPlan($id)
    {
        // dd($id);
        $general = CertificationGeneral::where('id', $id)->first();
        // dd($general);
        $assessmentType = AssessmentType::all();
        $cabCycle = CabCycle::all();
        $assessmentPlan = AssessmentPlan::where('certification_general_id', $id)->first();

        return view('admin.assessment.edit', compact('cabCycle', 'assessmentType', 'general', 'assessmentPlan'));
    }

    public function updateAssessmentPlan(Request $request, $id)
    {
        $assessmentPlan = $request->only((new AssessmentPlan)->getFillable());
        $assessment = AssessmentPlan::where('id', $request->id)->update($assessmentPlan);

        return to_route('assessment.index',$assessment->certification_general_id)->with('success', 'Assessment Plan updated successfully');
    }

    public function storeAssessorUser(Request $request)
    {
        //   dd($request->all());
         $assessment_id = AssessmentPlan::find($request->assessment_plan_id);
        $assessmentUser = $request->only((new AssesssorUser)->getFillable());
        $assessment = AssesssorUser::create($assessmentUser);
        // dd($assessment_id);
        return to_route('assessment.index',$assessment_id->certification_general_id) ->with('success', 'Assessment User addedd successfully');
    }

    public function destroyAssessmentPlan($id)
    {
        // dd($request->all());
        $assessment = AssessmentPlan::find($id);
        $assessment->delete();

        // return to_route('assessment.index')->with('success', 'Assessment Plan deleted successfully');
        return redirect()->back()->with('success', 'Assessment Plan deleted successfully');
    }

    public function assessmentMark($id)
    {
        $general = CertificationGeneral::findOrFail($id);
        $assessmentPlan = AssessmentPlan::where('certification_general_id', $id)->first();
        $schemes = Scheme::all();

        $roles = Role::whereNot('name', 'superadmin')->get();
        $users = UserAccount::whereNot('role_id', 'superadmin')->get();

        return view('admin.assessment.show', compact('roles', 'general', 'schemes', 'users', 'assessmentPlan'));
    }


    public function transferFileTo(Request $request, $id)
{
    $request->validate([
        'role' => 'required|string', // role slug or name like 'DG'
        'comment' => 'nullable|string',
        'action_type' => 'required|string',
        'assessment_plan_id' => 'required|integer',
    ]);

    $general = CertificationGeneral::findOrFail($id);

    // Get role ID from role name/slug

    $toRole = Role::Where('name', $request->role)->first();
    // dd($toRole);

    if (!$toRole) {
        return back()->with('error', 'Invalid role selected.');
    }

    // Use reusable method
    AssessmentTransfer::markTransfer([
        'certification_general_id' => $general->id,
        'from_role' => auth()->user()->role_id,
        'to_role' => $toRole->name, // pass role ID, not name
        'user_id' => $request->department,
        'comment' => $request->comment,
        'type' => $request->action_type,
        'assessment_plan_id' => $request->assessment_plan_id,
    ]);

    // Update assessment plan status if to_role is DG
    // if (auth()->user()->role_id === 'DG') {
    //     AssessmentPlan::where('id', $request->assessment_plan_id)->update(['status' => 1]);
    // }

    return to_route('assessment.index')->with('success', 'Assessment has been marked successfully.');
}


    public function assessmentPending(Request $request)
    {

        
        $userRole = auth()->user()->role_id;
        $assessmentPlans = AssessmentPlan::with([
            'latestTransfers', 'assessmentType', 'cabCycle', 'general', 'assesssorUser'
        ])->get()->filter(function ($assessment) use ($userRole, $request) {
            $transfer = $assessment->latestTransfers;
            // dd($assessment->status);

            if (!$transfer) return false;

            if ($request->type === 'Pending') {
                return $transfer->to_role === $userRole && $assessment->status == 0;
            } else {
                return $transfer->to_role === $userRole &&
                    $transfer->type === 'mark' &&
                    $assessment->status == 1;
            }
        });
        $assessorUser = AssesssorUser::with('assessmentPlan')->get();
        $updatedAuthorizations = DB::connection('assessor_mysql')
    ->table('users')
    ->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->select(
        'users.id as user_id',
        'users.name',
        'users.email',
        'user_details.nationality',
        'user_details.address',
        'user_details.level',
        'user_details.reviewer'
    )
    ->get();

// Entire result ko ARRAY mein convert karega
$usersByAuthorization = json_decode(json_encode($updatedAuthorizations), true);

        // $updatedAuthorizations = DB::connection('assessor_mysql')->table('authorization_user')
        // ->join('users', 'authorization_user.user_id', '=', 'users.id')
        // ->join('authorizations', 'authorization_user.authorization_id', '=', 'authorizations.id')
        // ->join('user_details', 'user_details.user_id', '=', 'users.id')
        // ->select(
        //     'authorizations.id as authorization_id',
        //     'authorizations.title',
        //     'users.id as user_id',
        //     'users.name',
        //     'users.email',
        //     'user_details.nationality',
        //     'user_details.address'
        // )
        // ->get();

        // $usersByAuthorization = [];

        // foreach ($updatedAuthorizations as $row) {
        //     $authId = $row->authorization_id;

        //     // Store authorization info only once
        //     if (!isset($usersByAuthorization[$authId])) {
        //         $usersByAuthorization[$authId]['authorization'] = [
        //             'id' => $row->authorization_id,
        //             'title' => $row->title
        //         ];
        //         $usersByAuthorization[$authId]['users'] = [];
        //     }

        //     $usersByAuthorization[$authId]['users'][] = [
        //         'id' => $row->user_id,
        //         'name' => $row->name,
        //         'email' => $row->email,
        //         'nationality' => $row->nationality,
        //         'address' => $row->address
        //     ];
        // }
    // dd($request->all(),$assessmentPlans,$assessorUser,$usersByAuthorization);
        return view('admin.assessment.index', compact('assessmentPlans', 'assessorUser', 'usersByAuthorization'));
    }

    public function assessmentStatus(Request $request, $id)
    {
        $assessmentPlans = AssessmentPlan::where('id', $id)
            ->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Assessment status updated successfully.');
    }

    public function assessmentGenerate(Request $request)
    {
        $assessmentPlans = AssessmentPlan::with('assessmentType', 'cabCycle', 'general', 'assesssorUser')->get();

        return view('admin.assessment.generate', compact('assessmentPlans'));
    }
    public function assessmentGenerateCreate(Request $request, $id)
    {
        // $invoice  = InvoiceDetail::with('general', 'general.user')->where('certification_general_id', $id)->get();

        $invoices = InvoiceDetail::with('general.user')->get();

        $firstInvoice = $invoices->first();
        $certGeneral = $firstInvoice?->general;
        $user = $certGeneral?->user;
        // dd($user);

        return view('admin.assessment.generate_create', compact('invoices', 'certGeneral', 'user', 'firstInvoice'));
    }
}
