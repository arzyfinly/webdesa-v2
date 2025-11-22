<style>
    .header-align {
        display: flex;
        align-items: center;
    }

    .bb-fixed-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        /* Pastikan navbar selalu memenuhi lebar layar */
        z-index: 9999;
        max-width: 1140px;
        /* Atur lebar maksimal sesuai dengan desain Anda */
        margin: 0 auto;
        /* Pastikan navbar tetap terpusat */
    }

    .bb-fixed-spacer {
        height: auto;

    }



    @keyframes alert-anim-ultrafast {
        0% {
            transform: scale(1) rotate(0deg);
        }

        3% {
            transform: scale(1.3) rotate(15deg);
        }

        6% {
            transform: scale(1.3) rotate(-15deg);
        }

        9% {
            transform: scale(1.2) rotate(10deg);
        }

        12% {
            transform: scale(1.1) rotate(-5deg);
        }

        15% {
            transform: scale(1) rotate(0deg);
        }

        100% {
            transform: scale(1) rotate(0deg);
        }

        /* diam sisanya */
    }

    .horn-alert {
        animation: alert-anim-ultrafast 5s infinite ease-in-out;
        display: inline-block;
    }

    .read-more {
        color: #ffffff;
        font-weight: 500;
    }
</style>
@php
$hotNews = App\Models\Module::with('type')
    ->whereHas('type', fn($q) => $q->where('name', 'news'))
    ->inRandomOrder()
    ->take(10)
    ->get(['title', 'slug'])
    ->map(function ($item) {
        $words = str_word_count(strip_tags($item->title), 1);
        $truncated = implode(' ', array_slice($words, 0, 7)); // ambil 7 kata awal
        if (count($words) > 10) {
            $truncated .= '… <span class="read-more">Baca Selengkapnya</span>';
        }

        return [
            'title' => $truncated,
            'slug' => $item->slug,
        ];
    })
    ->toArray();

@endphp
<div class="container">


    <header class="header-wrapper">
        <div class="topbar clearfix">
            <div class="container">
                <ul class="topbar-left">
                    <li class="tanggal-hari-sekarang"></li>
                    <li class="breaking-news">
                        <i class="fa fa-bullhorn horn-alert"></i> Berita Hangat :
                        <a href="" id="hot-news-link" target="_blank"></a>
                    </li>
                    <li class="email-id hidden-xs hidden-sm">
                        <a href=""></a>
                    </li>
                </ul>
                <ul class="topbar-right">
                    <li class="hidden-xs"><a href="#"><i class="fa fa-x-twitter"></i></a></li>
                    <li class="hidden-xs"><a href="{{ url('/login') }} "><i class="fa fa-user"></i></a></li>
                    <li class="hidden-xs"><a href="#"><i class="fa fa-user"></i></a></li>


                </ul>
            </div>
        </div>
        <div class="header clearfix">

            <div class="container-fluid">
                <div class="container">
                    <div class="row header-align" style="padding: 10px 0;">
                        <div class="col-xs-4">
                            <div class="navbar-header">
                                <img src="https://unibamadura.ac.id/page/images/logo_unibamadura.png" class="img-responsive"
                                    alt="Logo Uniba">
                            </div>
                        </div>
                        <div class="col-xs-8">
                            <div class="navbar-banner">
                                <img src="{{ asset('logo/WEB-BANNER.png') }}" class="img-responsive" alt="Banner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="navbar navbar-main navbar-default" style="background-color: #f6f7f9;">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="header_inner">

                                <!-- Brand and toggle get grouped for better mobile display -->
                                <div class="navbar-header">
                                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                        data-target="#main-nav" aria-expanded="false">
                                        <span class="sr-only">Toggle navigation</span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                    {{-- <a class="navbar-brand logo clearfix" href="index.html">
                                        <img src="{{ asset('logo/Logo.png') }}" alt="Logo" style="max-height: 70px; width: auto;" class="img-responsive" />
                                    </a> --}}

                                </div>
                                @php
                                    $menus = App\Models\MenuLandingPage::whereNull('parent_id')
                                        ->with([
                                            'children' => function ($q) {
                                                $q->where('active', true)->orderBy('order');
                                            },
                                        ])
                                        ->where('active', true)
                                        ->orderBy('order')
                                        ->get();

                                    // dd($menus->toArray(),App\Models\MenuLandingPage::all());

                                @endphp
                                <!-- Collect the nav links, forms, and other content for toggling -->
                                <div class="collapse navbar-collapse" id="main-nav">
                                    <ul class="nav navbar-nav navbar-right">
                                        @foreach ($menus as $menu)
                                            @if ($menu->children->count())
                                                <li class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                                                        role="button" aria-haspopup="true" aria-expanded="false">
                                                        {{ $menu->name }}
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        @foreach ($menu->children as $child)
                                                            <li><a
                                                                    href="{{ url($child->slug) }}">{{ $child->name }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @else
                                                <li><a href="{{ url($menu->slug) }}">{{ $menu->name }}</a></li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div><!-- navbar-collapse -->

                            </div>
                        </div>
                    </div>
                </div><!-- /.container -->
            </nav><!-- navbar -->
        </div>
    </header>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
  const newsItems = @json($hotNews);
const menuSlug = @json($menuSlug);

let currentIndex = 0;

function showNextNews() {
    const linkEl = document.getElementById("hot-news-link");
    if (!newsItems.length) return;

    const news = newsItems[currentIndex];
    linkEl.innerHTML = news.title;
    linkEl.href = `/${menuSlug}/${news.slug}`;

    currentIndex = (currentIndex + 1) % newsItems.length;
}

document.addEventListener("DOMContentLoaded", function () {
    showNextNews();
    setInterval(showNextNews, 5000);
});

</script>



<script>
    // Animasi horn-icon setiap 5 detik
    setInterval(function() {
        const icon = document.getElementById('horn-icon');
        icon.classList.remove('shake-once');
        void icon.offsetWidth;
        icon.classList.add('shake-once');
    }, 5000);

    document.addEventListener('DOMContentLoaded', function() {
        showNextNews();
        setInterval(showNextNews, 5000);
    });

    $(function() {
        const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanIndo = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const today = new Date();
        const hari = hariIndo[today.getDay()];
        const tgl = String(today.getDate()).padStart(2, '0');
        const bln = bulanIndo[today.getMonth()];
        const thn = today.getFullYear();

        const tanggalLengkap = `${hari}, ${tgl} ${bln} ${thn}`;

        $('.tanggal-hari-sekarang').html('<i class="fa fa-calendar"></i> ' + tanggalLengkap);

    });
</script>
