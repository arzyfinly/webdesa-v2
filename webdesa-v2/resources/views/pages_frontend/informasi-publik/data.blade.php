<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Informasi</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Tanggal Upload</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $i => $item)
            <tr>
                <td>{{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->tahun }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                <td>
                    <a href="{{ asset('storage/' . $item->dokumen) }}" target="_blank" class="btn btn-sm btn-primary">Lihat</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data informasi publik.</td>
            </tr>
        @endforelse
    </tbody>
</table>
