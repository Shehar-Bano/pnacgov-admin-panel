<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReferralClause;

class ReferralClauseController extends Controller
{
    public function standardClausesIndex(){
        $standardClauses = ReferralClause::all();

        return view('admin.referral_clause', compact('standardClauses'));
    }

    public function standardClausesStore(Request $request)
    {
        // Validate and store the new standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        \App\Models\ReferralClause::create($request->all());

        return redirect()->route('dashboard.referralClause')->with('success', 'Standard Clause added successfully.');
    }

    public function standardClausesEdit(Request $request, $id)
    {
        dd($id);
        // Validate and update the existing standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $standardClause = \App\Models\ReferralClause::findOrFail($id);
        $standardClause->update($request->all());

        return redirect()->route('dashboard.referralClause')->with('success', 'Standard Clause updated successfully.');
    }
    public function standardClausesUpdate(Request $request, $id)
    {
        // Validate and update the existing standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $standardClause = \App\Models\ReferralClause::findOrFail($id);
        $standardClause->update($request->all());

        return redirect()->route('dashboard.referralClause')->with('success', 'Standard Clause updated successfully.');
    }

    public function standardClausesDestroy($id)
    {
        // Delete the standard clause
        $standardClause = \App\Models\ReferralClause::findOrFail($id);
        $standardClause->delete();

        return redirect()->route('dashboard.referralClause')->with('success', 'Standard Clause deleted successfully.');
    }
}
