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
								List Data Configuration
							</h1>
							<h2 class="h6 font-w500 text-muted mb-0">
								CV Medayu Makmur
							</h2>
						</div>
					</div>    
				</div>
				<div class="col-lg-3 text-right">
					<a href="{{ url('admin/t_config') }}" class="btn btn-outline-success btn-rounded"><i class="fa fa-plus fa-0.5x"></i> Tambah</a>
				</div>
			</div>
		</div>
	</div>
	<div class="content">
		@if (session('status'))
		<div class="alert alert-success">
			{{  session('status') }}
		</div>
		@endif
		<div class="block block-rounded">
			<div class="block-header">
				<h3 class="block-title">list <small>Data Configuration</small></h3>
			</div>
			<div class="block-content block-content-full">
				<div class="table-responsive">
					<table class="table table-borderless table-striped table-vcenter js-dataTable-full-pagination">
						<thead>
							<tr class="text-center">
								<th style="width: 5%;">No</th>
								<th style="width: 15%;">Deskripsi</th>
								<th style="width: 15%;">Icon</th>
								<th style="width: 7%;">Logo</th>
								<th style="width: 7%;">Alamat</th>
								<th style="width: 7%;">Maps</th>
								<th style="width: 7%;">Nomor Kontak</th>
								<th style="width: 7%;">Email</th>
								<th style="width: 5%;">Action</th>
							</tr>
						</thead>
						<tbody>
							@php $no = 1 @endphp
							@foreach ($configuration as $c)
							<tr class="text-center">
								<td class="text-center">{{ $no++ }}</td>
								<td class="font-size-xs">{{ $c->deskripsi }}</td>
								<td class="font-size-xs"><img src="{{ asset('image/'.$c->icon) }}" style="width: 100px; height: 100px;" alt=""></td>
								<td class="font-size-xs"><img src="{{ asset('image/'.$c->logo) }}" style="width: 100px; height: 100px;" alt=""></td>
								<td class="font-size-xs">{{ $c->alamat }}</td>
								<td class="font-size-xs"><a href="{{ url($c->maps) }}">Kunjungi Link</a></td>
								<td class="font-size-xs">{{ $c->no_contact }}</td>
								<td class="font-size-xs">{{ $c->email }}</td>
								<td>
									<a href="{{ $c->id }}/e_config" class="btn btn-outline-warning btn-sm"><i class="fa fa-pen"></i></a>
									<form action="/admin/h_config" method="post" class="d-inline">
										@method('delete')
										@csrf
										<input type="hidden" name="id" value="{{ $c->id }}" class="form-control">
										<button onclick="return confirm('Anda yakin mau menghapus item ini ?')" type="submit" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash"></i></button>
									</form>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</main>
<div class="modal" id="modal-block-vcenter" tabindex="-1" role="dialog" aria-labelledby="modal-block-vcenter" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="block block-rounded block-themed block-transparent mb-0">
				<div class="block-header bg-primary-dark">
					<h3 class="block-title">Tambah Barang</h3>
					<div class="block-options">
						<button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
							<i class="fa fa-fw fa-times"></i>
						</button>
					</div>
				</div>
				<form action="" method="post" id="myform" enctype="multipart/form-data">
					<div class="block-content font-size-sm">
						<div class="form-group">
							<label for="deskripsi">Deskripsi</label>
							<textarea name="deskripsi" class="form-control" placeholder="Isi Deskripsi" style="height: 75px;"></textarea>
						</div>
						<div class="form-group">
							<label for="icon">Icon</label>
							<div class="custom-file">
								<input type="file" class="custom-file-input" name="icon" id="inputGroupFile03">
								<label class="custom-file-label" for="inputGroupFile03">Choose file</label>
							</div>
						</div>
						<div class="form-group">
							<label for="logo">Logo</label>
							<div class="custom-file">
								<input type="file" class="custom-file-input" name="logo" id="inputGroupFile04">
								<label class="custom-file-label" for="inputGroupFile04">Choose file</label>
							</div>
						</div>
						<div class="form-group">
							<label for="Foto_1">Foto 1</label>
							<div class="custom-file">
								<input type="file" class="custom-file-input" name="Foto_1" id="inputGroupFile05">
								<label class="custom-file-label" for="inputGroupFile05">Choose file</label>
							</div>
						</div>
						<div class="form-group">
							<label for="Foto_2">Foto 2</label>
							<div class="custom-file">
								<input type="file" class="custom-file-input" name="Foto_2" id="inputGroupFile06">
								<label class="custom-file-label" for="inputGroupFile06">Choose file</label>
							</div>
						</div>
					</div>
					<div class="block-content block-content-full text-right border-top">
						<button type="button" class="btn btn-outline-danger mr-1" data-dismiss="modal">Batal</button>
						<button type="button" class="btn btn-outline-primary" data-dismiss="modal">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection