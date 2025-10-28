<!-- Modal Tambah Buku -->
<div class="modal fade" id="addBukuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.buku.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>ID Buku akan di-generate otomatis</strong> berdasarkan kategori (contoh: K1001, B1002, N1003)
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Contoh: Keilmuan, Bisnis, Novel" required>
                        <small class="text-muted">Huruf pertama akan menjadi prefix ID</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Buku</label>
                        <input type="text" name="nama_buku" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" name="harga" id="harga_input" class="form-control" placeholder="50.000" required>
                        </div>
                        <small class="text-muted">Gunakan titik sebagai pemisah ribuan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <select name="penerbit_id" class="form-select" required>
                            <option value="">Pilih Penerbit</option>
                            @foreach($penerbitItems as $penerbit)
                                <option value="{{ $penerbit->id }}">{{ $penerbit->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
