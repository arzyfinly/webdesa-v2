@extends('layouts_frontend.app_frontend')
@section('content')
    @php
        $image = $modulePositions->where('position', 'header')->sortBy('order');
        // dd($image);
        $contents = $modulePositions->where('position', 'content');
    @endphp
    <div class="single_banner">
        <div class="container">
            <div class="single_banner_inner">
                @foreach ($image as $img)
                    <img src="{{ asset($img->module->image) }}" alt="{{ $img->module->title }}">
                    <div class="single_caption">
                        <h1>{{ $img->module->title }}</h1>
                        <h2>{{ $img->module->content }}</h2>
                    </div><!--end single caption-->
                @endforeach
            </div>
        </div><!--end container-->
    </div>

    <div class="custom_content">
        <div class="container">
            <div class="row">

                <div class="col-xs-12 col-sm-8 col-md-8 custom_right">
                    <div class="single_content_left">
                        <div class="block_quate custom">
                            @foreach ($contents->where('order','1') as $content)
                                <p>{{ $content->module->content }}</p>
                            @endforeach
                        </div><!--end block_quate-->
                        @foreach ($contents->where('order','2') as $content)
                            <p>{{ $content->module->content }}</p>
                        @endforeach

                        @foreach ($contents->where('order','3') as $content)
                            <p>{{ $content->module->content }}</p>
                        @endforeach

                        {{-- <div class="admission_video">
                            <img src="img/admission/video_thumb.jpg"
                                data-video="https://www.youtube.com/embed/oOMcZoeEK0A?autoplay=1">
                        </div><!--end admission_video--> --}}

                        {{-- <div class="row custom">
                            <div class="col-xs-12 col-sm-6">
                                <div class="left_half">
                                    <h2>Welcome To COLÉGIO RELÚDIO</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                        incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute
                                        irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla
                                        pariatur. Excepteur sint occaecat cupidatat non </p>
                                </div>
                            </div><!-- col-sm-6 -->
                            <div class="col-xs-12 col-sm-6 pull-right">
                                <div class="right_half">
                                    <h2>Welcome To COLÉGIO RELÚDIO</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                        incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute
                                        irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla
                                        pariatur. Excepteur sint occaecat cupidatat non </p>
                                </div>
                            </div><!-- col-sm-6 -->
                        </div> <!-- row -->

                        <div class="admission-border"></div>

                        <div class="course-title">
                            <h2>Populer Courses</h2>
                        </div>

                        <div class="row resultPart clearfix">
                            <div class="col-xs-6 col-sm-4">
                                <div class="aboutImage">
                                    <a href="single-course-right-sidebar.html">
                                        <img src="img/home/learn/learn_1.jpg" alt="" class="img-responsive" />
                                        <div class="overlay">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur
                                                ante volutpat sem aliquam lobortis.</p>
                                        </div>
                                        <span class="captionLink">View Details<span></span></span>
                                    </a>
                                </div><!-- aboutImage -->
                            </div>

                            <div class="col-xs-6 col-sm-4">
                                <div class="aboutImage">
                                    <a href="single-course-right-sidebar.html">
                                        <img src="img/home/learn/learn_1.jpg" alt="" class="img-responsive" />
                                        <div class="overlay">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur
                                                ante volutpat sem aliquam lobortis.</p>
                                        </div>
                                        <span class="captionLink">View Details<span></span></span>
                                    </a>
                                </div><!-- aboutImage -->
                            </div>

                            <div class="col-xs-6 col-sm-4">
                                <div class="aboutImage">
                                    <a href="single-course-right-sidebar.html">
                                        <img src="img/home/learn/learn_1.jpg" alt="" class="img-responsive" />
                                        <div class="overlay">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur
                                                ante volutpat sem aliquam lobortis.</p>
                                        </div>
                                        <span class="captionLink">View Details<span></span></span>
                                    </a>
                                </div><!-- aboutImage -->
                            </div>
                        </div><!-- row --> --}}

                    </div><!--end single content left-->
                </div><!--custom_right-->

                <div class="col-xs-12 col-sm-4 custom_left">
                    @include('layouts_frontend.component.rightnews')
                    @include('layouts_frontend.component.right_event')
                </div>
            </div><!--end row-->
        </div><!--end container-->
    </div><!--end custom content-->
@endsection
