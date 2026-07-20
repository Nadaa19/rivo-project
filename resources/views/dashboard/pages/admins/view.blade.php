@extends('dashboard.layout.main')

@section('body')
    <main class="rivo-content">
        <div class="rivo-page-header d-flex flex-wrap justify-content-between align-items-start gap-3">
          <div>
            <h1>Administrators</h1>
            <div class="rivo-breadcrumb"><a href="index.html">Dashboard</a> / Admins</div>
          </div>
          <a href="{{ route('admin.create')}}" class="btn btn-rivo-primary"><i class="bi bi-person-plus me-2"></i>Add Admin</a>
        </div>

        <!-- Admin Cards -->
        <div class="row g-4 mb-4">
          <div class="col-sm-6 col-lg-3">
            <div class="rivo-admin-card">
              <img src="{{ asset('storage/'. Auth::guard('dash')->user()->img)}}" alt="Sarah Mitchell">
              <div class="rivo-admin-card__name">{{Auth::guard('dash')->user()->name}}</div>
              <div class="rivo-admin-card__role">{{Auth::guard('dash')->user()->role}}</div>
              <!-- <span class="rivo-badge success">Active</span> -->
              <div class="rivo-permissions">
                <span class="rivo-permission-tag">Full Access</span>
                <span class="rivo-permission-tag">Users</span>
                <span class="rivo-permission-tag">Orders</span>
                <span class="rivo-permission-tag">Settings</span>
              </div>
            </div>
          </div>

        </div>

        <!-- Admins Table -->
        <div class="rivo-card">
          <div class="rivo-card__header">
            <h3 class="rivo-card__title">All Administrators</h3>
          </div>
          <div class="table-responsive">
            <table class="table rivo-table mb-0">
              <thead>
                <tr>
                  <th>Admin</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Phone</th>
                  <th>Address</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($admins as $key => $value)
                     <tr>
                  <td><div class="rivo-table__user"><img src="{{ asset('storage/' . $value->img) }}"><span>{{$value['name']}}</span></div></td>
                  <td>{{$value['email']}}</td>
                  <td><span class="rivo-badge primary">{{$value['role']}}</span></td>
                  <td>{{$value['phone']}}</td>
                  <td>{{$value['address']}}</td>
                  <td class="d-flex">
                    <a href="{{route('admin.edit',$value->id)}}" class="rivo-action-btn"><i class="bi bi-pencil"></i></a>
                    <form action="{{route('admin.destroy', $value->id)}}" method="POST">
                        @csrf
                        @method('delete')
                    <button class="rivo-action-btn"><i class="bi bi-shield"></i></button>

                    </form>
                  </td>
                </tr>
                @endforeach


              </tbody>
            </table>
          </div>
        </div>
      </main>

@endsection
