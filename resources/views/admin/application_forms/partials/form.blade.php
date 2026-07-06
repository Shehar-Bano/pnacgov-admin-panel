@php
    $defaultSchema = [
        'sections' => [
            [
                'title' => 'Basic Information',
                'fields' => [
                    [
                        'label' => 'CAB Name',
                        'name' => 'cab_name',
                        'type' => 'text',
                        'placeholder' => '',
                        'required' => true,
                        'default_value' => '',
                        'validation' => '',
                        'options' => [],
                    ],
                ],
            ],
        ],
    ];
    $decodedFormSchema = is_string($formSchema) ? json_decode($formSchema, true) : $formSchema;
    $builderSchema = is_array($decodedFormSchema) ? $decodedFormSchema : $defaultSchema;
@endphp

@section('style')
    <style>
        .form-builder-section {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .form-builder-section-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 10px;
        }

        .form-builder-section-body {
            padding: 10px;
        }

        .form-builder-field {
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 10px;
            margin-bottom: 10px;
            background: #fff;
        }

        #jsonPreview {
            min-height: 450px;
            white-space: pre-wrap;
            font-size: 12px;
        }
    </style>
@endsection

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<input type="hidden" name="form_schema" id="form_schema">

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $applicationForm ? 'Edit Application Form' : 'Create Application Form' }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Application Name <span class="text-danger">*</span></label>
                            <select name="application_name" class="form-control" required>
                                <option value="">Select Application Name</option>
                                @foreach (\App\Models\Scheme::select('scheme_name')->distinct()->orderBy('scheme_name')->get() as $scheme)
                                    <option value="{{ $scheme->scheme_name }}"
                                        {{ old('application_name', optional($applicationForm)->application_name) == $scheme->scheme_name ? 'selected' : '' }}>
                                        {{ $scheme->scheme_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="1"
                                    {{ old('status', optional($applicationForm)->status ?? 1) == 1 ? 'selected' : '' }}>
                                    Active</option>
                                <option value="0"
                                    {{ old('status', optional($applicationForm)->status ?? 1) == 0 ? 'selected' : '' }}>
                                    Inactive</option>
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col-md-12">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', optional($applicationForm)->description) }}</textarea>
                        </div>
                    </div> --}}
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Form Builder</h5>
                    <button type="button" class="btn btn-success btn-sm" id="addSectionBtn">Add Section</button>
                </div>

                <div id="sectionsWrapper"></div>

                <div class="float-right pb-2 text-right pr-4 mb-0">
                    <a href="{{ route('application-forms.index') }}" class="btn btn-danger">Cancel</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">JSON Preview</h3>
            </div>
            <div class="card-body">
                <pre id="jsonPreview" class="bg-light border p-2 mb-0"></pre>
            </div>
        </div>
    </div> --}}
</div>

@section('script')
    <script>
        $(function() {
            var fieldTypes = ['text', 'textarea', 'email', 'number', 'date', 'select', 'radio', 'checkbox', 'file',
                'password', 'url', 'tel'
            ];
            var initialSchema = @json($builderSchema);

            function slugName(value) {
                return (value || '')
                    .toString()
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            }

            function escapeHtml(value) {
                return $('<div>').text(value || '').html();
            }

            function fieldTypeOptions(selectedType) {
                var options = '';
                fieldTypes.forEach(function(type) {
                    var label = type === 'tel' ? 'Telephone' : type.charAt(0).toUpperCase() + type.slice(1);
                    options += '<option value="' + type + '"' + (selectedType === type ? ' selected' : '') +
                        '>' + label + '</option>';
                });
                return options;
            }

            // function fieldTemplate(field) {
            //     field = field || {};
            //     var options = Array.isArray(field.options) ? field.options.join("\n") : (field.options || '');

            //     return '' +
            //         '<div class="form-builder-field">' +
            //         '<div class="d-flex justify-content-between align-items-center mb-2">' +
            //         '<strong>Field</strong>' +
            //         '<div>' +
            //         '<button type="button" class="btn btn-secondary btn-sm move-field-up">Up</button> ' +
            //         '<button type="button" class="btn btn-secondary btn-sm move-field-down">Down</button> ' +
            //         '<button type="button" class="btn btn-danger btn-sm delete-field">Delete Field</button>' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="row">' +
            //         '<div class="col-md-12">' +
            //         '<div class="form-group">' +
            //         '<label>Label <span class="text-danger">*</span></label>' +
            //         '<input type="text" class="form-control field-label" value="' + escapeHtml(field.label) +
            //         '" required>' +
            //         '</div>' +
            //         '</div>' +
            //         /*
            //         '<div class="col-md-6">' +
            //         '<div class="form-group">' +
            //         '<label>Field Name <span class="text-danger">*</span></label>' +
            //         '<input type="text" class="form-control field-name" value="' + escapeHtml(field.name) +
            //         '" required>' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-6">' +
            //         '<div class="form-group">' +
            //         '<label>Field Type</label>' +
            //         '<select class="form-control field-type">' + fieldTypeOptions(field.type || 'text') +
            //         '</select>' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-6">' +
            //         '<div class="form-group">' +
            //         '<label>Placeholder</label>' +
            //         '<input type="text" class="form-control field-placeholder" value="' + escapeHtml(field
            //             .placeholder) + '">' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-6">' +
            //         '<div class="form-group">' +
            //         '<label>Default Value</label>' +
            //         '<input type="text" class="form-control field-default" value="' + escapeHtml(field
            //             .default_value) + '">' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-6">' +
            //         '<div class="form-group">' +
            //         '<label>Validation</label>' +
            //         '<input type="text" class="form-control field-validation" value="' + escapeHtml(field
            //             .validation) + '">' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-12">' +
            //         '<div class="form-group">' +
            //         '<label>Options</label>' +
            //         '<textarea rows="2" class="form-control field-options" placeholder="One option per line">' +
            //         escapeHtml(options) + '</textarea>' +
            //         '</div>' +
            //         '</div>' +
            //         '<div class="col-md-12">' +
            //         '<div class="form-check">' +
            //         '<input type="checkbox" class="form-check-input field-required"' + (field.required ?
            //             ' checked' : '') + '>' +
            //         '<label class="form-check-label">Required</label>' +
            //         '</div>' +
            //         '</div>' +
            //         */
            //         '</div>' +
            //         '</div>';
            // }
            function fieldTemplate(field) {
                field = field || {};

                return `
        <div class="col-md-4 mb-3 form-builder-field">
            <div class="card border">
                <div class="card-body p-2">

                    <div class="d-flex justify-content-between mb-2">
<label>
                        Label <span class="text-danger">*</span>

                    </label>
                     <button type="button" class="btn btn-sm btn-danger delete-field align-right">
                            <i class="fa fa-trash"></i>
                        </button>


                    </div>



                    <input type="text"
                           class="form-control field-label"
                           value="${escapeHtml(field.label)}">

                </div>
            </div>
        </div>
    `;
            }

            function sectionTemplate(section) {
                section = section || {};
                return '' +
                    '<div class="form-builder-section">' +
                    '<div class="form-builder-section-header">' +
                    '<div class="row align-items-center">' +
                    '<div class="col-md-8">' +
                    '<input type="text" class="form-control section-title" value="' + escapeHtml(section.title ||
                        'New Section') + '" required>' +
                    '</div>' +
                    '<div class="col-md-4 text-right">' +
                    '<button type="button" class="btn btn-success btn-sm add-field">Add Field</button> ' +
                    '<button type="button" class="btn btn-danger btn-sm delete-section">Delete Section</button>' +
                    '</div>' +
                    '</div>' +
                    '</div>' +
                    '<div class="form-builder-section-body">' +
                    '<div class="row fields-wrapper"></div>' +
                    '</div>' +
                    '</div>';
            }

            function addSection(section) {
                var $section = $(sectionTemplate(section));
                $('#sectionsWrapper').append($section);

                if (section && Array.isArray(section.fields) && section.fields.length) {
                    section.fields.forEach(function(field) {
                        $section.find('.fields-wrapper').append(fieldTemplate(field));
                    });
                } else {
                    $section.find('.fields-wrapper').append(fieldTemplate({
                        type: 'text'
                    }));
                }

                refreshSchema();
            }

            function buildSchema() {
                var schema = {
                    sections: []
                };

                $('.form-builder-section').each(function() {
                    var $section = $(this);
                    var section = {
                        title: $section.find('.section-title').val(),
                        fields: []
                    };

                    $section.find('.form-builder-field').each(function() {
                        var $field = $(this);
                        var label = $field.find('.field-label').val() || '';
                        var optionsVal = $field.find('.field-options').val() || '';
                        var options = optionsVal ? optionsVal
                            .split(/\r?\n/)
                            .map(function(option) {
                                return option.trim();
                            })
                            .filter(function(option) {
                                return option.length > 0;
                            }) : [];

                        section.fields.push({
                            label: label,
                            name: $field.find('.field-name').val() || slugName(label),
                            type: $field.find('.field-type').val() || 'text',
                            placeholder: $field.find('.field-placeholder').val() || '',
                            required: $field.find('.field-required').is(':checked') ||
                                false,
                            default_value: $field.find('.field-default').val() || '',
                            validation: $field.find('.field-validation').val() || '',
                            options: options
                        });
                    });

                    schema.sections.push(section);
                });

                return schema;
            }

            function refreshSchema() {
                var schema = buildSchema();
                var schemaJson = JSON.stringify(schema, null, 4);
                $('#form_schema').val(schemaJson);
                $('#jsonPreview').text(schemaJson);
            }

            $('#addSectionBtn').on('click', function() {
                addSection();
            });

            $('#sectionsWrapper').on('click', '.delete-section', function() {
                if ($('.form-builder-section').length > 1) {
                    $(this).closest('.form-builder-section').remove();
                    refreshSchema();
                }
            });

            $('#sectionsWrapper').on('click', '.add-field', function() {
                $(this).closest('.form-builder-section').find('.fields-wrapper').append(fieldTemplate({
                    type: 'text'
                }));
                refreshSchema();
            });

            $('#sectionsWrapper').on('click', '.delete-field', function() {
                var $fieldsWrapper = $(this).closest('.fields-wrapper');
                if ($fieldsWrapper.find('.form-builder-field').length > 1) {
                    $(this).closest('.form-builder-field').remove();
                    refreshSchema();
                }
            });

            $('#sectionsWrapper').on('click', '.move-field-up', function() {
                var $field = $(this).closest('.form-builder-field');
                $field.prev('.form-builder-field').before($field);
                refreshSchema();
            });

            $('#sectionsWrapper').on('click', '.move-field-down', function() {
                var $field = $(this).closest('.form-builder-field');
                $field.next('.form-builder-field').after($field);
                refreshSchema();
            });

            $('#sectionsWrapper').on('input change', 'input, select, textarea', function() {
                if ($(this).hasClass('field-label')) {
                    var $name = $(this).closest('.form-builder-field').find('.field-name');
                    if ($name.length && !$name.val()) {
                        $name.val(slugName($(this).val()));
                    }
                }

                if ($(this).hasClass('field-name')) {
                    $(this).val(slugName($(this).val()));
                }

                refreshSchema();
            });

            $('#applicationFormBuilderForm').on('submit', function(event) {
                refreshSchema();
                var schema = buildSchema();
                var isValid = schema.sections.length > 0;

                schema.sections.forEach(function(section) {
                    if (!section.title || !section.fields.length) {
                        isValid = false;
                    }

                    section.fields.forEach(function(field) {
                        if (!field.label || !field.name || !field.type) {
                            isValid = false;
                        }
                    });
                });

                if (!isValid) {
                    event.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Opps',
                        text: 'Please add at least one section with one valid field.',
                    });
                }
            });

            if (initialSchema && Array.isArray(initialSchema.sections) && initialSchema.sections.length) {
                initialSchema.sections.forEach(function(section) {
                    addSection(section);
                });
            } else {
                addSection();
            }

            refreshSchema();
        });
    </script>
@endsection
