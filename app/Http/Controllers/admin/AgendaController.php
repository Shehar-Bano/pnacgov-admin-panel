<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\AssessmentType;
use App\Models\Scheme;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view agenda'])->only(['index']);
        $this->middleware(['permission:create agenda'])->only(['create']);
        $this->middleware(['permission:edit agenda'])->only(['edit']);
        $this->middleware('permission:delete agenda')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all Agendas
        $agendas = Agenda::with('assessmentType', 'scheme')->get();
        // dd($agendas);

        return view('admin.agenda.index', compact('agendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assessmentTypes = AssessmentType::all();
        $schemes = Scheme::all();

        return view('admin.agenda.create', compact('assessmentTypes', 'schemes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $agenda = new Agenda();
        $agenda->no_of_days = $request->no_of_days;
        $agenda->agenda_text = $request->agenda_text;
        $agenda->scheme_id = $request->scheme_id;
        $agenda->assessment_type_id = $request->assessment_type_id;
        $agenda->save();

        return to_route('agenda.index')->with('success', 'Agenda Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $agenda = Agenda::where('id', $id)->first();
        // dd($agendas);

        return view('admin.agenda.show', compact('agenda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assessmentTypes = AssessmentType::all();
        $schemes = Scheme::all();
        $agenda = Agenda::find($id);
        return view('admin.agenda.edit', compact('agenda', 'assessmentTypes', 'schemes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $agenda = Agenda::find($id);
        $agenda->no_of_days = $request->no_of_days;
        $agenda->agenda_text = $request->agenda_text;
        $agenda->scheme_id = $request->scheme_id;
        $agenda->assessment_type_id = $request->assessment_type_id;
        $agenda->update();

        return to_route('agenda.index')->with('success', 'Agenda Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agenda = Agenda::find($id);
        $agenda->delete();

        return to_route('agenda.index')->with('success', 'Agenda Deleted Successsfully');
    }
}
