@extends('layouts_frontend.app_frontend')

@php
    $data = App\Models\Module::with('type')->whereHas('type', fn($q) => $q->where('name', 'gallery'))->latest()->get();
@endphp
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
</style>

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Galerry Kami</h1>
            <p>Selamat datang di halaman Galerry kami. Temukan berbagai Gambar terkini di sini!</p>
        </div>
        <div class="custom_content clearfix">
            <div class="container">
                <div class="photo_gallery custom">
                    <ul class="gallery popup-gallery gallery-3col">
                        @foreach ($data as $item)
                            <li>
                                <a href="{{ asset($item->image) }}" title="{{ $item->title }}">
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}"
                                        style="max-width: 300px; max-height: 200px; object-fit: cover;" />
                                    <div class="overlay">
                                        <span class="zoom">
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
