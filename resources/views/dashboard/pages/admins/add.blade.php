@extends('dashboard.layout.main')

@section('body')

  <main class="rivo-content">
        <div class="rivo-page-header">
          <h1>Add New User</h1>
          <div class="rivo-breadcrumb"><a href="index.html">Dashboard</a> / <a href="users.html">Users</a> / Add User</div>
        </div>

        <div class="alert alert-success rivo-form-success" style="display:none;" role="alert">
          <i class="bi bi-check-circle me-2"></i>User saved successfully! (Demo)
        </div>

        <div class="rivo-form-card">


          <form enctype="multipart/form-data" action="{{route('admin.store')}}" method="POST">
            @csrf
            <div class="row g-4">
              <div class="col-md-4">
                @error('img')
                <p style="color: red">{{$message}}</p>
                @enderror
                <label class="d-block mb-2 fw-semibold">Profile Image</label>
                <input name="img" type="file" class="d-none" >
                <div class="rivo-upload">
                  <i class="bi bi-cloud-arrow-up d-block"></i>
                  <p class="rivo-upload__text mb-1">Click to upload image</p>
                  <small class="text-muted">PNG, JPG up to 2MB</small>
                </div>
              </div>


              <div class="col-md-8">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="rivo-form-group">
                        @error('name')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Name</label>
                      <div class="rivo-input-wrap">

                        <input name="name" type="text" class="form-control" placeholder="John" >
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="rivo-form-group">
                        @error('address')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Address</label>
                      <div class="rivo-input-wrap">

                        <input name="address" type="text" class="form-control" >
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="rivo-form-group">
                        @error('email')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Email Address</label>
                      <div class="rivo-input-wrap">

                        <input name="email" type="email" class="form-control" placeholder="john@email.com" >
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="rivo-form-group">
                        @error('phone')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Phone Number</label>
                      <div class="rivo-input-wrap">

                        <input name="phone" type="tel" class="form-control" placeholder="+1 555-0000" >
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="rivo-form-group">
                        @error('role')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Role</label>
                      <div class="rivo-input-wrap">

                        <select name="role" class="form-select" >
                          <option value="admin">Admin</option>
                          <option value="super admin">Super Admin</option>
                          <option value="owner">Owner</option>

                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="rivo-form-group mb-0">
                        @error('password')
                <p style="color: red">{{$message}}</p>
                @enderror
                      <label>Password</label>
                      <div class="rivo-input-wrap">

                        <input name="password" type="text" class="form-control" ">
                      </div>
                    </div>
                  </div>

                    <div class="col-12">
                    <div class="rivo-form-group mb-0">
                        
                      <label>Confirm Password</label>
                      <div class="rivo-input-wrap">

                        <input name="password_confirmation" type="text" class="form-control" ">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2 flex-wrap">
              <button type="submit" class="btn btn-rivo-primary"><i class="bi bi-check-lg me-2"></i>Submit</button>
              <button type="button" class="btn btn-rivo-outline rivo-form-reset"><i class="bi bi-arrow-counterclockwise me-2"></i>Reset</button>
              <a href="users.html" class="btn btn-rivo-outline">Cancel</a>
            </div>
          </form>
        </div>
      </main>

@endsection
