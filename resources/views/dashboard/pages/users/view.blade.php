@extends('dashboard.layout.main')

@section('body')



    <main class="rivo-content">
        <div class="rivo-page-header d-flex flex-wrap justify-content-between align-items-start gap-3">
          <div>
            <h1>Users</h1>
            <div class="rivo-breadcrumb"><a href="index.html">Dashboard</a> / Users</div>
          </div>
        </div>

        <div class="rivo-filter-bar">
          <div class="rivo-search-inline">
            <i class="bi bi-search"></i>
            <input type="search" placeholder="Search users...">
          </div>
          <select class="form-select" style="width: auto;">
            <option>All Roles</option>
            <option>Admin</option>
            <option>Customer</option>
            <option>Vendor</option>
          </select>
          <select class="form-select" style="width: auto;">
            <option>All Status</option>
            <option>Active</option>
            <option>Inactive</option>
            <option>Pending</option>
          </select>
        </div>

        <div class="rivo-card">
          <div class="table-responsive">
            <table class="table rivo-table mb-0">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Email</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>

                @foreach ($users as $value )
                <tr>
                  <td>{{$value->name}}</td>
                  <td>{{$value->email}}</td>
                  <td>
                    <button class="rivo-action-btn" title="View"><i class="bi bi-eye"></i></button>
                    <button class="rivo-action-btn" title="Edit"><i class="bi bi-pencil"></i></button>
                    <button class="rivo-action-btn danger" title="Delete"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
                @endforeach


              </tbody>
            </table>
          </div>
        </div>
      </main>




@endsection
