<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NcGrading;

class NCGradingController extends Controller
{
    //
    public function ncGradingIndex()
    {
        $ncGradings = NcGrading::all();

        return view('admin.nc_grading', compact('ncGradings'));
    }

    public function ncGradingStore(Request $request)
    {
        NcGrading::create($request->all());

        return redirect()->route('dashboard.ncGrading')->with('success', 'NC Grading added successfully.');
    }

    public function ncGradingUpdate(Request $request, $id)
    {
        $ncGrading = NcGrading::findOrFail($id);
        $ncGrading->update($request->all());

        return redirect()->route('dashboard.ncGrading')->with('success', 'NC Grading updated successfully.');
    }

    public function ncGradingDestroy($id)
    {
        // Delete the NC grading
        $ncGrading = NcGrading::findOrFail($id);
        $ncGrading->delete();

        return redirect()->route('dashboard.ncGrading')->with('success', 'NC Grading deleted successfully.');
    }


}
