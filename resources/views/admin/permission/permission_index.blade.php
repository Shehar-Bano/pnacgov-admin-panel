@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="mb-2">
                <button class="btn btn-success float-right" id="addPermissionBtn">New Permission</button>
            </div>
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1 class="m-0">All Permission</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Permission List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Permission Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $index => $permission)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $permission->name }}</td>



                                        <td>
                                            <button type="submit" class="editPermissionBtn" style="border: none; background: none;"
                                                data-id="{{ $permission->id }}"
                                                data-name="{{ $permission->name }}">
                                                <i class="fas fa-edit text-danger"></i>
                                            </button>

                                                <button data-bs-toggle="modal" data-bs-target="#deletePermissionModal{{ $permission->id }}"  style="border: none; background: none;">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deletePermissionModal{{ $permission->id }}" tabindex="-1" aria-labelledby="deletePermissionModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('permission.destroy', $permission->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirm Delete</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are you sure you want to delete this item?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>



                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

                <!-- /.col -->
            </div>
            <!-- /.row -->
            <!-- /.row -->
        </div>


       <!-- Add/Edit Permission Modal -->
        <div class="modal fade" id="PermissionModal" tabindex="-1" aria-labelledby="PermissionModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form id="permissionForm" method="POST">
                    @csrf
                    <input type="hidden" name="permission_id" id="permission_id">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="permissionModalTitle">Create Permission</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="">
                                <label for="permissionName">Permission</label>
                                <input type="text" name="name" id="permissionName" class="form-control" placeholder="Enter Permission">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="permissionSubmitBtn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
@section('script')
<script>
    $(document).ready(function() {
    // Open modal for Add
    $('#addPermissionBtn').on('click', function() {
        $('#permissionModalTitle').text('Create Permission');
        $('#permissionForm').attr('action', '{{ route("permission.create") }}');
        $('#permissionForm').attr('method', 'POST');
        $('#permission_id').val('');
        $('#permissionName').val('');
        $('#PermissionModal').modal('show');
    });
});

// Open modal for Edit
$(document).on('click', '.editPermissionBtn', function() {
    let id = $(this).data('id');
    let name = $(this).data('name');

    $('#permissionModalTitle').text('Edit Permission');
    $('#permissionForm').attr('action', '/permission/' + id + '/update');
    $('#permissionForm').attr('method', 'POST');

    // Avoid duplicate _method fields
    $('#permissionForm input[name="_method"]').remove();
    $('#permissionForm').append('<input type="hidden" name="_method" value="POST">');

    $('#permission_id').val(id);
    $('#permissionName').val(name);
    $('#PermissionModal').modal('show');
});


</script>
@endsection
