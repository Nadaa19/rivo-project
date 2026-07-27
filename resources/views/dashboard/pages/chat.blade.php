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
                  <a href="{{route('chat.details', $value->email)}}" class="btn  rivo-message-item__time">View</a>
                </div>
                <div class="rivo-message-item__preview">{{$value->email}}</div>
            </div>


            @endforeach
          </div>

          <!-- Message Detail / Chat -->
          <div class="rivo-message-detail">
            <div class="rivo-message-detail__header">
              <img src="https://i.pravatar.cc/150?u=james" alt="" width="44" height="44" class="rounded-circle">
              <div>
                <strong>{{$messages_details[0]['name']}}</strong>
                <div class="small text-muted">{{$messages_details[0]['email']}}</div>
              </div>
              <div class="ms-auto d-flex gap-2">
                <button class="rivo-action-btn"><i class="bi bi-telephone"></i></button>
                <button class="rivo-action-btn"><i class="bi bi-three-dots-vertical"></i></button>
              </div>
            </div>
            <div class="rivo-message-detail__body">
                   @foreach($messages_details as $message)

        <div class="rivo-chat-bubble incoming">
            {{ $message->message }}
        </div>

    @endforeach


            </div>
            <div class="rivo-message-detail__footer">
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Type your message...">
                <button class="btn btn-rivo-primary" type="button"><i class="bi bi-send"></i></button>
              </div>
            </div>
          </div>
        </div>
      </main>




@endsection
