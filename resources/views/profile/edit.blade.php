@extends('admin.layouts.adminlayout')
@section('main-content')
@section('style')
<style>
    .form-control-underline {
        border: none;
        border-bottom: 1px solid #ccc;
        border-radius: 0;
        box-shadow: none;
    }
    .form-control-underline:focus {
        border-color: #007bff;
        box-shadow: none;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 0;
        line-height: 38px;
    }
</style>
@endsection

 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">

    {{-- <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div> --}}

            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        {{-- </div>
    </div> --}}
    </div>
    @endsection
{{-- </x-app-layout> --}}
