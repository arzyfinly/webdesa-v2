@extends('layouts_frontend.app_frontend')

@php
    $lines = explode("\n", trim($fasilitasDetail->content));
    $lokasi = $lines[0] ?? '';
    $iframeSrc = $lines[1] ?? null;
@endphp

@section('content')

<div class="single_banner">
    <div class="container">
        <div class="single_banner_inner">
            <img src="{{ asset($fasilitasDetail->image)}}" alt="" class="img-responsive" />
            <div class="single_caption">
                <h1 class="text-uppercase">{{ $fasilitasDetail->title }}</h1>
                <h2 class="text-muted">{{ $lokasi }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="custom_content">
    <div class="container">
        <div class="row">

            <div class="col-xs-12 col-sm-12 custom_right">
                <div class="panel panel-default">
                    <div class="panel-body">

                        {{-- Alamat --}}
                        @if(!empty($lokasi))
                            <div class="form-group">
                                <label class="control-label">Alamat Lokasi:</label>
                                <p class="lead">{{ $lokasi }}</p>
                            </div>
                        @endif

                        {{-- Google Maps Embed --}}
                        @if(!empty($iframeSrc))
                            <div class="form-group">
                                <label class="control-label">Lokasi pada Peta:</label>
                                <div class="embed-responsive embed-responsive-16by9">
                                    <iframe class="embed-responsive-item"
                                            src="{{ $iframeSrc }}"
                                            frameborder="0"
                                            style="border:0;"
                                            allowfullscreen
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                        @endif

                        {{-- Deskripsi atau informasi tambahan --}}
                        <div class="form-group">
                            {{-- <label class="control-label">Deskripsi:</label>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p> --}}
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-xs-12 col-sm-4 custom_left">
                {{-- Sidebar tetap sesuai struktur sebelumnya --}}
            </div>

        </div>
    </div>
</div>

@endsection
