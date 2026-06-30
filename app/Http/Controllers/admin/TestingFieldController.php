<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use App\Models\SubField;
use App\Models\TestingField;
use Illuminate\Http\Request;

class TestingFieldController extends Controller
{
     public function __construct()
    {
        $this->middleware(['permission:view testing field'])->only(['index']);
        $this->middleware(['permission:create testing field'])->only(['create']);
        $this->middleware(['permission:edit testing field'])->only(['edit']);
        $this->middleware('permission:delete testing field')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all TestingFields
        $testingFields = TestingField::all();

        // Group by sub_field_name and map with required data
        $groupedFields = $testingFields->groupBy('sub_field_name')->map(function ($items) {
            return [
                'id' => $items->first()->id,
                'testing_names' => $items->pluck('testing_name')->unique()->values(),
                'scheme_id' => $items->first()->scheme_id,
            ];
        });

        // Now get only those schemes that are present in the groupedFields
        $usedSchemes = Scheme::whereIn('id', $groupedFields->pluck('scheme_id')->unique())->get();


        // $groupedFields = TestingField::all()
        //     ->groupBy('sub_field_name')
        //     ->map(function ($items) {
        //         return [
        //             'id' => $items->first()->id, // You can use `min('id')` if needed
        //             'testing_names' => $items->pluck('testing_name')->unique()->values(),
        //             'scheme_id' => $items->first()->scheme_id,
        //         ];
        //     });
        //     $schemes = Scheme::whereIn('id', $groupedFields->pluck('scheme_id'))->get();
        return view('admin.testing_field.index', compact('groupedFields', 'usedSchemes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schemes = Scheme::all();
        $subFields = SubField::all();
        return view('admin.testing_field.create', compact('schemes', 'subFields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $testingField = new TestingField();
        $testingField->scheme_id = $request->scheme_id;
        // $testingField->sub_field_id = $request->sub_field_id;
        $testingField->sub_field_name = $request->sub_field_name;
        $testingField->testing_name = $request->testing_name;
        $testingField->save();

        return to_route('testing-field.index')->with('success', 'Testing Field Added Successsfully');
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
        $testingField = TestingField::find($id);
        $schemes = Scheme::all();
        $subFields = SubField::all();
        return view('admin.testing_field.edit', compact('testingField', 'schemes', 'subFields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $testingField = TestingField::find($id);
        $testingField->scheme_id = $request->scheme_id;
        $testingField->sub_field_name = $request->sub_field_name;
        $testingField->testing_name = $request->testing_name;

        $testingField->update();

        return to_route('testing-field.index')->with('success', 'Testing Field Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testingField = TestingField::find($id);
        $testingField->delete();

        return to_route('testing-field.index')->with('success', 'Testing Field Deleted Successsfully');
    }

    public function getByScheme($schemeId)
    {
        $subFields = SubField::where('scheme_id', $schemeId)->get();

        $result = [];

        foreach ($subFields as $sub) {
            $names = explode(',', $sub->sub_field_name);
            foreach ($names as $name) {
                $result[] = [
                    'id' => $sub->id,
                    'sub_field_name' => trim($name)
                ];
            }
        }
        return response()->json($result);
    }


    public function searchFiltering(Request $request, $scheme)
    {


        $allSchemes = Scheme::all();

        $schemeIds = TestingField::select('scheme_id')->distinct()->pluck('scheme_id');
        $usedSchemes = Scheme::whereIn('id', $schemeIds)->get();

        if ($scheme) {
            $testingFields = TestingField::whereHas('scheme', function ($query) use ($scheme) {
                $query->where('scheme_name', $scheme);
            })->get();
        } else {
            $testingFields = TestingField::all();
        }

        $groupedFields = $testingFields->groupBy('sub_field_name')->map(function ($items) {
            return [
                'id' => $items->first()->id,
                'testing_names' => $items->pluck('testing_name')->unique()->values(),
                'scheme_id' => $items->first()->scheme_id,
            ];
        });







        // $testingFields = TestingField::whereHas('scheme', function ($query) use ($scheme) {
        //     $query->where('scheme_name', $scheme);
        // })->get();

        // $groupedFields = $testingFields->groupBy('sub_field_name')->map(function ($items) {
        //     return [
        //         'id' => $items->first()->id,
        //         'testing_names' => $items->pluck('testing_name')->unique()->values(),
        //          'scheme_id' => $items->first()->scheme_id,
        //     ];
        // });
        // $schemes = Scheme::whereIn('id', $groupedFields->pluck('scheme_id'))->get();
        // dd($groupedFields);

        return view('admin.testing_field.index', compact('groupedFields', 'usedSchemes'));
    }

}
