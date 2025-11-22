@php
 $data = App\Models\Module::with('type')
    ->whereHas('type', fn($q) => $q->where('name', 'news'))
    ->inRandomOrder()  // Menambahkan ini untuk mengambil data secara acak
    ->take(4)
    ->get();

@endphp

<div class="related_post_sec single_post">
    <h3>Berita Terbaru</h3>
    <ul>
        @foreach ($data as $item)
            <li>
                <span class="rel_thumb">
                    <a href="{{ url($menu->slug . '/' . $item->slug) }}">
                        <img src="{{ $item->image }}" alt="{{ $item->title }}">
                    </a>
                </span><!--end rel_thumb-->
                <div class="rel_right">
                    <h4><a href="{{ url($menu->slug . '/' . $item->slug) }}">{{ $item->title }}</a></h4>
                    <div class="meta">
                        <span class="author">Posted in: <a href="#">Update</a></span>
                        <span class="date">on: {{ $item->created_at->format('M d, Y') }}</span>
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit($item->content, 100) }}...</p>
                </div><!--end rel right-->
            </li>
        @endforeach
    </ul>
</div><!--related_post_sec-->
