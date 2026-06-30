<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category22000;
use App\Models\Cluster22000;
use App\Models\IafMd1622000;
use App\Models\SubCategory22000;
use Illuminate\Http\Request;

class IAFMD1622000Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view iaf md16 22000'])->only(['index']);
        $this->middleware(['permission:create iaf md16 22000'])->only(['create']);
        $this->middleware(['permission:edit iaf md16 22000'])->only(['edit']);
        $this->middleware('permission:delete iaf md16 22000')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $iaf_md16 = IafMd1622000::all();

        return view('admin.iaf_md16.index', compact('iaf_md16'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clusters = Cluster22000::all();
        $categories = Category22000::all();
        $subCategories = SubCategory22000::all();

        return view('admin.iaf_md16.create', compact('clusters', 'categories', 'subCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only((new IafMd1622000())->getFillable());
        IafMd1622000::create($data);

        return to_route('iaf-md16-22000.index')->with('success', 'IAF MD16 Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $iaf_md16 = IafMd1622000::where('id', $id)->first();
        // dd($agendas);

        return view('admin.iaf_md16.show', compact('iaf_md16'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $iaf_md16 = IafMd1622000::find($id);
        $clusters = Cluster22000::all();
        $categories = Category22000::all();
        $sub_categories = SubCategory22000::all();

        return view('admin.iaf_md16.edit', compact('iaf_md16', 'clusters', 'categories', 'sub_categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $iaf_md16 = IafMd1622000::find($id);
        $data = $request->only((new IafMd1622000())->getFillable());
        $iaf_md16->update($data);

        return to_route('iaf-md16-22000.index')->with('success', 'IAF MD16 Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $iaf_md16 = IafMd1622000::find($id);
        $iaf_md16->delete();

        return to_route('iaf-md16-22000.index')->with('success', 'IAF MD16 Deleted Successfully');
    }
}
