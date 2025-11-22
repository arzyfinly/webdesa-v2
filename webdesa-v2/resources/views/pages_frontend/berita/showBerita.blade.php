@extends('layouts_frontend.app_frontend')
@section('content')
    <div class="post_section clearfix">
        <div class="container">
            <div class="row">

                <div class="col-xs-12 col-sm-8 post_left pull-right">
                    <div class="post_left_section post_right_border">

                        <div class="post">
                            <div class="post_thumb">
                                <img src="{{ asset($newsDetail->image ?? 'img/news/rel_thumb.png') }}" alt="{{ $newsDetail->title }}">
                            </div><!--end post thumb-->
                            <div class="meta">
                                <span class="author">By: {{ $newsDetail->random }}</a></span>
                                <span class="date">Posted: {{$newsDetail->created_at->format('M d, Y') }}</a></span>
                            </div><!--end meta-->
                            <h1>{{ $newsDetail->title }}</h1>
                            <div class="post_desc">
                                <p>{{ $newsDetail->content }}</p>
                            </div><!--end post desc-->

                        </div><!--end post-->



                    </div><!--end post left section-->
                </div><!--end post_left-->

                <div class="col-xs-12 col-sm-4 post_right pull-left">
                    <div class="post_right_inner">

                        @include('layouts_frontend.component.leftnews')
                    </div><!--end post right inner-->
                </div><!--end post_right-->

            </div>
        </div>
    </div><!--end post section-->
@endsection
