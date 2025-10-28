<div class="tab-pane fade show active" id="buku" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-book"></i> Manajemen Buku</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBukuModal">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama Buku</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Penerbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukuItems as $buku)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $buku->id }}</span></td>
                        <td>{{ $buku->kategori }}</td>
                        <td><strong>{{ $buku->nama_buku }}</strong></td>
                        <td>Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                        <td>{{ $buku->stok }}</td>
                        <td>{{ $buku->penerbit->nama }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editBuku('{{ $buku->id }}', '{{ $buku->kategori }}', '{{ $buku->nama_buku }}', {{ $buku->harga }}, {{ $buku->stok }}, '{{ $buku->penerbit_id }}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.buku.delete', $buku->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
