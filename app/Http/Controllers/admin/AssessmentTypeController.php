<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentType;
use Illuminate\Http\Request;

class AssessmentTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view assessment type')->only(['index']);
        $this->middleware('permission:create assessment type')->only(['create']);
        $this->middleware('permission:edit assessment type')->only(['edit']);
        $this->middleware('permission:delete assessment type')->only(['destroy']);
        // $this->middleware(['permission:view Application'])->only(['applicationIndex']);
        // $this->middleware('permission:delete Application')->only(['applicationDestroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $types = AssessmentType::all();
        return view('admin.assessment_type.index', compact('types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.assessment_type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $type = new AssessmentType();
        $type->assessor_type = $request->assessor_type;
        $type->save();

        return to_route('assessment-type.index')->with('success', 'Assessment Type Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $type = AssessmentType::find($id);
        return view('admin.assessment_type.edit', compact('type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $type = AssessmentType::find($id);
        $type->assessor_type = $request->assessor_type;
        $type->update();

        return to_route('assessment-type.index')->with('success', 'Assessment Type Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $type = AssessmentType::find($id);
        $type->delete();

        return to_route('assessment-type.index')->with('success', 'Assessment Type Deleted Successsfully');
    }
}
