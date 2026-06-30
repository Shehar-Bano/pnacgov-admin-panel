<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\MainTechnical13485;
use Illuminate\Http\Request;

class MainTechnical13485Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view main technical'])->only(['index']);
        $this->middleware(['permission:create main technical'])->only(['create']);
        $this->middleware(['permission:edit main technical'])->only(['edit']);
        $this->middleware('permission:delete main technical')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mainTechnicals = MainTechnical13485::all();

        return view('admin.main_technical13485.index', compact('mainTechnicals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('admin.main_technical13485.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $iafCode = new MainTechnical13485();
        $iafCode->technical_name = $request->technical_name;
        $iafCode->save();

        return to_route('main-technical13485.index')->with('success', 'Main Technical Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mainTechnical = MainTechnical13485::where('id', $id)->first();
        // dd($agendas);

        return view('admin.main_technical13485.show', compact('mainTechnical'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mainTechnical = MainTechnical13485::find($id);

        return view('admin.main_technical13485.edit', compact('mainTechnical'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $main_technical = MainTechnical13485::find($id);
        $main_technical->technical_name = $request->technical_name;
        $main_technical->update();

        return to_route('main-technical13485.index')->with('success', 'Main Technical Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $main_technical = MainTechnical13485::find($id);
        $main_technical->delete();

        return to_route('main-technical13485.index')->with('success', 'Main Technical Deleted Successsfully');
    }
}
