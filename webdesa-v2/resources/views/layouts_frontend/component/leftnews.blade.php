<div class="post_right_inner">
    <div class="related_post_sec">
      <div class="list_block">
        <h3>Berita Terbaru</h3>
        <ul>
          @foreach($newsList as $item)
          <li>
            <span class="rel_thumb">
              <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
            </span>
            <div class="rel_right">
           <a href="{{ url($menu->slug . '/' . $item->slug) }}">
                <h4>{{ Str::limit($item->title, 60) }}</h4>
              </a>
              <span class="date">Posted:
             <a href="{{ url($menu->slug . '/' . $item->slug) }}">
                  {{ $item->created_at->translatedFormat('d F Y') }}
                </a>
              </span>
            </div>
          </li>
          @endforeach
        </ul>
        <a href="{{ url('berita') }}" class="more_post">Lihat Semua</a>
      </div>
    </div>
  </div>
