<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\FirstIafCode;
use App\Models\SubScheme;
use App\Models\TechnicalCluster;
use Illuminate\Http\Request;

class CertificationIAFCodeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view 9001 14001 45001'])->only(['index']);
        $this->middleware(['permission:create 9001 14001 45001'])->only(['create']);
        $this->middleware(['permission:edit 9001 14001 45001'])->only(['edit']);
        $this->middleware('permission:delete 9001 14001 45001')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $iafCode9001 = FirstIafCode::with('technicalCluster')->where('code', '9001')->get();
        $iafCode14001 = FirstIafCode::with('technicalCluster')->where('code', '14001')->get();
        $iafCode45001 = FirstIafCode::with('technicalCluster')->where('code', '45001')->get();

        return view('admin.iaf_code.index', compact('iafCode9001', 'iafCode14001', 'iafCode45001'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $technicalClusters = TechnicalCluster::all();
        $codes = SubScheme::all();

        return view('admin.iaf_code.create', compact('technicalClusters', 'codes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $iafCode = new FirstIafCode();
        $iafCode->code = $request->code;
        $iafCode->technical_cluster_id = $request->technical_cluster_id;
        $iafCode->iaf_code = $request->iaf_code;
        $iafCode->description = $request->description;
        $iafCode->save();

        return to_route('iaf-code.index')->with('success', 'IAF Code Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $iafCode = FirstIafCode::where('id', $id)->first();
        // dd($agendas);

        return view('admin.iaf_code.show', compact('iafCode'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $technicalClusters = TechnicalCluster::all();
        $iafCode = FirstIafCode::find($id);
        $codes = SubScheme::all();
        // dd($iafCode->technicalCluster->name);

        return view('admin.iaf_code.edit', compact('iafCode', 'technicalClusters', 'codes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $iafCode = FirstIafCode::find($id);
        $iafCode->code = $request->code;
        $iafCode->technical_cluster_id = $request->technical_cluster_id;
        $iafCode->iaf_code = $request->iaf_code;
        $iafCode->description = $request->description;
        $iafCode->update();

        return to_route('iaf-code.index')->with('success', 'IAF Code Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $iafCode = FirstIafCode::find($id);
        $iafCode->delete();

        return to_route('iaf-code.index')->with('success', 'IAF Code Deleted Successsfully');
    }

    public function getIafCodeById($code)
    {
        // dd($code);
        $iafCodes = FirstIafCode::with('technicalCluster')
                ->where('code', $code)
                ->get();

        return response()->json($iafCodes);
    }
}
