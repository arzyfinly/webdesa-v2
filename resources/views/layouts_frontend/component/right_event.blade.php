<div class="list_block related_post_sec">
    <div class="upcoming_events">
        <h3>Acara Mendatang</h3>
        <ul>
            @forelse ($eventsList as $event)
                <li class="related_post_sec single_post">
                    <span class="date-wrapper">
                        @php
                            $eventDate = \Carbon\Carbon::parse($event->date);
                        @endphp
                        <span class="date">
                            <span>{{ $eventDate->format('d') }}</span>{{ $eventDate->format('F') }}
                        </span>
                    </span>
                    <div class="rel_right">
                        <h4>
                            <a href="{{ url($menu->slug  . '/' . $event->slug) }}">
                                {{ Str::limit($event->title, 50) }}
                            </a>
                        </h4>
                        <div class="meta">
                            <span class="place">
                                <i class="fa fa-map-marker"></i>
                                {{ $event->random ?? 'Lokasi tidak tersedia' }}
                            </span>
                            <span class="event-time">
                                <i class="fa fa-clock-o"></i>
                                {{ \Carbon\Carbon::parse($event->time)->format('H.i') }} WIB
                            </span>
                        </div>
                    </div>
                </li>
            @empty
                <li>
                    <p class="text-muted">Belum ada acara mendatang.</p>
                </li>
            @endforelse
        </ul>

        @if ($eventsList->isNotEmpty())
            <a href="{{ url('/events') }}" class="more_post">More</a>
        @endif
    </div>

</div>

<div class="list_block">
    <div class="newsletter">
        <h3>Aduan Masyarakat</h3>
        <form action="#" method="post">
            <div class="form-group">
              <input type="text" class="form-control" id="nama" placeholder="Nama">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" id="alamat" placeholder="Alamat">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" id="saran" placeholder="Saran">
            </div>
            <button type="submit" class="btn btn-default btn-block commonBtn">Kirim Aduan</button>
          </form>
        </div>
</div><!-- formArea -->
