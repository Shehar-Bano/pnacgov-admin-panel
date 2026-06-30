<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApplicationFormController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view application forms')->only(['index', 'show']);
        $this->middleware('permission:create application forms')->only(['create', 'store']);
        $this->middleware('permission:edit application forms')->only(['edit', 'update']);
        $this->middleware('permission:delete application forms')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applicationForms = ApplicationForm::latest()->get();

        return view('admin.application_forms.index', compact('applicationForms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.application_forms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        ApplicationForm::create([
            'application_name' => $data['application_name'],
            'slug' => $this->makeUniqueSlug($data['application_name']),
            'description' => $data['description'] ?? null,
            'form_schema' => $data['form_schema'],
            'status' => $data['status'],
        ]);

        return to_route('application-forms.index')->with('success', 'Application Form Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $applicationForm = ApplicationForm::findOrFail($id);

        return view('admin.application_forms.edit', compact('applicationForm'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return to_route('application-forms.edit', $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $applicationForm = ApplicationForm::findOrFail($id);
        $data = $this->validatedData($request);

        $applicationForm->update([
            'application_name' => $data['application_name'],
            'slug' => $this->makeUniqueSlug($data['application_name'], $applicationForm->id),
            'description' => $data['description'] ?? null,
            'form_schema' => $data['form_schema'],
            'status' => $data['status'],
        ]);

        return to_route('application-forms.index')->with('success', 'Application Form Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $applicationForm = ApplicationForm::findOrFail($id);
        $applicationForm->delete();

        return to_route('application-forms.index')->with('success', 'Application Form Deleted Successfully');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'application_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'form_schema' => 'required|json',
        ]);

        $schema = json_decode($validated['form_schema'], true);

        if (! $this->isValidFormSchema($schema)) {
            back()->withInput()->with('error', 'Please add at least one section with one valid field.')->throwResponse();
        }

        $validated['form_schema'] = $schema;

        return $validated;
    }

    private function isValidFormSchema(?array $schema): bool
    {
        if (! isset($schema['sections']) || ! is_array($schema['sections']) || count($schema['sections']) === 0) {
            return false;
        }

        foreach ($schema['sections'] as $section) {
            if (empty($section['title']) || empty($section['fields']) || ! is_array($section['fields'])) {
                return false;
            }

            foreach ($section['fields'] as $field) {
                if (empty($field['label']) || empty($field['name']) || empty($field['type'])) {
                    return false;
                }
            }
        }

        return true;
    }

    private function makeUniqueSlug(string $applicationName, ?int $ignoreId = null): string
    {
        $slug = Str::slug($applicationName);
        $slug = $slug ?: Str::random(8);
        $originalSlug = $slug;
        $count = 1;

        while (
            ApplicationForm::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }
}
