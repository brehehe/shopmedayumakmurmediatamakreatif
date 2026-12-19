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
							<form action="{{ url('/admin/kategori_e') }}" method="POST" enctype="multipart/form-data">
								@method('patch')
								@csrf
								<div class="form-group">
									<label for="nama_kategori">Nama Kategori</label>
									<input type="text" name="nama_kategori" id="nama_kategori" value="{{ $category->nama_kategori }}" class="form-control @error('nama_kategori') is-invalid @enderror" placeholder="Masukan Nama Kategori" autofocus />
									<input type="hidden" name="id" value="{{ $category->id }}" class="form-control">
									@error('nama_kategori')
									<div class="invalid-feedback">
										{{ $message }}
									</div>
									@enderror
								</div>
								<div class="form-group">
									<a href="{{ url('admin/kategori') }}" class="btn btn-outline-info">Back</a>
									<input type="submit" name="Rubah" class="btn btn-outline-primary" value="Rubah">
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