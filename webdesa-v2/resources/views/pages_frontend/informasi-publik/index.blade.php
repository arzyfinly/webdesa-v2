@extends('layouts_frontend.app_frontend')

@php
    $data = App\Models\InformasiPublik::latest()->paginate(5);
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
    <div class="courses_section courses-fullwidth">
        <div class="container">
            <div class="page-header">
                <h1>Informasi Publik</h1>
                <p>Berikut Informasi Publik, formulir pelayanan Publik dll.</p>
            </div>

            <div class="row">
                <div class="col-xs-12 courses_right">

                    <div class="search_section">
                        <input type="text" id="search" class="form-control" placeholder="Search by title or category">
                    </div><!--End search_section-->
                    <div class="courses">
                        <div id="data-table">
                            @include('pages_frontend.informasi-publik.data', ['data' => $data])
                        </div>

                    </div><!--End courses-->
                    <ul class="pagination" id="pagination-links">
                        {!! $data->links('vendor.pagination.bootstrap-4') !!}
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Fungsi untuk memuat data dengan AJAX
        function loadData(page = 1, searchValue = '') {
            $.ajax({
                url: '/informasi-publik?page=' + page,
                data: { search: searchValue },
                success: function(response) {
                    // Perbarui tabel dengan data baru
                    $('#data-table').html(response.data);
                    // Perbarui paginasi
                    $('#pagination-links').html(response.pagination);
                }
            });
        }

        // Ketika input search berubah
        $('#search').on('keyup', function() {
            var searchValue = $(this).val();
            loadData(1, searchValue); // Reload data ketika pencarian berubah
        });

        // Ketika paginasi diklik
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1]; // Mendapatkan nomor halaman
            var searchValue = $('#search').val(); // Ambil nilai pencarian
            loadData(page, searchValue); // Memuat data untuk halaman tertentu
        });
    </script>
@endsection


