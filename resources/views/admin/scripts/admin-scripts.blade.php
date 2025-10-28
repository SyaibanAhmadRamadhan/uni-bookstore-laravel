<script>
    // Format Rupiah
    function formatRupiah(angka, prefix = '') {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
    }

    // Parse Rupiah ke Number
    function parseRupiah(rupiah) {
        return parseInt(rupiah.replace(/\./g, '').replace(/,/g, ''));
    }

    // Auto format untuk input harga di modal tambah buku
    document.getElementById('harga_input')?.addEventListener('keyup', function(e) {
        let value = this.value;
        this.value = formatRupiah(value);
    });

    // Auto format untuk input harga di modal edit buku
    document.getElementById('edit_buku_harga')?.addEventListener('keyup', function(e) {
        let value = this.value;
        this.value = formatRupiah(value);
    });

    // Handle submit form - convert rupiah ke number
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            let hargaInput = this.querySelector('input[name="harga"]');
            if (hargaInput && hargaInput.value) {
                // Convert format rupiah ke number
                let cleanValue = hargaInput.value.replace(/\./g, '').replace(/,/g, '');
                hargaInput.value = cleanValue;
            }
        });
    });

    function editBuku(id, kategori, nama, harga, stok, penerbit_id) {
        document.getElementById('edit_buku_id').value = id;
        document.getElementById('edit_buku_kategori').value = kategori;
        document.getElementById('edit_buku_nama').value = nama;
        // Format harga dengan rupiah
        document.getElementById('edit_buku_harga').value = formatRupiah(harga.toString());
        document.getElementById('edit_buku_stok').value = stok;
        document.getElementById('edit_buku_penerbit').value = penerbit_id;
        document.getElementById('editBukuForm').action = '/admin/buku/' + id;
        new bootstrap.Modal(document.getElementById('editBukuModal')).show();
    }

    function editPenerbit(id, nama, alamat, kota, telepon) {
        document.getElementById('edit_penerbit_id').value = id;
        document.getElementById('edit_penerbit_nama').value = nama;
        document.getElementById('edit_penerbit_alamat').value = alamat;
        document.getElementById('edit_penerbit_kota').value = kota;
        document.getElementById('edit_penerbit_telepon').value = telepon;
        document.getElementById('editPenerbitForm').action = '/admin/penerbit/' + id;
        new bootstrap.Modal(document.getElementById('editPenerbitModal')).show();
    }
</script>
