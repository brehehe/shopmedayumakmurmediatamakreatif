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
							<form action="{{ url('/admin/about_e') }}" method="POST" enctype="multipart/form-data">
								@method('patch')
								@csrf
								<div class="form-group">
									<label for="nama_toko">Nama Toko</label>
									<input type="text" name="nama_toko" id="nama_toko" value="{{ $about->nama_toko }}" class="form-control @error('nama_toko') is-invalid @enderror" placeholder="Masukan Nama Toko" autofocus />
									<input type="hidden" name="id" value="{{ $about->id }}" class="form-control">
									@error('nama_toko')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="gambar">gambar</label>
									<input type="file" class="form-control @error('gambar') is-invalid @enderror" value="{{ old('gambar') }}" name="logo" id="gambar">
									@error('gambar')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="deskripsi">Nama Toko</label>
									<input type="text" name="deskripsi" id="deskripsi" value="{{ $about->deskripsi }}" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Masukan Nama Toko" autofocus />
									<input type="hidden" name="id" value="{{ $about->id }}" class="form-control">
									@error('deskripsi')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/about') }}" class="btn btn-outline-info">Back</a>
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