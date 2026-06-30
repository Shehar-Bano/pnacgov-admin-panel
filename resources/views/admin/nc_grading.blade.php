@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'NC Grading')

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
                            <h1>NC Grading</h1>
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
                            <th>Grading Name</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($ncGradings as $index => $grading)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $grading->grading_name }}</td>
                                <td>
                                    <!-- Edit Button -->
                                    <a href="#" class="btn btn-sm btn-primary edit-btn"
                                       data-id="{{ $grading->id }}"
                                       data-name="{{ htmlspecialchars($grading->grading_name, ENT_QUOTES, 'UTF-8') }}"
                                       data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-danger delete-btn"
                                            data-id="{{ $grading->id }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    {{-- Add Modal --}}
                    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add NC Grading</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('nc-grading.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="grading-name-add" class="form-label">Grading Name</label>
                                            <input type="text" class="form-control" id="grading-name-add"
                                                   name="grading_name" required>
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
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit NC Grading</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="editForm" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" id="edit-id" name="id">
                                        <div class="mb-3">
                                            <label for="grading-name-edit" class="form-label">Grading Name</label>
                                            <input type="text" class="form-control" id="grading-name-edit"
                                                   name="grading_name" required>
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
                    <div class="modal fade" id="deleteModal" tabindex="-1"
                         aria-labelledby="deleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel">Delete NC Grading</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you want to delete this NC Grading?</p>
                                </div>
                                <div class="modal-footer">
                                    <form id="deleteForm" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> {{-- /.page-inner --}}
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // DataTable
        if (window.jQuery && $.fn.DataTable) {
            $('#myTable').DataTable();
        }

        // Edit button handler
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;

                document.getElementById('editForm').action = "{{ url('nc-grading/update') }}/" + id;
                document.getElementById('edit-id').value = id;
                document.getElementById('grading-name-edit').value = name;
            });
        });

        // Delete button handler
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                document.getElementById('deleteForm').action = "{{ url('nc-grading/delete') }}/" + id;
            });
        });
    });
</script>

@endsection
