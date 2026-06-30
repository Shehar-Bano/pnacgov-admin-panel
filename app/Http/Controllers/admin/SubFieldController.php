<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use App\Models\SubField;
use Illuminate\Http\Request;

class SubFieldController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view sub field'])->only(['index']);
        $this->middleware(['permission:create sub field'])->only(['create']);
        $this->middleware(['permission:edit sub field'])->only(['edit']);
        $this->middleware('permission:delete sub field')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subFields = SubField::all();
        return view('admin.sub_field.index', compact('subFields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schemes = Scheme::all();
        return view('admin.sub_field.create', compact('schemes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $subField = new SubField();
        $subField->scheme_id = $request->scheme_id;
        $subField->sub_field_name = is_array($request->sub_field_name) ? implode(',', $request->sub_field_name) : $request->sub_field_name;
        $subField->save();

        return to_route('sub-field.index')->with('success', 'Sub Field Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subField = SubField::find($id);
        return view('admin.sub_field.show', compact('subField'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subField = SubField::find($id);
        $schemes = Scheme::all();
        return view('admin.sub_field.edit', compact('subField', 'schemes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $subField = SubField::find($id);
        $subField->scheme_id = $request->scheme_id;
        $subField->sub_field_name = is_array($request->sub_field_name) ? implode(',', $request->sub_field_name) : $request->sub_field_name;

        $subField->update();

        return to_route('sub-field.index')->with('success', 'Sub Field Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subField = SubField::find($id);
        $subField->delete();

        return to_route('sub-field.index')->with('success', 'Sub Field Deleted Successsfully');
    }
}
