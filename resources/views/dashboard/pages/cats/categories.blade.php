@extends('dashboard.layout.main')

@section('body')

  <main class="admin-content d-flex gap-3 mt-3">


                <div class="card admin-table-card w-50">
                    <div class="card-body p-0  ">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category</th>
                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($cats as $key => $value )

                                    <tr>
                                        <td>{{++$key}}</td>
                                        <td>{{$value->name}}</td>

                                        <td class="text-end">
                                            <form action="{{route('cat.destroy',$value->id)}}" method="POST">
                                                 @csrf
                                                 @method('delete')
                                                <button class="rivo-action-btn"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    @endforeach



                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>


                 <div class="card admin-table-card w-50">
                    <div class="card-body">

                        <form method="post" action="{{route('cat.store')}}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    @error('name')
                                    <p style="color: red">{{$message}}</p>
                                    @enderror
                                    <label for="userName" class="form-label">Full Name</label>
                                    <input name="name" type="text" class="form-control" id="userName" >
                                </div>

                            </div>
                            <br>
                            <div class="d-flex justify-content-end gap-2">
                                <button  class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-secondary">Add Category </button>
                            </div>
                        </form>
                    </div>
                </div>



            </main>


@endsection
