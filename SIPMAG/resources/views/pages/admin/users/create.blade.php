@extends('layouts.backend')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Data userr</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir data Baru</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.customers.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <textarea name="email" class="form-control @error('email') is-invalid @enderror" rows="3" required>{{ old('email') }}</textarea>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor Handphone</label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="0812xxxx" required>
                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {

        $.ajax({
            url: "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json",
            type: "GET",
            success: function(provinces) {
                provinces.forEach(function(prov) {
                    $('#province').append(`<option value="${prov.name}" data-id="${prov.id}">${prov.name}</option>`);
                });
            },
            error: function() {
                alert('Gagal mengambil data provinsi. Pastikan koneksi internet aktif.');
            }
        });


        $('#province').change(function() {
            var id_prov = $(this).find(':selected').data('id');
            
            $('#city').empty().append('<option value="">Pilih Kota</option>');

            if (id_prov) {
                $.ajax({
                    url: `https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${id_prov}.json`,
                    type: "GET",
                    success: function(cities) {
                        cities.forEach(function(city) {
                            $('#city').append(`<option value="${city.name}">${city.name}</option>`);
                        });
                    },
                    error: function() {
                        alert('Gagal mengambil data kota.');
                    }
                });
            }
        });
    });
</script>
@endpush