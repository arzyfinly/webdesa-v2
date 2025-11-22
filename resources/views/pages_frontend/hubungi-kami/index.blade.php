@extends('layouts_frontend.app_frontend')
@php
$hubungiKami = $modulePositions->where('position', 'hubungi-kami')->first();

$doc = new DOMDocument();
libxml_use_internal_errors(true); // Untuk menghindari error parsing HTML
$doc->loadHTML(mb_convert_encoding($hubungiKami->module->content, 'HTML-ENTITIES', 'UTF-8'));

$xpath = new DOMXPath($doc);

// Ambil semua tag <a>
$links = $xpath->query('//a');

// Ambil Google Maps link terakhir (jika ada)
$mapsUrl = null;
foreach ($links as $link) {
    $href = $link->getAttribute('href');
    if (str_contains($href, 'google.com/maps/embed')) {
        $mapsUrl = $href;
        $link->parentNode->removeChild($link); // Hapus dari konten deskripsi
    }
}

// Ambil ulang HTML bersih tanpa <a> Google Maps
$cleanedHtml = '';
$body = $doc->getElementsByTagName('body')->item(0);
foreach ($body->childNodes as $child) {
    $cleanedHtml .= $doc->saveHTML($child);
}
$info = $modulePositions->where('position', 'info')->sortBy('order');
@endphp

@section('content')
<div class="custom_content custom">
    <div class="container large">
        <div class="row">
            <div class="col-xs-12 col-sm-8 custom_right">
                <div class="single_content_left">
                    <h3>Hubungi Kami</h3>
                    <p>
                        {!! $cleanedHtml !!}
                    </p>
                    <div class="contact_form">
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
                    </div>
                </div><!--end single content left-->
            </div>

            @include('layouts_frontend.component.contact')
        </div><!--end row-->
    </div>
</div><!--end custom content-->
@endsection
