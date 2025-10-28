<div class="tab-pane fade" id="penerbit" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-building"></i> Manajemen Penerbit</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPenerbitModal">
            <i class="bi bi-plus-circle"></i> Tambah Penerbit
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penerbitItems as $penerbit)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $penerbit->id }}</span></td>
                        <td><strong>{{ $penerbit->nama }}</strong></td>
                        <td>{{ $penerbit->alamat }}</td>
                        <td>{{ $penerbit->kota }}</td>
                        <td>{{ $penerbit->telepon }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editPenerbit('{{ $penerbit->id }}', '{{ $penerbit->nama }}', '{{ $penerbit->alamat }}', '{{ $penerbit->kota }}', '{{ $penerbit->telepon }}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.penerbit.delete', $penerbit->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Yakin ingin menghapus penerbit ini?')">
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
