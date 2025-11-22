@extends('layouts_frontend.app_frontend')

@php
    $data = App\Models\Module::with('type')->whereHas('type', fn($q) => $q->where('name', 'news'))->latest()// ->take(5)
    ->get();

    $featured = $data->first();
    $smallNews = $data->skip(1);

@endphp

@section('content')
    <style>
        .page-header {
            text-align: center;
            padding: 40px 0;
            background-color: #f8f9fa;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #333;
        }

        .featured-news,
        .small-news {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .featured-news img,
        .small-news img {
            width: 100%;
            object-fit: cover;
            transition: transform 0.6s ease, filter 0.6s ease;
            filter: grayscale(30%);
            border-radius: 10px;
        }

        .featured-news:hover img,
        .small-news:hover img {
            transform: scale(1.08);
            filter: grayscale(0%);
        }

        .featured-news img {
            height: 480px;
        }

        .small-news img {
            height: 150px;
        }

        .overlay-featured,
        .overlay-small {
            position: absolute;
            bottom: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
            color: white;
            padding: 20px;
            width: 100%;
            transition: opacity 0.3s ease;
            border-radius: 0 0 10px 10px;
        }

        .overlay-small {
            padding: 10px;
            font-size: 12px;
        }

        .overlay-small p {
            font-size: 14px;
            margin: 0;
        }

        .text-ellipsis {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .container {
            padding: 20px;

        }

        .carousel-caption {

            text-align: left;
            position: absolute;
            bottom: 10px;
            left: 20px;
            /* text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); */
            /* background-color: rgba(0, 0, 0, 0.5); */
            padding: 5px 10px;
            border-radius: 5px;

        }

        .carousel-inner>.item>a {
            display: block;
            border-radius: 10px;
            overflow: hidden;
        }

        .carousel .item::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            /* bisa diubah sesuai kebutuhan */
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            z-index: 1;
            border-radius: 0 0 10px 10px;
        }

        #featured-news-carousel .carousel-inner img {
            height: 480px;
            width: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .carousel-control {
            opacity: 0;
            transition: opacity 0.3s ease;
            box-shadow: none;
            border-radius: 10px;
            /* Menghilangkan shadow pada arrow */
        }

        /* .carousel:hover .carousel-control {
                opacity: 1;
            } */

        @media (max-width: 768px) {
            .featured-news img {
                height: 400px;
            }
        }
    </style>

    <div class="container">
        <div class="page-header">
            <h1>Berita Terbaru</h1>
            <p>Selamat datang di halaman berita kami. Temukan berbagai informasi terkini di sini!</p>
        </div>

        <div class="row">
            {{-- Featured News Carousel --}}
            @if ($featured)
                <div class="col-md-8">
                    <div id="featured-news-carousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            {{-- First Featured News --}}
                            <div class="item active">
                                <a href="{{ url($menu->slug . '/' . $featured->slug) }}">
                                    <img src="{{ $featured->image }}" alt="{{ $featured->title }}">
                                    <div class="carousel-caption">
                                        <small><i class="glyphicon glyphicon-calendar"></i>
                                            {{ $featured->created_at->format('M d, Y') }}</small>
                                        <h3 style="color: white">{{ $featured->title }}</h3>
                                    </div>
                                </a>
                            </div>

                            {{-- Additional Featured News --}}
                            @foreach ($smallNews->take(8) as $item)
                                <div class="item">
                                    <a href="{{ url($menu->slug . '/' . $item->slug) }}">
                                        <img src="{{ $item->image }}" alt="{{ $item->title }}">
                                        <div class="carousel-caption">
                                            <small><i class="glyphicon glyphicon-calendar"></i>
                                                {{ $item->created_at->format('M d, Y') }}</small>
                                            <h3 style="color: white">{{ $item->title }}</h3> <!-- ✅ Ini yang benar -->
                                        </div>
                                    </a>
                                </div>
                            @endforeach

                        </div>

                        {{-- Carousel Controls --}}
                        <a class="left carousel-control" href="#featured-news-carousel" role="button" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="right carousel-control" href="#featured-news-carousel" role="button" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 4 Small News --}}
            <div class="col-md-4">
                <div class="row">
                    @foreach ($smallNews as $item)
                        <div class="col-xs-6" style="padding: 5px;">
                            <div class="small-news">
                                <a href="{{ url($menu->slug . '/' . $item->slug) }}">
                                    <img src="{{ $item->image }}" alt="{{ $item->title }}" class="img-responsive">
                                    <div class="overlay-small">
                                        <small><i class="glyphicon glyphicon-calendar"></i>
                                            {{ $item->created_at->format('M d, Y') }}</small>
                                        <p class="text-ellipsis">{{ \Illuminate\Support\Str::limit($item->title, 50) }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


        </div>
    </div>
@endsection
