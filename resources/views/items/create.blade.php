@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
<div class="page-header"><h1><i class="bi bi-plus-circle text-primary"></i> Tambah Barang</h1></div>
<div class="form-premium"><form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">@csrf
<div class="row g-4">
    <div class="col-md-6"><label class="form-label">Nama Barang *</label><input type="text" name="name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Kode Barang</label><input type="text" name="code" class="form-control" placeholder="INV-001"></div>
    <div class="col-md-6"><label class="form-label">Kategori *</label><select name="category_id" class="form-select" required><option value="">-- Pilih --</option>@foreach($categories as $c)<option value="{{$c->id}}">{{$c->name}}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Stok *</label><input type="number" name="stock" class="form-control" min="0" required></div>
    <div class="col-md-3"><label class="form-label">Satuan</label><input type="text" name="unit" class="form-control" value="Unit"></div>
    <div class="col-md-6"><label class="form-label">Kondisi *</label><select name="condition" class="form-select" required><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option><option value="hilang">Hilang</option></select></div>
    <div class="col-md-6"><label class="form-label">Foto Barang</label><input type="file" name="image" class="form-control" accept="image/*"></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
</div>
<div class="mt-4 pt-3 border-top"><button type="submit" class="btn btn-submit-premium"><i class="bi bi-check-circle me-2"></i>Simpan</button><a href="{{ route('items.index') }}" class="btn btn-premium ms-2" style="background:#e9ecef;color:#555">Batal</a></div>
</form></div>
@endsection