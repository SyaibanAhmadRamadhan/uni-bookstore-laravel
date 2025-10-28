<!-- Modal Edit Buku -->
<div class="modal fade" id="editBukuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editBukuForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ID Buku</label>
                        <input type="text" id="edit_buku_id" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" id="edit_buku_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Buku</label>
                        <input type="text" name="nama_buku" id="edit_buku_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" name="harga" id="edit_buku_harga" class="form-control" required>
                        </div>
                        <small class="text-muted">Gunakan titik sebagai pemisah ribuan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" id="edit_buku_stok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <select name="penerbit_id" id="edit_buku_penerbit" class="form-select" required>
                            @foreach($penerbitItems as $penerbit)
                                <option value="{{ $penerbit->id }}">{{ $penerbit->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
