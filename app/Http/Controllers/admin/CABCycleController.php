<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CabCycle;
use Illuminate\Http\Request;

class CABCycleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view cab cycle')->only(['index']);
        $this->middleware('permission:create cab cycle')->only(['create']);
        $this->middleware('permission:edit cab cycle')->only(['edit']);
        $this->middleware('permission:delete cab cycle')->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cycles = CabCycle::all();
        return view('admin.cab_cycle.index', compact('cycles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cab_cycle.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cycle = new CabCycle();
        $cycle->cycle_name = $request->cycle_name;
        $cycle->save();

        return to_route('cab-cycle.index')->with('success', 'CAB Cycle Added Successsfully');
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
        $cycle = CabCycle::find($id);
        return view('admin.cab_cycle.edit', compact('cycle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cycle = CabCycle::find($id);
        $cycle->cycle_name = $request->cycle_name;
        $cycle->update();

        return to_route('cab-cycle.index')->with('success', 'CAB Cycle Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cycle = CabCycle::find($id);
        $cycle->delete();

        return to_route('cab-cycle.index')->with('success', 'CAB Cycle Deleted Successsfully');
    }
}
