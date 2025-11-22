@extends('layouts_frontend.app_frontend')
@section('content')

@php


function parseImageAndDescription($html)
{
    if (empty($html)) {
        return [
            'image' => '',
            'description' => '',
        ];
    }

    $dom = new \DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    libxml_clear_errors();

    $xpath = new \DOMXPath($dom);
    $firstImage = $xpath->query('//img')->item(0);

    $imageHtml = $firstImage ? $dom->saveHTML($firstImage) : '';

    // Hapus gambar pertama dari DOM agar tidak ikut di description
    if ($firstImage) {
        $firstImage->parentNode->removeChild($firstImage);
    }

    // Ambil seluruh isi <body> (selain gambar yang sudah dihapus)
    $body = $dom->getElementsByTagName('body')->item(0);
    $descriptionHtml = '';

    foreach ($body->childNodes as $node) {
        $descriptionHtml .= $dom->saveHTML($node);
    }

    return [
        'image' => $imageHtml,
        'description' => $descriptionHtml,
    ];
}



$posts = App\Models\Module::with('positions')
    ->whereHas('positions', function($query) {
        $query->where('position', 'rkp-desa');
    })
    ->orderBy('created_at', 'desc')
    ->get()
    ->map(function ($item) {

        $parsed = parseImageAndDescription($item->content);
        return [
            'title' => $item->title,
            'slug' => $item->slug,
            'image' => $parsed['image'],
            'description' => $parsed['description'],
            'created_at' => $item->created_at->format('F d, Y'),
            'author' => $item->random ?? 'Anonymous',
        ];
    });


@endphp

<div class="post_section clearfix">
    <div class="container">
        <div class="row">

            <div class="col-xs-12 col-sm-8 post_left">
                <div class="post_left_section post_left_border">
                    @if ($posts->isNotEmpty())
                    <h1 style="margin-bottom:50px;">{{ $posts->first()['title'] }}</h1>
                @else
                    <p>No posts found.</p>
                @endif
                    @foreach ($posts as $post)
                        <div class="post">
                            <div class="post_thumb">
                                {!! $post['image'] ?? '<img src="/path/to/default.jpg" alt="No Image">' !!}
                            </div><!--end post thumb-->

                            <div class="meta">
                                <span class="author">By: <a href="#">{{ $post['author'] }}</a></span>
                                <span class="category"> <a href="#">Artikel</a></span>
                                <span class="date">Posted: <a href="#">{{ $post['created_at'] }}</a></span>
                            </div><!--end meta-->

                            {{-- <h1><a href="{{ route('frontend.detail', $post['slug']) }}">{{ $post['title'] }}</a></h1> --}}

                            <div class="post_desc">
                                {!!$post['description'] !!}
                            </div><!--end post desc-->

                            <div class="post_bottom">
                                <ul>
                                    <li class="like">
                                        <a href="#">
                                            <img src="img/news/like_icon.png" alt="" />
                                            <span>12</span>
                                        </a>
                                    </li>
                                    <li class="share">
                                        <a href="#">
                                            <img src="img/news/share_icon.png" alt="" />
                                            <span>12</span>
                                        </a>
                                    </li>
                                    <li class="favorite">
                                        <a href="#">
                                            <img src="img/news/favorite_icon.png" alt="" />
                                            <span>12</span>
                                        </a>
                                    </li>
                                </ul>
                            </div><!--end post bottom-->
                        </div><!--end post-->
                    @endforeach

                    <ul class="pagination_section">
                        <li><a href="#">Older News</a></li>
                    </ul><!--end pagination section-->
                </div><!--end post left section-->

            </div><!--end post_left-->

            <div class="col-xs-12 col-sm-4 post_right">
                @include('layouts_frontend.component.rightnews')
            </div><!--end post_right-->

        </div>
    </div>
</div><!--end post section-->
@endsection
