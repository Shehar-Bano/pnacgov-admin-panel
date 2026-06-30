<section class="content">
    <div class="container-fluid">
        <div class="row">
            @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm alert alert-success w-100">{{ __('Profile Update Successfully.') }}</p>
            @endif


            {{-- <div class="col-md-6">
                <!-- general form elements -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Profile Information</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <div class="form-group">
                            <img src="{{ url('storage/'.$user->user_img) }}" class="rounded-circle" width="80">
                        </div>

                        <div class="form-group row align-items-center">
                            <label class="col-sm-3 form-label">Name</label>
                            <div class="col-sm-9">
                                <input name="name" type="text" class="form-control form-control-underline" value="{{ $user->name }}" readonly />
                            </div>
                        </div>

                        <div class="form-group row align-items-center">
                            <label class="col-sm-3 form-label">Email</label>
                            <div class="col-sm-9">
                                <input name="email" type="email" class="form-control form-control-underline" value="{{ $user->email }}" readonly />
                            </div>
                        </div>

                        <div class="form-group row align-items-center">
                            <label class="col-sm-3 form-label">Role</label>
                            <div class="col-sm-9">
                                <input type="text" readonly class="form-control form-control-underline" value="{{ $user->role_id }}" />
                            </div>
                        </div>

                    </div>
                </div>
            </div> --}}


            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Update Profile</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <div class="card-body">
                            <div class="form-group">
                                <x-input-label for="user_img" :value="__('User Image')" />
                                <x-text-input name="user_img" type="file" class="form-control" :value="old('user_img', $user->user_img)" required />
                                <img src="{{ url('storage/'.$user->user_img) }}" width="60px" class="mt-2">
                                <x-input-error class="mt-2 text-danger" :messages="$errors->get('user_img')" />
                            </div>
                            <div class="form-group">
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" name="name" type="text" class="form-control" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2 text-danger" :messages="$errors->get('name')" />
                            </div>
                            <div class="form-group">
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" name="email" type="email" class="form-control" :value="old('email', $user->email)" readonly required autocomplete="username" />
                                <x-input-error class="mt-2 text-danger" :messages="$errors->get('email')" />
                            </div>
                            <div class="form-group">
                                <x-input-label for="email" :value="__('User Role')" />
                                <div class="form-group">
                                    <input type="text" readonly value="{{ $user->role_id }}" class="form-control">
                                </div>
                                <x-input-error class="mt-2 text-danger" :messages="$errors->get('user_role')" />
                            </div>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success" type>{{ __('Save') }}</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-danger">Back</a>
                            <a href="{{ route('change.password') }}" class="btn btn-primary">Change Password</a>
                        </div>
                    </form>
                </div>
                <!-- /.card -->
            </div>

            <!--/.col (left) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
