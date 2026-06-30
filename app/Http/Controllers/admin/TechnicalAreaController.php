<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\MainTechnical13485;
use App\Models\TechnicalArea;
use Illuminate\Http\Request;

class TechnicalAreaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view technical area'])->only(['index']);
        $this->middleware(['permission:create technical area'])->only(['create']);
        $this->middleware(['permission:edit technical area'])->only(['edit']);
        $this->middleware('permission:delete technical area')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all Technical Areas
        $technicalAreas = TechnicalArea::all();

        return view('admin.technical_area.index', compact('technicalAreas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainTechnical13485s = MainTechnical13485::all();
        return view('admin.technical_area.create', compact('mainTechnical13485s'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $technicalArea = new TechnicalArea();
        $technicalArea->technical_area = $request->technical_area;
        $technicalArea->main_technical13485_id = $request->main_technical13485_id;
        $technicalArea->save();

        return to_route('technical-area.index')->with('success', 'Technical Area Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $technicalArea = TechnicalArea::where('id', $id)->first();
        // dd($agendas);

        return view('admin.technical_area.show', compact('technicalArea'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $technicalArea = TechnicalArea::find($id);
        $mainTechnical13485s = MainTechnical13485::all();

        return view('admin.technical_area.edit', compact('technicalArea', 'mainTechnical13485s'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $technicalArea = TechnicalArea::find($id);
        $technicalArea->technical_area = $request->technical_area;
        $technicalArea->main_technical13485_id = $request->main_technical13485_id;
        $technicalArea->update();

        return to_route('technical-area.index')->with('success', 'Technical Area Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $technicalArea = TechnicalArea::find($id);
        $technicalArea->delete();

        return to_route('technical-area.index')->with('success', 'Technical Area Deleted Successfully');
    }
}
