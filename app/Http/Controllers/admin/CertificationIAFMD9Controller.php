<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CertificationIafMd9;
use App\Models\MainTechnical13485;
use App\Models\TechnicalArea;
use Illuminate\Http\Request;

class CertificationIAFMD9Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view 13485'])->only(['index']);
        $this->middleware(['permission:create 13485'])->only(['create']);
        $this->middleware(['permission:edit 13485'])->only(['edit']);
        $this->middleware('permission:delete 13485')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $iaf_md9 = CertificationIafMd9::with('technicalArea', 'mainTechnical13485')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.iaf_md9.index', compact('iaf_md9'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $technicalAreas = TechnicalArea::all();
        $mainTechnical13485s = MainTechnical13485::all();

        return view('admin.iaf_md9.create', compact('technicalAreas', 'mainTechnical13485s'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->only((new CertificationIafMd9())->getFillable());
        CertificationIafMd9::create($data);

        return to_route('iaf-md9.index')->with('success', 'IAF MD9 Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $iaf_md9 = CertificationIafMd9::where('id', $id)->first();
        // dd($agendas);

        return view('admin.iaf_md9.show', compact('iaf_md9'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $technicalAreas = TechnicalArea::all();
        $mainTechnical13485s = MainTechnical13485::all();
        $iaf_md9 = CertificationIafMd9::find($id);

        return view('admin.iaf_md9.edit', compact('iaf_md9', 'technicalAreas', 'mainTechnical13485s'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->only((new CertificationIafMd9())->getFillable());
        CertificationIafMd9::where('id', $id)->update($data);

        return to_route('iaf-md9.index')->with('success', 'IAF MD9 Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $iaf_md9 = CertificationIafMd9::find($id);
        $iaf_md9->delete();

        return to_route('iaf-md9.index')->with('success', 'IAF MD9 Deleted Successsfully');
    }

    public function getTechnicalAreas($id)
    {
        $technicalAreas = TechnicalArea::where('main_technical13485_id', $id)->get();
        return response()->json($technicalAreas);
    }

}
