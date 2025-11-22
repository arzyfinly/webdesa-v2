@php
    $section = $modulePositions->where('position', 'header')->sortBy('order');
@endphp

<div class="aboutArea" style="background-color: #f5f5f5; padding: 60px 0;">
    <div class="container">
        <div class="row clearfix">
            <div class="col-xs-12 text-center mb-5">
                <div class="aboutTitle">
                    <h2 style="font-weight: 600; color: #343a40; font-size: 36px;">Aperatur Desa</h2>
                </div><!-- aboutTitle -->
            </div><!-- col-xs-12 -->
        </div><!-- row clearfix -->

        <div class="row">
            @forelse ($section as $val)
                <div class="col-xs-12 col-sm-6 col-md-3 mb-4">
                    <div class="aboutImage" style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); background-color: #fff;">
                        <a href="#">
                            <img src="{{ asset($val->module->image) }}" alt="{{ $val->module->title }}" class="img-responsive" style="border-radius: 12px; transition: transform 0.3s ease; width: 100%; height: 250px; object-fit: cover;"/>

                            <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); border-radius: 12px; opacity: 0; transition: opacity 0.3s ease;">
                                <div style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); width: 90%; text-align: center;">
                                    <h5 style="color: #fff; font-weight: bold;">{{ $val->module->title }}</h5>
                                    <p style="color: #fff; font-size: 14px;">{{ \Illuminate\Support\Str::limit($val->module->content, 50) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div><!-- col-xs-12 col-sm-6 col-md-3 -->

            @empty
                <div class="text-center col-xs-12">
                    <p style="color: #999;">Tidak ada data yang tersedia.</p>
                </div>
            @endforelse
        </div><!-- row -->
    </div><!-- container -->
</div><!-- aboutArea -->

<!-- Add CSS for Hover Effect -->
<style>
    .aboutImage:hover .overlay {
        opacity: 1;
    }

    .aboutImage:hover img {
        transform: scale(1.05);
    }
</style>
