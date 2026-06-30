<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Cluster22000;
use Illuminate\Http\Request;

class Cluster22000Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view cluster'])->only(['index']);
        $this->middleware(['permission:create cluster'])->only(['create']);
        $this->middleware(['permission:edit cluster'])->only(['edit']);
        $this->middleware('permission:delete cluster')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clusters = Cluster22000::all();

        return view('admin.cluster.index', compact('clusters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('admin.cluster.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $cluster = new Cluster22000();
        $cluster->cluster_name = $request->cluster_name;
        $cluster->save();

        return to_route('cluster-22000.index')->with('success', 'Cluster Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cluster = Cluster22000::where('id', $id)->first();
        // dd($agendas);

        return view('admin.cluster.show', compact('cluster'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cluster = Cluster22000::find($id);
        return view('admin.cluster.edit', compact('cluster'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $cluster = Cluster22000::find($id);
        $cluster->cluster_name = $request->cluster_name;
        $cluster->update();

        return to_route('cluster-22000.index')->with('success', 'Cluster Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cluster = Cluster22000::find($id);
        $cluster->delete();

        return to_route('cluster-22000.index')->with('success', 'Cluster Deleted Successfully');
    }
}
