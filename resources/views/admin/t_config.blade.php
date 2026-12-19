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
				<h3 class="block-title">Tambah Configuration</h3>
			</div>
			<div class="block-content block-content-full">
				<div class="row push">
					<div class="col-lg-12">
						<div class="block-content font-size-sm">
							<form action="{{ url('/admin/tambah_config') }}" method="POST" enctype="multipart/form-data">
								@csrf
								<div class="form-group">
									<label for="deskripsi">Deskripsi</label>
									<input type="text" name="deskripsi" id="deskripsi" value="{{ old('deskripsi') }}" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Masukan Nama Toko" autofocus />
									@error('deskripsi')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="Icon">Icon</label>
									<input type="file" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon') }}" name="icon" id="Icon">
									@error('icon')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>	
								<div class="form-group">
									<label for="Logo">Logo</label>
									<input type="file" class="form-control @error('logo') is-invalid @enderror" value="{{ old('logo') }}" name="logo" id="Logo">
									@error('logo')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="alamat">Masukan Alamat</label>
									<input type="text" name="alamat" id="alamat" value="{{ old('alamat') }}" class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukan alamat"/>
									@error('alamat')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>	
								<div class="form-group">
									<label for="maps">Masukan Link Maps</label>
									<input type="text" name="maps" id="maps" value="{{ old('maps') }}" class="form-control @error('maps') is-invalid @enderror" placeholder="Masukan Maps"/>
									@error('maps')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="no_contact">Masukan Nomor Kontak</label>
									<input type="text" name="no_contact" id="no_contact" value="{{ old('no_contact') }}" class="form-control @error('no_contact') is-invalid @enderror" placeholder="Masukan Nama Toko" autofocus />
									@error('no_contact')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="email">email</label>
									<input type="text" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukan Nama Toko" autofocus />
									@error('email')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/configuration') }}" class="btn btn-outline-info">Back</a>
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