@extends('layouts.app')
@section('style')
  <!-- Content Wrapper. Contains page content -->

   <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
   <link href="{{ url('public/dist/css/chat.css') }}" rel="stylesheet" type="text/css">
   <link href="{{ url('public/emojionearea/emojionearea.min.css') }}" rel="stylesheet">

   @endsection
   @section('content')
  <div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>My Chat</h1>
            </div>
        </div>
    </div>
</section>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card chat-app">
            <div id="plist" class="people-list">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="getSearchUser" ><i class="fa fa-search"></i></span>
                    </div>
                    <input type="text" id="getSearch" class="form-control" placeholder="Search...">
                    <input type="hidden" id="getReceiverIDDynamic" value="{{ $receiver_id }}">
                </div>
                <ul class="list-unstyled chat-list mt-2 mb-0" id ="getSearchUserDynamic">
                    @include('chat._user')
                </ul>
            </div>
            <div class="chat" id ="getChatMessageAll">
                @if(!empty($getReceiver))
                    @include('chat._message')
                @else

                @endif

            </div>
        </div>
    </div>
</div>
</div>

@endsection

@section('script')

<script src="{{ url('public/emojionearea/emojionearea.min.js') }}"></script>
<script type="text/javascript">


$(".emojionearea").emojioneArea();

$('body').delegate('.getChatWindows', 'click', function(e) {
    e.preventDefault();
    var receiver_id = $(this).attr('id');

    $('#getReceiverIDDynamic').val(receiver_id);
    $('.getChatWindows').removeClass('active');
    $(this).addClass('active');

    $.ajax({
        type: "POST",
        url: "{{ url('get_chat_windows') }}",
        data: {
            'receiver_id': receiver_id,
            '_token': "{{ csrf_token() }}"
        },
        dataType: "json",
        success: function(data) {
            $('#ClearMessage' +receiver_id).hide();
            $("#getChatMessageAll").html(data.success);
            window.history.pushState("", "", "{{ url('chat?receiver_id=') }}" + data.receiver_id);
            scrollDown();
            $(".emojionearea").emojioneArea();
        },
        error: function(data) {
            // console.log(data);
        }
    });
});

$('body').delegate('#getSearchUser', 'click', function(e) {
    var search = $("#getSearch").val();
    var receiver_id = $('#getReceiverIDDynamic').val();

    $.ajax({
        type: "POST",
        url: "{{ url('get_chat_search_user') }}",
        data: {
            'search': search,
            'receiver_id': receiver_id,
            '_token': "{{ csrf_token() }}"
        },
        dataType: "json",
        success: function(data) {
            $("#getSearchUserDynamic").html(data.success);
        },
        error: function(data) {
            // console.log(data);
        }
    });
});


$('body').delegate('#submit_message', 'submit', function(e) {
    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ url('submit_message') }}",
        data: new FormData(this),
        processData: false,
        contentType: false,
        dataType: 'json',

        success: function(data) {
            $("#AppendMessage").append(data.success);
            $("#ClearMessage").val('');
            $("#file_name").val('');
            $("#getFileName").html('');
            $(".emojionearea-editor").html("");
            scrollDown();
        },

        error: function(data) {
        }
    });
});

function scrollDown() {
    $('.chat-history').animate({
        scrollTop: $('.chat-history').prop("scrollHeight")+3000
    }, 500);
}
$('body').delegate('#openFile', 'click', function(e) {
    $("#file_name").trigger('click');
});
$('body').delegate('#file_name', 'change', function(e) {
    var filename = this.files[0].name;
    $("#getFileName").html(filename);
});

scrollDown();
</script>

@endsection
