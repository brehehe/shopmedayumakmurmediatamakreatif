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
								List Data Kritik
							</h1>
							<h2 class="h6 font-w500 text-muted mb-0">
								Medayu Makmur
							</h2>
						</div>
					</div>    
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
				<h3 class="block-title">list <small>Data Kritik</small></h3>
			</div>
			<div class="block-content block-content-full">
				<!-- DataTables init on table by adding .js-dataTable-full-pagination class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
				<div class="table-responsive">
					<table class="table table-borderless table-striped table-vcenter js-dataTable-full-pagination">
						<thead>
							<tr class="text-center">
								<th style="width: 5%;">No</th>
								<th style="width: 15%;">Nama Pengirim</th>
								<th style="width: 15%;">Isi Pesan</th>
								<th style="width: 5%;">Action</th>
							</tr>
						</thead>
						<tbody>
							@php $no = 1 @endphp
							@foreach($critic as $c)
							<tr class="text-center">
								<td class="text-center">{{ $no++ }}</td>
								<td class="font-size-xs">{{ $c->nama_pengirim }}</td>
								<td class="font-size-xs">{{ $c->isi_pesan }}</td>
								<td>
									<form action="{{ url('/admin/h_kritik_medayu') }}" method="post" class="d-inline">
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
		<!-- END Dynamic Table Full Pagination -->

	</div>
</main>
@endsection