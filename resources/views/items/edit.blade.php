@extends('layouts.app')
@section('title', 'Edit Barang')
@section('content')
<div class="page-header"><h1><i class="bi bi-pencil-square text-primary"></i> Edit Barang</h1></div>
<div class="form-premium"><form action="{{ route('items.update',$item) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
<div class="row g-4">
    <div class="col-md-6"><label class="form-label">Nama Barang *</label><input type="text" name="name" class="form-control" value="{{ old('name',$item->name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Kode Barang</label><input type="text" name="code" class="form-control" value="{{ old('code',$item->code) }}"></div>
    <div class="col-md-6"><label class="form-label">Kategori *</label><select name="category_id" class="form-select" required><option value="">-- Pilih --</option>@foreach($categories as $c)<option value="{{$c->id}}" {{old('category_id',$item->category_id)==$c->id?'selected':''}}>{{$c->name}}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Stok *</label><input type="number" name="stock" class="form-control" value="{{ old('stock',$item->stock) }}" min="0" required></div>
    <div class="col-md-3"><label class="form-label">Satuan</label><input type="text" name="unit" class="form-control" value="{{ old('unit',$item->unit) }}"></div>
    <div class="col-md-6"><label class="form-label">Kondisi *</label><select name="condition" class="form-select" required><option value="baik" {{old('condition',$item->condition)=='baik'?'selected':''}}>Baik</option><option value="rusak_ringan" {{old('condition',$item->condition)=='rusak_ringan'?'selected':''}}>Rusak Ringan</option><option value="rusak_berat" {{old('condition',$item->condition)=='rusak_berat'?'selected':''}}>Rusak Berat</option><option value="hilang" {{old('condition',$item->condition)=='hilang'?'selected':''}}>Hilang</option></select></div>
    <div class="col-md-6"><label class="form-label">Foto Barang</label><input type="file" name="image" class="form-control" accept="image/*">@if($item->image)<img src="{{asset('storage/'.$item->image)}}" class="img-thumbnail mt-2" style="height:80px">@endif</div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description',$item->description) }}</textarea></div>
</div>
<div class="mt-4 pt-3 border-top"><button type="submit" class="btn btn-submit-premium"><i class="bi bi-check-circle me-2"></i>Perbarui</button><a href="{{ route('items.index') }}" class="btn btn-premium ms-2" style="background:#e9ecef;color:#555">Batal</a></div>
</form></div>
@endsection