<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TechnicalCluster;
use Illuminate\Http\Request;

class TechnicalClusterController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view technical cluster'])->only(['index']);
        $this->middleware(['permission:create technical cluster'])->only(['create']);
        $this->middleware(['permission:edit technical cluster'])->only(['edit']);
        $this->middleware('permission:delete technical cluster')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all Technical Clusters
        $technicalClusters = TechnicalCluster::all();

        return view('admin.technical_cluster.index', compact('technicalClusters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('admin.technical_cluster.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $technicalCluster = new TechnicalCluster();
        $technicalCluster->name = $request->name;
        $technicalCluster->save();

        return to_route('technical-cluster.index')->with('success', 'Technical Cluster Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $technicalCluster = TechnicalCluster::where('id', $id)->first();
        // dd($agendas);

        return view('admin.technical_cluster.show', compact('technicalCluster'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $technicalCluster = TechnicalCluster::find($id);
        return view('admin.technical_cluster.edit', compact('technicalCluster'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $technicalCluster = TechnicalCluster::find($id);
        $technicalCluster->name = $request->name;
        $technicalCluster->update();

        return to_route('technical-cluster.index')->with('success', 'Technical Cluster Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $technicalCluster = TechnicalCluster::find($id);
        $technicalCluster->delete();

        return to_route('technical-cluster.index')->with('success', 'Technical Cluster Deleted Successfully');
    }
}
