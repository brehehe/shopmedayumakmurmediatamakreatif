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
					<a href="{{ url('admin/t_iklan') }}" class="btn btn-outline-success btn-rounded"><i class="fa fa-plus fa-0.5x"></i> Tambah</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Page Content -->
	<div class="content">
		<!-- Basic -->
		<div class="block block-rounded">
			<div class="block-header">
				<h3 class="block-title">Tambah Kategori</h3>
			</div>
			<div class="block-content block-content-full">
				<div class="row push">
					<div class="col-lg-12">
						<div class="block-content font-size-sm">
							<form action="{{ url('/admin/tambah_iklan') }}" method="POST" enctype="multipart/form-data">
								@csrf
								@method('patch')
								<div class="form-group">
									<label for="store_id">Pilih Toko</label>
									<select name="store_id" value="{{ old('store_id') }}" class="form-control @error('store_id') is-invalid @enderror">
										<option value=" ">-> Pilih Nama Toko  <-</option>
										@foreach ( $Store as $s )
										<option value="{{ $s->id }}">{{ $s->nama_toko }}</option>
										@endforeach
									</select>
									@error('store_id')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="iklan">Masukan Link iklan</label>
									<input type="text" name="iklan" id="iklan" value="{{ old('iklan') }}" class="form-control @error('iklan') is-invalid @enderror" placeholder="Masukan iklan"/>
									@error('iklan')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="gambar">Gambar</label>
									<input type="file" id="gambar" class="form-control @error('gambar') is-invalid @enderror" value="{{ old('gambar') }}" name="gambar" id="inputGroupFile03">
									@error('gambar')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/iklan') }}" class="btn btn-outline-info">Back</a>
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