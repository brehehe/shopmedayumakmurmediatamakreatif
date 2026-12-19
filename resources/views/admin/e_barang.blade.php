@extends('layouts/admin')
@section('container')
<main id="main-container">
	<div class="bg-body-light">
		<div class="content content-full">
			<div class="row">  
				<div class="col-lg-9">
					<div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 text-center text-sm-left">
						<div class="flex-sm-fill">
							<h1 class="h3 font-w700 mb-2">
								List Data Kategori
							</h1>
							<h2 class="h6 font-w500 text-muted mb-0">
								CV Medayu Makmur
							</h2>
						</div>
					</div>    
				</div>
				<div class="col-lg-3 text-right">
					<a href="{{ url('admin/t_kategori') }}" class="btn btn-outline-success btn-rounded"><i class="fa fa-plus fa-0.5x"></i> Tambah</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Page Content -->
	<div class="content">
		<!-- Basic -->
		<div class="block block-rounded">
			<div class="block-header">
				<h3 class="block-title">Basic</h3>
			</div>
			<div class="block-content block-content-full">
				<div class="row push">
					<div class="col-lg-12">
						<div class="block-content font-size-sm">
							<form action="{{ url('/admin/barang_e') }}" method="POST" enctype="multipart/form-data">
								@csrf
								@method('patch')
								<div class="form-group">
									<label for="nama_barang">Nama Barang</label>
									<input type="text" name="nama_barang" id="nama_barang" value="{{ $Barang->nama_barang }}" class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Masukan Nama Barang" autofocus />
									<input type="hidden" name="id" value="{{ $Barang->id }}">
									@error('nama_barang')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="deskripsi">Deskripsi</label>
									<textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Isi Deskripsi" style="height: 75px;">{{ $Barang->deskripsi }}</textarea>
									@error('deskripsi')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="stok">Stok <code>Hanya Menggunakan Angka</code></label>
									<input type="text" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ $Barang->stok }}" placeholder="Masukan Jumlah Stok Barang" onkeypress="return hanyaAngka(event)"/>
									@error('stok')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="harga">Harga</label>
									<input type="text" name="harga" id="rupiah" value="{{ $Barang->harga }}" class="form-control @error('harga') is-invalid @enderror" placeholder="Masukan Nama Barang" />
									@error('harga')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="gambar">Gambar</label>
									<input type="file" id="gambar" class="form-control @error('gambar') is-invalid @enderror" value="{{ $Barang->gambar }}" name="gambar" id="inputGroupFile03">
									@error('gambar')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="store_id">Pilih Toko</label>
									<select name="store_id" value="{{ old('store_id') }}" class="form-control @error('store_id') is-invalid @enderror">
										<option value=" ">-> Pilih Nama Toko  <-</option>
										@foreach ( $Store as $s )
										<option value="{{ $s->id }}" @if($Barang->store_id == $s->id) {{ 'selected' }} @endif>{{ $s->nama_toko }}</option>
										@endforeach
									</select>
									@error('store_id')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="category_id">Pilih Kategori</label>
									<select name="category_id" value="{{ old('category_id') }}" class="form-control @error('category_id') is-invalid @enderror">
										<option value=" ">-> Pilih Kategori  <-</option>
										@foreach ( $Category as $c )
										<option value="{{ $c->id }}" @if($Barang->category_id == $c->id) {{ 'selected' }} @endif>{{ $c->nama_kategori }}</option>
										@endforeach
									</select>
									@error('category_id')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/barang') }}" class="btn btn-outline-info">Back</a>
									<input type="submit" name="Simpan" class="btn btn-outline-primary" value="Save">
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- END Page Content -->
</main>
@endsection
@section('javascript')
<script>
	function hanyaAngka(evt) {
		var charCode = (evt.which) ? evt.which : event.keyCode
		if (charCode > 31 && (charCode < 48 || charCode > 57))
			
			return false;
		return true;
	}
</script>
@endsection