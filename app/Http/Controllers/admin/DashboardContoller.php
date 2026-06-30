<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentPlan;
use App\Models\CertificationGeneral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardContoller extends Controller
{
    public function index()
    {
        $cab = CertificationGeneral::withWhereHas('declaration', function ($query) {
            $query->where('status', 'submited');
        })->get();
        $assessor = AssessmentPlan::all();


        // Show Application
        $user = auth()->user();
        $userRole = $user->role_id;
        $pendingCount = 0;

        // Filters from request
        $application = $request->application ?? null;
        $categoryFilter = $request->category ?? 'Pending';

        // Superadmin or QMR logic
        if ($userRole == 'superadmin' || $userRole == 'QMR') {
            $certifications = CertificationGeneral::withWhereHas('declaration', function ($query) {
                $query->where('status', 'submited');
            });

            if ($application && $application !== 'All Application') {
                $certifications->where('application', $application);
            }

            if ($categoryFilter && $categoryFilter !== 'All Application' && $categoryFilter !== 'Pending') {
                $certifications->where('category', $categoryFilter);
            }

            $certifications = $certifications->paginate(5);
        } else {

            $userRole = Auth::user()->role_id;

            $certifications = CertificationGeneral::with(['transfers' => function ($q) use ($userRole) {
                $q->where('to_role', $userRole)->latest(); // only transfer assigned to current role
            }])->get()->filter(function ($cert) {
                return $cert->transfers->isNotEmpty(); // show only those that have a transfer
            });
        }



        return view('dashboard', compact('cab', 'assessor', 'certifications', 'user', 'pendingCount'));
    }
}
