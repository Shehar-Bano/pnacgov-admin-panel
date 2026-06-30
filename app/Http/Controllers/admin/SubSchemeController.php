<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SubScheme;
use Illuminate\Http\Request;

class SubSchemeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view sub scheme'])->only(['index']);
        $this->middleware(['permission:create sub scheme'])->only(['create']);
        $this->middleware(['permission:edit sub scheme'])->only(['edit']);
        $this->middleware('permission:delete sub scheme')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subSchemes = SubScheme::all();
        return view('admin.sub_scheme.index', compact('subSchemes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sub_scheme.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $scheme = new SubScheme();
        $scheme->code_name = $request->code_name;
        $scheme->save();

        return to_route('sub-scheme.index')->with('success', 'Sub Scheme Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $scheme = SubScheme::find($id);
        return view('admin.scheme.show', compact('scheme'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subScheme = SubScheme::find($id);
        return view('admin.sub_scheme.edit', compact('subScheme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $scheme = SubScheme::find($id);
        $scheme->code_name = $request->code_name;
        $scheme->update();

        return to_route('sub-scheme.index')->with('success', 'Sub Scheme Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $scheme = SubScheme::find($id);
        $scheme->delete();

        return to_route('sub-scheme.index')->with('success', 'Sub Scheme Deleted Successsfully');
    }
}
