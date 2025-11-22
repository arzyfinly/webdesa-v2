@extends('layouts_frontend.app_frontend')

@php
    $data = App\Models\Module::with('type')->whereHas('type', fn($q) => $q->where('name', 'event'))->latest()->get();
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
            <h1>Agenda Kami</h1>
            <p>Selamat datang di halaman Agenda kami. Temukan berbagai Agenda terkini di sini!</p>
        </div>
        <div class="mainContent clearfix">
            <div class="container">
                <div class="upcoming_events event-col">
                    <div class="row clearfix">
                        @foreach ($data as $item)
                            @php
                                $date = \Carbon\Carbon::parse($item->date ?? $item->created_at); // fallback jika tidak ada 'date'
                            @endphp
                            <div class="col-xs-6 col-sm-4">
                                <div class="related_post_sec single_post">
                                    <span class="date-wrapper">
                                        <span class="date">
                                            <span>{{ $date->format('d') }}</span>{{ $date->format('F') }}
                                        </span>
                                    </span>
                                    <div class="rel_right">
                                        <h4> <a
                                                href="{{ url($menu->slug . '/' . $item->slug) }}">{{ Str::limit($item->title, 70) }}</a>
                                        </h4>
                                        <div class="meta">
                                            <span class="place"><i class="fa fa-map-marker"></i>
                                                {{ $item->random ?? 'Main Campus' }}</span>
                                            <span class="event-time"><i class="fa fa-clock-o"></i>
                                                {{ $item->time ?? 'TBA' }}</span>
                                        </div>
                                        <p>{{ Str::limit(strip_tags($item->content), 120) }}</p>
                                        <a href="{{ url($menu->slug . '/' . $item->slug) }}"
                                            class="btn btn-default commonBtn">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div><!-- row -->
                </div><!-- upcoming_events -->
            </div><!-- container -->
        </div><!-- mainContent -->
    </div>
@endsection
