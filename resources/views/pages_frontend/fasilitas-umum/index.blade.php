@extends('layouts_frontend.app_frontend')
@php
    $fasilitas = $modulePositions->where('position', 'card')->sortBy('order');
@endphp

@section('content')
    <style>
        .custom-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
            transition: transform 0.4s ease;
        }

        .custom-card:hover img {
            transform: scale(1.05);
        }

        .custom-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            background-color: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .custom-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .custom-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }

        .custom-card-body {
            padding: 15px;
            flex-grow: 1;
        }

        .custom-card-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .custom-card-text {
            font-size: 13px;
            color: #666;
        }

        .btn-rounded {
            border-radius: 50px;
        }
    </style>

    <div class="main-content">
        <div class="container">

            <!-- POPULAR COURSE -->
            <div class="popularCourse padding clearfix">
                <div class="section-title text-center" style="margin-bottom: 30px;">
                    <h2 class="fw-bold">Fasilitas Kami</h2>
                    <p class="text-muted">Berikut beberapa fasilitas unggulan yang kami sediakan</p>
                </div>

                <div class="row">
                    @foreach ($fasilitas as $item)
                        <div class="col-sm-6 col-md-4">
                            <div class="custom-card">
                                <img src="{{ $item->module->image }}" alt="{{ $item->module->title }}">
                                <div class="custom-card-body">
                                    <div class="custom-card-title">
                                        <a href="{{ url($menu->slug . '/' . $item->module->slug) }}" class="text-dark"
                                            style="text-decoration: none;">
                                            {{ $item->module->title }}
                                        </a>
                                    </div>
                                    <p class="custom-card-text">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->module->content), 120) }}
                                    </p>
                                </div>
                                <div class="text-center" style="padding: 0 15px 15px;">
                                    <a href="{{ url($menu->slug . '/' . $item->module->slug) }}"
                                        class="btn btn-primary btn-sm btn-block btn-rounded">
                                        <i class="glyphicon glyphicon-arrow-right"></i> Lihat Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
@endsection
