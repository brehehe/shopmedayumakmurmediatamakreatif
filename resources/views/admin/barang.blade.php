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
								List Data Barang
							</h1>
							<h2 class="h6 font-w500 text-muted mb-0">
								CV Medayu Makmur
							</h2>
						</div>
					</div>    
				</div>
				<div class="col-lg-3 text-right">
					<a href="{{ url('admin/t_barang') }}" class="btn btn-outline-success btn-rounded"><i class="fa fa-plus fa-0.5x"></i> Tambah</a>  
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
		<!-- Dynamic Table Full Pagination -->
		<div class="block block-rounded">
			<div class="block-header">
				<h3 class="block-title">list <small>Data Barang</small></h3>
			</div>
			<div class="block-content block-content-full">
				<!-- DataTables init on table by adding .js-dataTable-full-pagination class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
				<div class="table-responsive">
					<table class="table table-borderless table-striped table-vcenter js-dataTable-full-pagination">
						<thead>
							<tr class="text-center">
								<th style="width: 5%;">No</th>
								<th style="width: 15%;">Nama Barang</th>
								<th style="width: 10%;">Deskripsi</th>
								<th style="width: 5%;">Stok</th>
								<th style="width: 10%;">Harga</th>
								<th style="width: 10%;">Gambar</th>
								<th style="width: 15%;">Nama Toko</th>
								<th style="width: 10%;">Kategori</th>
								<th style="width: 5%;">Action</th>
							</tr>
						</thead>
						<tbody>
							@php $no = 1 @endphp
							@foreach($item as $i)
							<tr class="text-center">
								<td class="text-center">{{ $no++ }}</td>
								<td class="font-size-xs">{{ $i->nama_barang }}</td>
								<td class="font-size-xs">{{ $i->deskripsi }}</td>
								<td class="font-size-xs">{{ $i->stok }}</td>
								<td class="font-size-xs">{{ $i->harga }}</td>
								<td class="font-size-xs"><img src="{{ asset('image/'.$i->gambar) }}" style="width: 100px;height: 100px;" alt=""></td>
								<td class="font-size-xs">{{ $i->store->nama_toko }}</td>
								<td class="font-size-xs">{{ $i->category->nama_kategori }}</td>
								<td>
									<a href="{{ $i->id }}/e_barang" class="btn btn-outline-warning btn-sm"><i class="fa fa-pen"></i></a>
									<form action="/admin/h_barang" method="post" class="d-inline">
										@method('delete')
										@csrf
										<input type="hidden" name="id" value="{{ $i->id }}" class="form-control">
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
		<!-- END Dynamic Table Full Pagination -->

	</div>
</main>

<!-- Vertically Centered Block Modal -->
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
<!-- END Vertically Centered Block Modal -->
@endsection