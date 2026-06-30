@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Sub Category')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create sub category')
            <div class="">
                <a href="{{ route('sub-category-22000.create') }}" class="btn btn-success float-right">New Sub Category</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All Sub Categories</h4>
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
                            <h3 class="card-title">Sub Categories List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($subCategories as $key => $subCategory)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $subCategory->category->category_name }}</td>
                                        <td>{{ $subCategory->sub_name }}</td>
                                        <td class="d-flex">
                                            @can('edit sub category')
                                            <a href="{{ route('sub-category-22000.edit',$subCategory->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete sub category')
                                            <form action="{{ route('sub-category-22000.destroy', $subCategory->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>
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
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
