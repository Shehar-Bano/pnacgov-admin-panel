<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StandardClause;

class StandardClauseController extends Controller
{

    public function standardClausesIndex(){
        $standardClauses = StandardClause::all();

        return view('admin.standard_clause', compact('standardClauses'));
    }

    public function standardClausesStore(Request $request)
    {
        // Validate and store the new standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        \App\Models\StandardClause::create($request->all());

        return redirect()->route('dashboard.standardClauses')->with('success', 'Standard Clause added successfully.');
    }

    public function standardClausesEdit(Request $request, $id)
    {
        dd($id);
        // Validate and update the existing standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $standardClause = \App\Models\StandardClause::findOrFail($id);
        $standardClause->update($request->all());

        return redirect()->route('dashboard.standardClauses')->with('success', 'Standard Clause updated successfully.');
    }
    public function standardClausesUpdate(Request $request, $id)
    {
        // Validate and update the existing standard clause
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $standardClause = \App\Models\StandardClause::findOrFail($id);
        $standardClause->update($request->all());

        return redirect()->route('dashboard.standardClauses')->with('success', 'Standard Clause updated successfully.');
    }

    public function standardClausesDestroy($id)
    {
        // Delete the standard clause
        $standardClause = \App\Models\StandardClause::findOrFail($id);
        $standardClause->delete();

        return redirect()->route('dashboard.standardClauses')->with('success', 'Standard Clause deleted successfully.');
    }
}
