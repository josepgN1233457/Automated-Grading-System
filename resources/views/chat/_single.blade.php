<ul class="b-b-0">
    @foreach($getChat as $value)
        @if($value->sender_id == Auth::user()->id)
            <li class="clearfix">
                <div class="message-data text-right">
                    <span class="message-data-time">
                        {{ Carbon\Carbon::parse($value->created_date)->diffForHumans() }}
                    </span>
                    <img style="height:40px;" src="{{ $value->getSender->getProfileDirect() }}" alt="avatar">
                </div>
                <div class="message other-message float-right">
                    {!! $value->message !!}
                        @if(!empty($value->getFile()))
                            <a href="{{ $value->getFile() }}" download target="_blank">Attachment</a>
                        @endif

                </div>

            </li>
        @else
            <li class="clearfix">
                <div class="message-data">
                    <img style="height:40px;" src="{{ $value->getSender->getProfileDirect() }}" alt="avatar">
                    <span class="message-data-time">
                        {{ Carbon\Carbon::parse($value->created_date)->diffForHumans() }}
                    </span>
                </div>
                <div class="message other-message float-right">
                    {!! $value->message !!}
                        @if(!empty($value->getFile()))
                            <a href="{{ $value->getFile() }}" download target="_blank">Attachment</a>
                        @endif

                </div>

            </li>
        @endif
    @endforeach
</ul>

