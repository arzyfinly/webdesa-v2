@extends('layouts_frontend.app_frontend')
@section('content')
    @include('layouts_frontend.banner')
    @php
        $sambutan = $modulePositions->where('position', 'sambutan')->first(); // reset index
        $videoProfile = $modulePositions->where('position', 'videoProfile')->first();
        $data = parseContent($videoProfile->module->content);
        // dd($data);
        function parseContent($html)
        {
            $doc = new \DOMDocument();
            libxml_use_internal_errors(true); // Untuk hindari warning HTML5
            $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

            $iframe = null;
            $description = '';

            // Ambil iframe
            $iframes = $doc->getElementsByTagName('iframe');
            if ($iframes->length > 0) {
                $iframe = $doc->saveHTML($iframes->item(0));
            }

            // Hapus iframe dari DOM untuk ambil deskripsi tanpa iframe
            if ($iframe) {
                $iframes->item(0)->parentNode->removeChild($iframes->item(0));
            }

            // Ambil teks/deskripsi sisanya
            $body = $doc->getElementsByTagName('body')->item(0);
            $description = '';
            foreach ($body->childNodes as $child) {
                $description .= $doc->saveHTML($child);
            }

            return [
                'iframe' => $iframe,
                'description' => trim($description),
            ];
        }

        // dd($sambutan);


    @endphp
<div class="about-section clearfix" style="margin-top: 40px;">
    <div class="container" style="background-color: #f1f5ff; padding: 30px; border-radius: 10px;">
      <div class="row">
        <!-- FOTO CAMAT -->
        <div class="col-sm-4 text-center">
          <div class="profile-photo-wrapper" style="border: 5px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; display: inline-block;">
            <img src="{{ asset($sambutan->module->image ?? 'landing_page/img/default-profile.png') }}" alt="Camat" class="img-responsive" style="max-height: 300px; width: 100%; object-fit: cover;">
          </div>
        </div>

        <!-- KONTEN TEKS -->
        <div class="col-sm-8">
          <!-- Tabs -->
          <!-- Isi Tab -->
          <div class="tab-content">
            <div class="tab-pane fade in active" id="sambutan">
              <div style="position: relative; padding-left: 25px;">
                <div style="font-size: 28px; color: #0060b1; position: absolute; top: -10px; left: 0;">❝</div>
                <p style="text-align: justify; font-size: 16px; font-weight: 500; line-height: 1.6;">
                  {!! $sambutan->module->content !!}
                </p>
                <hr style="border-top: 1px solid #0060b1; margin: 15px 0;">
                <div>
                  <div style="color: #0060b1; font-weight: bold;">{{ $sambutan->module->title}}</div>
                  <div style="font-weight: bold;">{{ $sambutan->module->random}}</div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="maklumat">
              <p style="text-align: justify;">
                Dengan ini, kami menyatakan janji dan kesanggupan untuk melaksanakan pelayanan sesuai dengan standar pelayanan,
                memberikan pelayanan sesuai dengan kewajiban dan akan melakukan perbaikan secara terus-menerus,
                kesediaan untuk menerima sanksi, dan/atau memberikan kompensasi apabila pelayanan yang diberikan tidak sesuai standar.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


    <!-- testimonial-section -->
    {{-- @include('layouts_frontend.component.about_area') --}}
    <div class="mainContent clearfix">
        <div class="container">
            <div class="row clearfix">

                <div class="col-sm-8 col-xs-12">
                    <div class="videoNine clearfix">

                        <div class="videoArea clearfix">
                            <h3>Tentang Desa</h3>
                            <div class="row">
                                <div class="col-lg-8 col-md-7 col-xs-12 videoLeft">
                                    {!! $data['iframe'] !!}
                                </div>
                                <div class="col-lg-4 col-md-5 col-xs-12 videoRight">
                                    {!! $data['description'] !!}
                                </div>
                            </div>
                        </div>


                        @include('layouts_frontend.component.recent_news')

                    </div><!--videoNine-->
                </div><!-- col-sm-8 col-xs-12 -->

                <div class="col-sm-4 col-xs-12">

                    <!-- formArea -->
                    @include('layouts_frontend.component.right_event')
                    @include('layouts_frontend.component.work_hour')


                </div><!-- col-sm-4 col-xs-12 -->

            </div><!-- row clearfix -->
        </div><!-- container -->
    </div>
    <!-- mainContent -->
    {{-- <div class="container"> --}}
        <div class="count clearfix wow fadeIn paralax" data-wow-delay="100ms"
            style="background-image: url({{ asset('landing_page/img/home/paralax/paralax03.jpg') }});">
            <div class="container">
                <div class="row">
                    <div class="col-xs-6 col-sm-3">
                        <div class="text-center">
                            <div class="icon"><i class="fa fa-group"></i></div>
                            <div class="counter">
                                <span class="timer">8298</span>
                            </div>
                            <div class="seperator-small"></div>
                            <p>Students</p>
                        </div>
                    </div><!-- col-sm-3 -->
                    <div class="col-xs-6 col-sm-3">
                        <div class="text-center">
                            <div class="icon"><i class="fa fa-book"></i></div>
                            <div class="counter">
                                <span class="timer">142</span>
                            </div>
                            <div class="seperator-small"></div>
                            <p>Courses</p>
                        </div>
                    </div><!-- col-sm-3 -->
                    <div class="col-xs-6 col-sm-3">
                        <div class="text-center">
                            <div class="icon"><i class="fa fa-male"></i></div>
                            <div class="counter">
                                <span class="timer">1047</span>
                            </div>
                            <div class="seperator-small"></div>
                            <p>Stuffs</p>
                        </div>
                    </div><!-- col-sm-3 -->
                    <div class="col-xs-6 col-sm-3">
                        <div class="text-center">
                            <div class="icon"><i class="fa fa-map-marker"></i></div>
                            <div class="counter">
                                <span class="timer">10</span>
                            </div>
                            <div class="seperator-small"></div>
                            <p>Locations</p>
                        </div>
                    </div><!-- col-sm-3 -->
                </div><!-- row -->
                <div class="paralax-text text-center">
                    <h2>Do you like this template?</h2>
                    <p>nec congue consequat risus, nec volutpat enim tempus id. Proin et sapien eget diam ullamcorper
                        consectetur. Sed blandit imperdiet mauris. Mauris eleifend faucib</p>
                    <p>ipsum quis varius. Quisque pharetra leo erat, non eleifend nibh interdum quis.</p>
                    <a href="buying-steps.html" class="btn btn-default commonBtn">Buy now</a>
                </div><!-- row -->
            </div><!-- container -->
        </div><!-- count -->
    {{-- </div> --}}



    <div class="brandSection clearfix">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="owl-carousel partnersLogoSlider">
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand1.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand2.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand3.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand4.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand5.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand1.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand2.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand3.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand4.png') }}" /></a>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="partnersLogo clearfix">
                                <a href="#"><img src="{{ asset('landing_page/img/home/brand5.png') }}" /></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Brand-section -->
@endsection
