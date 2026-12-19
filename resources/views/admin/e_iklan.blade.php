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
							<form action="{{ url('/admin/iklan_e') }}" method="POST" enctype="multipart/form-data">
								@method('patch')
								@csrf
								<div class="form-group">
									<label for="nama_toko">Nama Kategori</label>
									<input type="text" name="nama_toko" id="nama_toko" value="{{ $toko->nama_toko }}" class="form-control @error('nama_toko') is-invalid @enderror" disabled readonly="" placeholder="Masukan Nama Kategori" autofocus />
									<input type="hidden" name="id" value="{{ $toko->id }}" class="form-control">
									@error('nama_toko')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="link_iklan">Masukan Link Iklan</label>
									<input type="text" name="link_iklan" id="link_iklan" value="{{ $toko->link_iklan }}" class="form-control @error('link_iklan') is-invalid @enderror" placeholder="Masukan link_iklan"/>
									@error('link_iklan')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<label for="iklan">Iklan</label>
									<input type="file" name="iklan" value="{{ old('iklan') }}" class="form-control @error('iklan') is-invalid @enderror" placeholder="">
									@error('iklan')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/iklan') }}" class="btn btn-outline-info">Back</a>
									<input type="submit" name="Rubah" class="btn btn-outline-primary" value="Tambah">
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