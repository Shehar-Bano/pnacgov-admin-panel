<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category22000;
use App\Models\Cluster22000;
use Illuminate\Http\Request;

class Category22000Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view category'])->only(['index']);
        $this->middleware(['permission:create category'])->only(['create']);
        $this->middleware(['permission:edit category'])->only(['edit']);
        $this->middleware('permission:delete category')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category22000::all();

        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clusters = Cluster22000::all(); // Assuming you have a Cluster22000 model
        return view('admin.category.create', compact('clusters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $category = new Category22000();
        $category->category_name = $request->category_name;
        $category->cluster_id = $request->cluster_id;
        $category->save();

        return to_route('category-22000.index')->with('success', 'Category Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category22000::where('id', $id)->first();
        // dd($agendas);

        return view('admin.category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category22000::find($id);
        $clusters = Cluster22000::all();

        return view('admin.category.edit', compact('category', 'clusters'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $category = Category22000::find($id);
        $category->category_name = $request->category_name;
        $category->update();

        return to_route('category-22000.index')->with('success', 'Category Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category22000::find($id);
        $category->delete();

        return to_route('category-22000.index')->with('success', 'Category Deleted Successfully');
    }
}
