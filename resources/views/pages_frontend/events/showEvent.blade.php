@extends('layouts_frontend.app_frontend')

@section('content')
<div class="post_section">
    <div class="container">
        <div class="row clearfix">
            <div class="col-xs-12 col-sm-8 post_left">
                <div class="upcoming_events event-col">
                    <div class="related_post_sec single_post">
                        <span class="date-wrapper">
                            <span class="date">
                                <span>{{ \Carbon\Carbon::parse($eventDetail->date)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($eventDetail->date)->format('F') }}
                            </span>
                        </span>
                        <div class="rel_right">
                            <div class="single_post single-event">
                                <h1>{{ $eventDetail->title }}</h1>
                                <div class="meta">
                                    <span class="place">
                                        <i class="fa fa-map-marker"></i>
                                        {{ $eventDetail->random ?? 'Lokasi belum ditentukan' }}
                                    </span>
                                    <span class="event-time">
                                        <i class="fa fa-clock-o"></i>
                                        {{ \Carbon\Carbon::parse($eventDetail->time)->format('H:i') ?? 'Waktu belum ditentukan' }}
                                    </span>
                                </div>
                                <div class="post_desc">
                                    {!! $eventDetail->content !!}
                                </div>

                                <div class="post_bottom">
                                    <ul>
                                        <li class="like">
                                            <a href="#"><img src="{{ asset('img/news/like_icon.png') }}" alt="" />
                                                <span>12</span>
                                            </a>
                                        </li>
                                        <li class="share">
                                            <a href="#"><img src="{{ asset('img/news/share_icon.png') }}" alt="" />
                                                <span>12</span>
                                            </a>
                                        </li>
                                        <li class="favorite">
                                            <a href="#"><img src="{{ asset('img/news/favorite_icon.png') }}" alt="" />
                                                <span>12</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div> <!-- end single_post -->
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar kanan bisa tetap seperti versi kamu --}}
            <div class="col-xs-12 col-sm-4 post_right">
                @include('layouts_frontend.component.right_event') {{-- Buat komponen jika ingin dinamis --}}
            </div>
        </div>
    </div>
</div>
@endsection
