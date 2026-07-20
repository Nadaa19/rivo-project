@extends('dashboard.layout.main')

@section('body')

       <main class="admin-content p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Products</h1>
                        <small class="text-muted">Static listing of products with mock actions.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-sliders me-1"></i> Filters
                        </button>
                        <a href="{{route('product.create')}}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Add Product
                        </a>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Product Name</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Sale</th>
                                        <th scope="col">Count</th>

                                        <th scope="col" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $key=>$value )

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                             @foreach ($value->image as $v)
                                                <img src="{{ asset('storage/' . $v->imgName) }}"
                                                    alt="Product Image"
                                                    class="rounded me-2"
                                                    style="width:44px;height:44px;object-fit:cover;">
                                                            @endforeach

                                                <div>
                                                    <div class="fw-semibold small"></div>
                                                    <small class="text-muted">{{$value->name}}</small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>{{$value->cat->name}}</td>

                                        <td>{{$value->price}}</td>
                                        <td>{{$value->sale}}</td>
                                        <td>{{$value->count}}</td>
                                        <td class="text-end d-flex justify-content-end">
                                            <a href="{{route('product.edit',$value->id)}}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                            <form action="{{route('product.destroy',$value->id)}}" method="POST">
                                                @csrf
                                                @method('delete')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>

                                            </form>
                                        </td>
                                    </tr>


                                    @endforeach


                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
        </main>
@endsection
