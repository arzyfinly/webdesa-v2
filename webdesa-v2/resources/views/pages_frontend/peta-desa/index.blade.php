@extends('layouts_frontend.app_frontend')
@php
    $maps = $modulePositions->where('position', 'map')->sortBy('order');
    $info = $modulePositions->where('position', 'info')->sortBy('order');
    // dd($maps);
@endphp
@section('content')
    <div class="custom_content custom">
        <div class="container large">
            <div class="row">
                <div class="col-xs-12 col-sm-8 custom_right">
                    <div class="single_content_left">
                        <h3>{{ $menu->name }}</h3>
                        @forelse ($maps as $item)
                        <iframe
                            src="{{ $item->module->content }}"
                            width="100%" height="350" style="border:0; border-radius:10px;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @empty
                        <p>Tidak ada peta yang tersedia saat ini.</p>
                    @endforelse

                        {{-- <div class="contact_form">
                        <form method="post" action="#">
                            <div class="row">
                                <div class="col-xs-12 col-sm-7">
                                    <div class="form-group">
                                        <label>Name <span class="error">*</span></label>
                                        <input type="text" class="form-control" name="name">
                                    </div>
                                </div>
                            </div><!--end row-->
                            <div class="row">
                                <div class="col-xs-12 col-sm-7">
                                    <div class="form-group">
                                        <label>Email <span class="error">*</span></label>
                                        <input type="text" class="form-control" name="email">
                                    </div>
                                </div>
                            </div><!--end row-->
                            <div class="row">
                                <div class="col-xs-12 col-sm-11">
                                    <div class="form-group">
                                        <label>Message <span class="error">*</span></label>
                                        <textarea class="form-control" cols="10" rows="9"></textarea>
                                    </div>
                                </div>
                            </div><!--end row-->
                            <input type="submit" value="Send Message" class="commonBtn">
                        </form>
                    </div> --}}
                    </div><!--end single content left-->
                </div>

              @include('layouts_frontend.component.contact')
            </div><!--end row-->
        </div>
    </div><!--end custom content-->
@endsection
