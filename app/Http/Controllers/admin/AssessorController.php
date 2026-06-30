<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view assessor'])->only(['assessorIndex', 'assessorDetail']);
        // $this->middleware(['permission:create assessor'])->only(['create']);
        // $this->middleware(['permission:edit assessor'])->only(['edit']);
        // $this->middleware('permission:delete assessor')->only(['destroy']);
    }


    public function assessorIndex()
    {
        $assessor_users = DB::connection('assessor_mysql')->table('users')
        ->join('user_details', 'users.id', '=', 'user_details.user_id')
        ->select('users.*', 'user_details.*')
        ->get();
        // dd($assessor_users);
        // $approval_status = DB::connection('assessor_mysql')
        // ->table('expertise_approvals')
        // ->whereIn('user_id', $assessor_users->pluck('user_id'))
        // ->where('status', 'approved')
        // ->get();
        $approval_status = DB::connection('assessor_mysql')
        ->table('expertise_approvals')
        ->join('fields', 'expertise_approvals.field_id', '=', 'fields.id')
        ->whereIn('expertise_approvals.user_id', $assessor_users->pluck('user_id'))
        ->where('expertise_approvals.status', 'approved')
        ->select(
            'expertise_approvals.*',
            'fields.title as field_name' // Or 'title' if name column is different
        )
        ->get();
        //  dd($approval_status);


        return view('admin.assessor.index', compact('assessor_users', 'approval_status'));
    }


    public function assessorDetail($userId)
    {
        // dd($userId);
        $user_id = Auth::id();

        // user_details with country
        // $userDetail = DB::connection('assessor_mysql')
        //     ->table('user_details')
        //     ->leftJoin('countries', 'user_details.country_id', '=', 'countries.id')
        //     ->select('user_details.*', 'countries.title as country_name')
        //     ->where('user_details.user_id', $userId)
        //     ->first();
            $userDetail = DB::connection('assessor_mysql')->table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->leftJoin('countries', 'user_details.country_id', '=', 'countries.id')
            ->select('users.*', 'user_details.*', 'countries.title as country_name')
            ->where('user_details.id', $userId)
            ->first();
            // dd($userDetail);

        // expertises
        $expertises = DB::connection('assessor_mysql')
            ->table('expertises')
            ->where('user_id', $user_id)
            ->get();
            // dd($expertises);

        // qualifications
        $viewqualification = DB::connection('assessor_mysql')
            ->table('qualifications')
            ->where('user_id', $userId)
            ->get();

        // fields
        $fields = DB::connection('assessor_mysql')
            ->table('fields')
            ->get();

        // experiences
        $experiences = DB::connection('assessor_mysql')
            ->table('experiences')
            ->get();

        // subfields
        $subfields = DB::connection('assessor_mysql')
            ->table('subfields')
            ->get();

        // work experiences
        $work_experience = DB::connection('assessor_mysql')
            ->table('work_experiences')
            ->where('user_id', $userId)
            ->get();

        // skills
        // $skills = DB::connection('assessor_mysql')
        //     ->table('other_skills')
        //     ->where('user_id', $userId)
        //     ->get();

        // documents
        $document = DB::connection('assessor_mysql')
            ->table('documents')
            ->where('user_id', $userId)
            ->get();

        // training
        $training = DB::connection('assessor_mysql')
            ->table('trainings')
            ->where('user_id', $userId)
            ->get();

        // languages
        // $allLanguages = DB::connection('assessor_mysql')
        //     ->table('languages_master')
        //     ->get();

        $language = DB::connection('assessor_mysql')
            ->table('languages')
            ->where('user_id', $userId)
            ->get();

        // accreditation schemes
        $accreditationSchemes = DB::connection('assessor_mysql')
            ->table('accreditation_schemes')
            ->get();
            // dd($accreditationSchemes);


        // add skills
        $add_skills = DB::connection('assessor_mysql')
            ->table('add_skills')
            ->get();

        // countries
        $countries = DB::connection('assessor_mysql')
            ->table('countries')
            ->get();

        // authorizations
        $authorizations = DB::connection('assessor_mysql')
            ->table('authorizations')
            ->get();

        // qualification types & levels
        $qualificationTypes = DB::connection('assessor_mysql')
            ->table('qualification_types')
            ->get();

        $qualificationLevels = DB::connection('assessor_mysql')
            ->table('qualification_levels')
            ->get();

        return view('admin.assessor.detail', compact('userDetail', 'accreditationSchemes', 'fields', 'subfields', 'experiences', 'expertises', 'qualificationTypes', 'qualificationLevels', 'viewqualification', 'work_experience', 'document', 'training', 'language', 'countries', 'add_skills', 'authorizations'));
    }

    public function accreditationShow($id, $user_id)
    {
        $user_id = $user_id;
        $accreditationData = DB::connection('assessor_mysql')
        ->table('accreditation_schemes')
        // ->leftJoin('expertises', 'accreditation_schemes.id', '=', 'expertises.accreditation_scheme')
        ->leftJoin('fields', 'accreditation_schemes.id', '=', 'fields.accreditation_scheme_id')
        ->leftJoin('subfields', 'fields.id', '=', 'subfields.field_id')
        ->select(
            'accreditation_schemes.id as scheme_id',
            'accreditation_schemes.title as scheme_name',
            // 'expertises.id as expertise_id',
            // 'expertises.experience as expertise_name',
            'fields.id as field_id',
            'fields.title as field_name',
            'subfields.id as subfield_id',
            'subfields.title as subfield_name'
        )
        ->where('accreditation_schemes.id', $id)
        ->get();
// dd($accreditationData);
        $approval_status = DB::connection('assessor_mysql')
        ->table('expertise_approvals')
        ->where('user_id', $user_id)
        ->pluck('status', 'field_id');
        // dd($status);

        return view('admin.assessor.accreditation_show', compact('accreditationData', 'user_id', 'approval_status'));
    }
    
    
    
        public function changeStatusLevel(Request $request, $id)
        {
            $updateData = [];
        
            if ($request->assessor_level) {
                $updateData['level'] = $request->assessor_level;
            }
            if ($request->pnac_scheme) {
                $updateData['scheme'] = $request->pnac_scheme;
            }
            if ($request->reviewer) {
                $updateData['reviewer'] = $request->reviewer;
            }
        
            DB::connection('assessor_mysql')->table('user_details')->where('id', $id)->update($updateData);
        
            return redirect()->back()->with('success', 'Status updated successfully');
        }


    public function changeStatus(Request $request, $id)
    {
        // dd($request->all());
        // Update the status in the expertises table
        // DB::connection('assessor_mysql')->table('expertise_approvals')->insert([
        //     'status' => $request->input('status'),
        //     'field_id' => $request->input('field_id'),
        //     'user_id' => $request->input('user_id')
        // ]);

        DB::connection('assessor_mysql')->table('expertise_approvals')->updateOrInsert(
            [
                'field_id' => $request->input('field_id'),
                'user_id' => $request->input('user_id')
            ],
            [
                'status' => $request->input('status'),
                'updated_at' => now()
            ]
        );

        return redirect()->back()->with('success', 'Status updated successfully');
    }

}
