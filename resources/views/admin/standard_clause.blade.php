@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Type')

<div class="content-wrapper">
    <div class="wrapper">
        <div class="main-panel">
            <div class="container">
                <div class="page-inner">

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-center pt-2 pb-4">
                        <div>
                            <h1>Standard Clauses</h1>
                        </div>
                        <div>
                            <!-- Button to trigger Add Modal -->
                            <a href="#" class="btn text-white" style="background: #31ce36;" data-bs-toggle="modal"
                               data-bs-target="#addModal">
                                Add New
                            </a>
                        </div>
                    </div>

                    {{-- DataTable --}}
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Serial No</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($standardClauses as $index => $standard)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $standard->title }}</td>
                                    <td>
                                        <!-- Edit Button -->
                                        <a href="#" class="btn btn-sm btn-primary edit-btn"
                                           data-id="{{ $standard->id }}"
                                           data-title="{{ htmlspecialchars($standard->title, ENT_QUOTES, 'UTF-8') }}"
                                           data-bs-toggle="modal"
                                           data-bs-target="#editModal">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <button class="btn btn-sm btn-danger delete-btn"
                                                data-id="{{ $standard->id }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteConfirmationModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Add Modal --}}
                    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel"
                         aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add Standard Clause</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="addForm" action="{{ route('standard-clauses.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="add-title" class="form-label">Title</label>
                                            <input type="text" class="form-control" id="add-title" name="title" required>
                                        </div>
                                        <button type="submit" class="btn text-white" style="background: #31ce36;">
                                            Save
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                         aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Standard Clause</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{-- action will be set dynamically by JS --}}
                                    <form id="editForm" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" id="edit-id" name="id" value="">
                                        <div class="mb-3">
                                            <label for="edit-title" class="form-label">Title</label>
                                            <input type="text" class="form-control" id="edit-title" name="title" required>
                                        </div>
                                        <button type="submit" class="btn text-white" style="background: #31ce36;">
                                            Update
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Delete Confirmation Modal --}}
                    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
                         aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Delete Standard Clause</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you want to delete this Standard Clause?</p>
                                </div>
                                <div class="modal-footer">
                                    <form id="deleteForm" action="" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> {{-- /.page-inner --}}
            </div> {{-- /.container --}}
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize DataTable (requires DataTables + jQuery loaded)
        if (window.jQuery && $.fn.DataTable) {
            $('#myTable').DataTable();
        }

        // Edit button - set edit form action and prefill values
        document.querySelectorAll('.edit-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                var title = this.getAttribute('data-title') || '';

                // Set edit form action to /standard-clauses/update/{id}
                document.getElementById('editForm').action = "{{ url('standard-clauses/update') }}/" + id;

                // Prefill hidden id and title field
                document.getElementById('edit-id').value = id;
                document.getElementById('edit-title').value = title;
            });
        });

        // Delete button - set delete form action
        document.querySelectorAll('.delete-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                document.getElementById('deleteForm').action = "{{ url('standard-clauses/delete') }}/" + id;
            });
        });

        // Clear add form when Add Modal opens (optional but helpful)
        var addModalEl = document.getElementById('addModal');
        if (addModalEl) {
            addModalEl.addEventListener('show.bs.modal', function () {
                var addTitle = document.getElementById('add-title');
                if (addTitle) addTitle.value = '';
            });
        }
    });
</script>

@endsection
