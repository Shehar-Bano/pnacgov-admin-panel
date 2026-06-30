@extends('admin.layouts.adminlayout')
{{-- @section('title', 'Unauthorized') --}}

@section('content_header')
    <h1>403 - Unauthorized</h1>
@stop

@section('main-content')
<div class="error-page mt-5 pt-5">
    <h2 class="headline text-warning"> 403</h2>

    <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You are not authorized to access this page.</h3>

        <p>
            It looks like you don’t have permission to access this page.<br>
            Please contact your administrator if you think this is a mistake.
        </p>

        {{-- <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Go Back</a> --}}
        <a href="{{ route('dashboard') }}" class="btn btn-success"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    </div>
</div>
@stop
