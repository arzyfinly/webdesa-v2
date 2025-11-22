@extends('layouts_frontend.app_frontend')
@section('content')
@php
$carouselItems = $modulePositions->where('position', 'right')->sortBy('order');
$textModules = $modulePositions->where('position', 'left')->sortBy('order');
@endphp

<div class="content_top clearfix">
 <div class="container">
     <div class="row">
         {{-- Konten Kiri --}}
         <div class="col-sm-6">
             <div class="content_left features">
                 @if ($textModules->isEmpty())
                     <p class="text-muted">Belum ada informasi visi atau misi yang ditampilkan.</p>
                 @else
                     @foreach ($textModules as $item)
                         @if ($item->module)
                             <h2 style="margin-bottom: 20px;">{{ $item->module->title }}</h2>

                             @if (strtolower($item->module->title) === 'misi')
                                 @php
                                     $listItems = explode("\n", $item->module->content);
                                 @endphp
                                 <ul>
                                     @foreach ($listItems as $li)
                                         <li><i class="fa fa-check-circle-o"></i> {{ trim($li) }}</li>
                                     @endforeach
                                 </ul>
                             @else
                                 <p>{!! nl2br(e($item->module->content)) !!}</p>
                             @endif
                         @endif
                     @endforeach
                 @endif
             </div>
         </div>

         {{-- Konten Kanan --}}
         <div class="col-xs-12 col-sm-6">
             <div class="content_right">
                 <div class="banner" id="about_banner">
                     @if ($carouselItems->isEmpty())
                         <p class="text-muted">Belum ada gambar yang ditampilkan.</p>
                     @else
                         <ul class="slides">
                             @foreach ($carouselItems as $item)
                                 @if ($item->module && $item->module->image)
                                     <li>
                                         <img src="{{ asset($item->module->image) }}" alt="{{ $item->module->title }}" />
                                         <div class="about_caption">
                                             <h2>{{ $item->module->title }}</h2>
                                         </div>
                                     </li>
                                 @endif
                             @endforeach
                         </ul>
                     @endif
                 </div>
             </div>
         </div>

     </div><!--end row-->
 </div><!--end container-->
</div><!--end content top-->

@endsection
