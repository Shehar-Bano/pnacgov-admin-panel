<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category22000;
use App\Models\SubCategory22000;
use Illuminate\Http\Request;

class SubCategory22000Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view sub category'])->only(['index']);
        $this->middleware(['permission:create sub category'])->only(['create']);
        $this->middleware(['permission:edit sub category'])->only(['edit']);
        $this->middleware('permission:delete sub category')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subCategories = SubCategory22000::all();

        return view('admin.sub_category.index', compact('subCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category22000::all(); // Assuming you have a Category22000 model
        return view('admin.sub_category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $subCategory = new SubCategory22000();
        $subCategory->sub_name = $request->sub_name;
        $subCategory->category_id = $request->category_id;
        $subCategory->save();

        return to_route('sub-category-22000.index')->with('success', 'Sub Category Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subCategory = SubCategory22000::where('id', $id)->first();
        // dd($agendas);

        return view('admin.sub_category.show', compact('subCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subCategory = SubCategory22000::find($id);
        $categories = Category22000::all(); // Assuming you have a Category22000 model
        return view('admin.sub_category.edit', compact('subCategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $subCategory = SubCategory22000::find($id);
        $subCategory->sub_name = $request->sub_name;
        $subCategory->category_id = $request->category_id;
        $subCategory->update();

        return to_route('sub-category-22000.index')->with('success', 'Sub Category Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subCategory = SubCategory22000::find($id);
        $subCategory->delete();

        return to_route('sub-category-22000.index')->with('success', 'Sub Category Deleted Successfully');
    }
}
