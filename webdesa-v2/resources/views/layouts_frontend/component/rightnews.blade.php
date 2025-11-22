<div class="post_right_inner">
    <div class="related_post_sec">
      <div class="list_block">
        <h3>Berita Terbaru</h3>
        <ul>
          @foreach ($newsList->take(3) as $news)
          <li>
            <span class="rel_thumb">
                <img src="{{ asset($news->image ?? 'img/news/rel_thumb.png') }}" alt="{{ $news->title }}">


            </span><!--end rel_thumb-->
            <div class="rel_right">
              <a href="{{ url($menu->slug  . '/' . $news->slug) }}">
                <h4>{{ Str::limit($news->title, 100) }}</h4>
              </a>
              <span class="date">Posted: <a href="{{ url($menu->slug . '/' . $news->slug) }}">{{ $news->created_at->format('d F Y') }}</a></span>
            </div><!--end rel right-->
          </li>
          @endforeach
        </ul>
        <a href="/berita" class="more_post">Lihat Semua</a>
      </div>
    </div><!--end related_post_sec-->
  </div><!--end post right inner-->
