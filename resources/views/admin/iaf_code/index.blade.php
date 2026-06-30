@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'IAf Code')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            @can('create 9001 14001 45001')
            <div class="">
                <a href="{{ route('iaf-code.create') }}" class="btn btn-success float-right">New IAF Code</a>
            </div>
            @endcan
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h4 class="m-0">All IAF Code</h4>
                </div><!-- /.col -->
                <div class="col-md-12 mt-2">
                    <button class="btn btn-outline-success active" id="IAF9001">9001</button>
                    <button class="btn btn-outline-success" id="IAF14001">14001</button>
                    <button class="btn btn-outline-success" id="IAF45001">45001</button>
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
                    <div class="card" id="IAF9001Table">
                        <div class="card-header">
                            <h3 class="card-title">IAF 9001 Code List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Technical Cluster</th>
                                        <th>IAF Code</th>
                                        <th>Description</th>
                                        <th>Code</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="iaf-table-body">
                                    @foreach ($iafCode9001 as $key => $code)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $code->technicalCluster->name ?? '' }}</td>
                                        <td>{{ $code->iaf_code }}</td>
                                        <td>{{ $code->description }}</td>
                                        <td>{{ $code->code }}</td>
                                        <td class="d-flex">
                                            @can('edit 9001 14001 45001')
                                            <a href="{{ route('iaf-code.edit',$code->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete 9001 14001 45001')
                                            <form action="{{ route('iaf-code.destroy', $code->id) }}" method="post">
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

            <div class="row">
                <div class="col-12">
                    <div class="card" id="IAF14001Table" style="display: none;">
                        <div class="card-header">
                            <h3 class="card-title">IAF 14001 Code List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Technical Cluster</th>
                                        <th>IAF Code</th>
                                        <th>Description</th>
                                        <th>Code</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($iafCode14001 as $key => $code)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $code->technicalCluster->name ?? '' }}</td>
                                        <td>{{ $code->iaf_code }}</td>
                                        <td>{{ $code->description }}</td>
                                        <td>{{ $code->code }}</td>
                                        <td class="d-flex">
                                            @can('edit 9001 14001 45001')
                                            <a href="{{ route('iaf-code.edit',$code->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete 9001 14001 45001')
                                            <form action="{{ route('iaf-code.destroy', $code->id) }}" method="post">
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


            <div class="row">
                <div class="col-12">
                    <div class="card" id="IAF45001Table" style="display: none;">
                        <div class="card-header">
                            <h3 class="card-title">IAF 45001 Code List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example3" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Technical Cluster</th>
                                        <th>IAF Code</th>
                                        <th>Description</th>
                                        <th>Code</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($iafCode45001 as $key => $code)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $code->technicalCluster->name ?? '' }}</td>
                                        <td>{{ $code->iaf_code }}</td>
                                        <td>{{ $code->description }}</td>
                                        <td>{{ $code->code }}</td>
                                        <td class="d-flex">
                                            @can('edit 9001 14001 45001')
                                            <a href="{{ route('iaf-code.edit',$code->id) }}" class="btn btn-primary btn-sm">Edit</a>&nbsp;
                                            @endcan
                                            @can('delete 9001 14001 45001')
                                            <form action="{{ route('iaf-code.destroy', $code->id) }}" method="post">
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
        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
@section('script')
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script>

     $(document).ready(function () {
        $('#example1').DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
    });



    $(document).ready(function() {
    $('#IAF9001').click(function() {
        $('#IAF9001Table').show();
        $('#IAF14001Table').hide();
        $('#IAF45001Table').hide();
    });

    $('#IAF14001').click(function() {
        $('#IAF14001Table').show();
        $('#IAF9001Table').hide();
        $('#IAF45001Table').hide();
    });

    $('#IAF45001').click(function() {
        $('#IAF45001Table').show();
        $('#IAF9001Table').hide();
        $('#IAF14001Table').hide();
    });
  });
</script>



@endsection
