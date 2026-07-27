
@extends('dashboard.layout.main')

@section('body')


    <main class="rivo-content">
        <div class="rivo-page-header">
          <h1>Messages</h1>
          <div class="rivo-breadcrumb"><a href="index.html">Dashboard</a> / Messages</div>
        </div>

        <div class="rivo-messages-layout">
          <!-- Message List -->
          <div class="rivo-message-list">
            <div class="rivo-message-list__search">
              <div class="rivo-search-inline w-100" style="max-width:100%;">
                <i class="bi bi-search"></i>
                <input type="search" placeholder="Search messages...">
              </div>
            </div>

            @foreach ($messages as $value )


            <div class="rivo-message-item__content p-4">
                <div class="rivo-message-item__header">
                  <span class="rivo-message-item__name">{{$value->name}}</span>
                  <a href="{{route('chat.details' , $value->email)}}" class="btn btn-primary rivo-message-item__time">View</a>
                </div>
                <div class="rivo-message-item__preview">{{$value->email}}</div>
            </div>


            @endforeach
          </div>

          <!-- Message Detail / Chat -->

        </div>
      </main>



@endsection
