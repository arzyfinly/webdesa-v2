@php
    $items = $modulePositions->where('position', 'banner')->sortBy('order')->values(); // reset index
@endphp

<style>

    .carousel-inner .item img {
        animation: zoomInSlow 20s ease-in-out infinite;
    transform-origin: center center;
    will-change: transform;

}

@keyframes zoomInSlow {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05); /* zoom sedikit */
    }
    100% {
        transform: scale(1);
    }
}

</style>
{{-- <div class="container"> --}}
    <div class="banner carousel slide" id="recommended-item-carousel" data-ride="carousel">
        <div class="slides carousel-inner">
            @forelse ($items as $index => $item)
                <div class="item {{ $index == 0 ? 'active' : '' }}">
                    <img src="{{ asset($item->module->image ?? 'landing_page/img/home/slider/default.jpg') }}"  style="max-height: 750px; width: 100%; object-fit: cover;" alt="{{ $item->module->title ?? '' }}" />
                    <div class="banner_caption">
                        <div class="container">
                            <div class="row">
                                <div class="col-xs-12">
                                    <div class="fixed-caption">
                                        <h3>Pengaduan Masyarakat</h3>
                                        <p>Cari NIK, Apakah NIK Anda sudah terdaftar di database kami?</p>
                                        <div class="selectBox clearfix">
                                            <input type="text" class="form-control" id="nama" style="background: transparent; color:white;" placeholder="Contoh: 3123144415123456" data-has-listeners="true">
                                        </div>

                                        <button type="submit" class="btn btn-default commonBtn"><i class="fa fa-search"></i> Cari</button>
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="item active">
                    <img src="{{ asset('landing_page/img/home/slider/default.jpg') }}"  alt="Default Banner" />
                    <div class="banner_caption">
                        <div class="container">
                            <div class="row">
                                <div class="col-xs-12">
                                    <div class="caption_inner animated fadeInUp">
                                        <h1>Belum ada banner</h1>
                                        <p>Silakan tambahkan banner pada backend</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
            <img src="{{ asset('landing_page/img/home/slider/prev.png') }}">
        </a>
        <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next">
            <img src="{{ asset('landing_page/img/home/slider/next.png') }}">
        </a>
    </div>
{{-- </div> --}}



{{-- <div class="bannercontainer bannerV2">
    <div class="fullscreenbanner-container">
        <div class="fullscreenbanner">
            <ul>
                <li data-transition="slidehorizontal" data-slotamount="5" data-masterspeed="700" data-title="Slide 1">
                    <img src="{{ asset('landing_page/img/home/slider/course_banner_1.jpg') }}" alt="slidebg1"
                        data-bgfit="cover" data-bgposition="center center" data-bgrepeat="no-repeat">
                    <div class="slider-caption container">
                        <div class="tp-caption rs-caption-1 sft text-center" data-x="center" data-y="210"
                            data-speed="800" data-start="500" data-easing="Back.easeInOut" data-endspeed="300">
                            Sale Your Courses Online
                        </div>

                        <div class="tp-caption rs-caption-2 sft text-center" data-x="center" data-y="320"
                            data-speed="1000" data-start="1500" data-easing="Power4.easeOut" data-endspeed="300"
                            data-endeasing="Power1.easeIn" data-captionhidden="off">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat
                            sem aliquam lobortis. Mauris porta fermentum volutpat.
                        </div>
                        <div class="tp-caption rs-caption-3 sft text-center" data-x="center" data-y="400"
                            data-speed="800" data-start="2000" data-easing="Power4.easeOut" data-endspeed="300"
                            data-endeasing="Power1.easeIn" data-captionhidden="off">
                            <a href="#" class="btn primary-btn">Start Now</a>
                        </div>
                    </div>
                </li>
                <li data-transition="slidehorizontal" data-slotamount="5" data-masterspeed="700" data-title="Slide 1">
                    <img src="{{ asset('landing_page/img/home/slider/course_banner_2.jpg')}}" alt="slidebg2" data-bgfit="cover"
                        data-bgposition="center center" data-bgrepeat="no-repeat">
                    <div class="slider-caption container">
                        <div class="tp-caption rs-caption-1 sft" data-hoffset="0" data-y="210" data-speed="800"
                            data-start="500" data-easing="Back.easeInOut" data-endspeed="300">
                            Sale Your Courses Online
                        </div>

                        <div class="tp-caption rs-caption-2 sft" data-hoffset="0" data-y="320" data-speed="1000"
                            data-start="1500" data-easing="Power4.easeOut" data-endspeed="300"
                            data-endeasing="Power1.easeIn" data-captionhidden="off">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat
                            sem aliquam lobortis. Mauris porta fermentum volutpat.
                        </div>
                        <div class="tp-caption rs-caption-3 sft" data-hoffset="0" data-y="400" data-speed="800"
                            data-start="2000" data-easing="Power4.easeOut" data-endspeed="300"
                            data-endeasing="Power1.easeIn" data-captionhidden="off">
                            <a href="#" class="btn primary-btn">Start Now</a>
                        </div>
                    </div>
                </li>
                <li data-transition="slidehorizontal" data-slotamount="5" data-masterspeed="700" data-title="Slide 3">
                    <img src="{{ asset('landing_page/img/home/slider/course_banner_3.jpg')}}" alt="slidebg3" data-bgfit="cover"
                        data-bgposition="center center" data-bgrepeat="no-repeat">
                    <div class="slider-caption container">
                        <div class="tp-caption rs-caption-1 sft text-right" data-hoffset="-50" data-x="right"
                            data-y="210" data-speed="800" data-start="500" data-easing="Back.easeInOut"
                            data-endspeed="300">
                            Sale Your Courses Online
                        </div>

                        <div class="tp-caption rs-caption-2 sft text-right" data-hoffset="-50" data-x="right"
                            data-y="320" data-speed="1000" data-start="1500" data-easing="Power4.easeOut"
                            data-endspeed="300" data-endeasing="Power1.easeIn" data-captionhidden="off">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat
                            sem aliquam lobortis. Mauris porta fermentum volutpat.
                        </div>
                        <div class="tp-caption rs-caption-3 sft text-right" data-hoffset="-50" data-x="right"
                            data-y="400" data-speed="800" data-start="2000" data-easing="Power4.easeOut"
                            data-endspeed="300" data-endeasing="Power1.easeIn" data-captionhidden="off">
                            <a href="#" class="btn primary-btn">Start Now</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div> --}}
