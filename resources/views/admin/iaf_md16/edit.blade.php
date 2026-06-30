@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Category')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">Category</h4>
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
                            <h3 class="card-title">Edit Category</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('category-22000.update', $iaf_md16->id) }}" method="post">
                                @csrf


                                <div class="form-group">
                                    <label>Cluster</label>
                                    <select name="cluster_id" class="form-control">
                                        <option value="">Select Cluster</option>
                                        @foreach ($clusters as $cluster)
                                            <option value="{{ $cluster->id }}" {{ $cluster->id == $iaf_md16->cluster_id ? 'selected' : '' }}>{{ $cluster->cluster_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control">
                                        <option value="">Select Category</option>
                                        @foreach ($Categories as $category)
                                            <option value="{{ $category->id }}" {{ $cluster->id == $iaf_md16->cluster_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Sub Category</label>
                                    <select name="sub_category_id" class="form-control">
                                        <option value="">Select Sub Category</option>
                                        @foreach ($subCategories as $subCategory)
                                            <option value="{{ $subCategory->id }}" {{ $subCategory->id == $iaf_md16->sub_category_id ? 'selected' : '' }}>{{ $subCategory->sub_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>IAF MD16</label>
                                    <textarea type="text" name="description" id="summernote" class="form-control">{{ $iaf_md16->description }}</textarea>
                                </div>

                                <div class="float-right pb-2 text-right pr-4 mb-0">
                                    <a href="{{ route('iaf-md16-22000.index') }}" class="btn btn-danger">Cancel</a>
                                    <button type="submit" class="btn btn-success">Submit</button>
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
