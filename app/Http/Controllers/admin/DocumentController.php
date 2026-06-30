<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view document'])->only(['index']);
        $this->middleware(['permission:create document'])->only(['create']);
        $this->middleware(['permission:edit document'])->only(['edit']);
        $this->middleware('permission:delete document')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::all();
        return view('admin.document.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.document.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $document = new Document();
        $document->document_name = $request->document_name;
        $document->save();

        return to_route('document.index')->with('success', 'Document Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $document = Document::find($id);
        return view('admin.document.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $document = Document::find($id);
        return view('admin.document.edit', compact('document'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $document = document::find($id);
        $document->document_name = $request->document_name;
        $document->update();

        return to_route('document.index')->with('success', 'Document Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $document = Document::find($id);
        $document->delete();

        return to_route('document.index')->with('success', 'Document Deleted Successsfully');
    }
}
