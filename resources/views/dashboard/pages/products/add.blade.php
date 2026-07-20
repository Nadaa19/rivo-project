@extends('dashboard.layout.main')


@section('body')



                  <main class="admin-content p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h5 mb-1">Create New Product</h1>
                        <small class="text-muted">Static form to demonstrate how a user creation flow would look.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset (UI)
                        </button>
                    </div>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                        <form action="{{route('product.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">

                            <!-- name -->
                                <div class="col-md-6">
                                      @error('name')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror
                                    <label for="userName" class="form-label">Product Name</label>
                                    <input name="name" type="text" class="form-control" id="userName" placeholder="Product Name">
                                </div>

                                <!-- price  -->
                                <div class="col-md-6">

                                     @error('price')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror
                                    <label for="price" class="form-label">Product Price</label>
                                    <input name="price" type="number" class="form-control" id="price" placeholder="Product Price">
                                </div>



                                                                <!-- Sale  -->
                                <div class="col-md-6">

                                     @error('sale')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror
                                    <label for="Sale" class="form-label">Product Sale</label>
                                    <input name="sale" type="number" class="form-control" id="Sale" placeholder="Product Sale">
                                </div>



                                                                <!-- Count  -->
                                <div class="col-md-6">

                                     @error('count')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror
                                    <label for="Count" class="form-label">Product Count</label>
                                    <input name="count" type="number" class="form-control" id="Count" placeholder="Product Count">
                                </div>




                                <!-- cats  -->

                                <div class="col-md-4">
                                     @error('category')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror

                                    <label for="userRole" class="form-label">Category</label>
                                    <select name="cat_id" id="userRole" class="form-select">
                                        @foreach ($cats as $value )
                                        <option value="{{$value->id}}">{{$value->name}}</option>

                                        @endforeach



                                    </select>
                                </div>


                                <!-- image -->
                                <div class="col-md-4">
                                     @error('img')
                                      <p style="color: red">{{$message}}</p>
                                         @enderror
                                    <label for="image" class="form-label">Image (Images)</label>
                                    <input name="img[]" multiple type="file" class="form-control" id="image" >
                                </div>

                            </div>
                            <hr class="my-4">


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary">Cancel</button>
                                <button  class="btn btn-secondary">Save </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>

@endsection
