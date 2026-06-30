@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'User')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-0">
                <div class="col-sm-6">
                    <h1 class="m-0">Permission</h1>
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

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Create Permission</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            <form method="POST" action="{{ route('permission.assign.update') }}">
                                <div class="card-body">
                                    @csrf


                                    <div class="form-group mb-3">
                                        <label>Select User:</label>
                                        <select name="user_id" class="form-control" id="userSelect" required>
                                            <option value="">-- Select User --</option>
                                            @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="mb-3">
                                        <label>Roles:</label><br>
                                        {{-- @foreach ($roles as $role) --}}
                                        <span id="roleLabel" class="badge bg-success"></span>
                                        <input type="hidden" name="roles" id="roleInput">
                                        {{-- <input type="checkbox" class="role-checkbox" id="RoleField" name="roles[]" > --}}
                                        <br>
                                        {{-- @endforeach --}}
                                    </div>


                                    <label for="Permission" style="font-size: 20px;">---Permission---</label>

                                    @foreach ($permissions as $module => $group)
                                        <div class="permission-group mb-3">
                                                <div class="">
                                                    <strong class="header" style="cursor: pointer;">
                                                        @if($module === 'Button')
                                                            <span>Tab {{ $module }}</span>
                                                            @else
                                                            <span>{{ $module }}</span>
                                                        @endif
                                                    </strong>
                                            <i class="fa-solid fa-caret-down header" style="cursor: pointer;"></i>
                                        </div>

                                        <div class="submenu-container" style="display: none;">
                                            <div class="row">
                                                @foreach ($group as $permission)
                                                <div class="col-12 {{ $module === 'Tab' ? '' : 'sub_menu' }}">
                                                    <input type="checkbox" name="permissions[]" class="item-checkbox permission-checkbox" value="{{ $permission->name }}" id="perm_{{ Str::slug($permission->name, '_') }}">
                                                    {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach


                                    {{-- @foreach ($permissions as $module => $group)
                                    <div class="permission-group mb-3">
                                        <div class="">

                                            <strong class="header" style="cursor: pointer;">{{ ($module) }}</strong>
                                            <i class="fa-solid fa-caret-down header" style="cursor: pointer;"></i>
                                        </div>
                                        <div class="submenu-container" style="display: none;">
                                            <div class="row">
                                                @foreach ($group as $permission)
                                                <div class="col-12 sub_menu">
                                                    <input type="checkbox" name="permissions[]" class="item-checkbox permission-checkbox" value="{{ $permission->name }}" id="perm_{{ Str::slug($permission->name, '_') }}">
                                                    {{ ucwords($permission->name) }}
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach --}}

                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('permission.assign.index') }}" class="btn btn-danger">Back</a>
                    </div>
                    </form>
                </div>
                <!-- /.card-body -->
            </div>
        </div>

        <!-- /.col -->
</div>
<!-- /.row -->
<!-- /.row -->
</div>
<!--/. container-fluid -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->


@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('.header').on('click', function() {
        $(this).closest('.permission-group').find('.submenu-container').slideToggle();
    });


    // Get Permission
    $('#userSelect').on('change', function() {
        let userId = $(this).val();

        // Uncheck all checkboxes first
        $('.permission-checkbox').prop('checked', false);
        $('.role-checkbox').prop('checked', false);

        if (userId) {
            $.ajax({
                url: '/get-user-permissions/' + userId
                , type: 'GET'
                , success: function(response) {
                    console.log(response);

                    // Set Permissions
                    response.permissions.forEach(function(perm) {
                        $("input.permission-checkbox[value='" + perm + "']").prop('checked', true);
                    });

                    // Set Roles
                    let roleNames = [];

                    response.roles.forEach(function(role) {
                        $("input.role-checkbox[value='" + role + "']").prop('checked', true);
                        roleNames.push(role); // collect role names
                    });

                    // Join and show in span
                    $('#roleLabel').text(roleNames.join(', '));
                    $('#roleInput').val(response.roles);
                }
                , error: function() {
                    alert('Could not load permissions and roles.');
                }
            });
        }
    });

</script>
@endsection
