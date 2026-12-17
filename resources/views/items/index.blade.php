@extends('layouts.app')
@section('title', 'Daftar Barang')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h1><i class="bi bi-box-seam text-primary"></i> Daftar Barang</h1><p class="text-muted mb-0">Inventaris barang perpustakaan</p></div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('items.create') }}" class="btn btn-add-premium"><i class="bi bi-plus-lg me-2"></i>Tambah Barang</a>
        @if(auth()->user()->role === 'staff')<a href="{{ route('borrowings.create') }}" class="btn btn-add-premium"><i class="bi bi-cart-plus me-2"></i>Pinjam Barang</a>@endif
    @endif
</div>

<!-- FITUR PENCARIAN DI SINI -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-4">
        <form action="{{ route('items.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode barang..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            @if(request('search'))
                <a href="{{ route('items.index') }}" class="btn btn-secondary" title="Reset Pencarian"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
</div>

<div class="premium-card"><div class="card-body p-0"><div class="table-responsive">
<table class="table premium-table mb-0"><thead><tr><th>#</th><th>Nama Barang</th><th>Kode</th><th>Kategori</th><th>Kondisi</th><th class="text-center">Stok</th><th class="text-center">Aksi</th></tr></thead>
<tbody>@forelse($items as $item)<tr>
    <td>{{ $loop->iteration + ($items->currentPage()-1)*$items->perPage() }}</td>
    <td><strong>{{ $item->name }}</strong></td>
    <td>{{ $item->code ?? '-' }}</td>
    <td>{{ $item->category->name ?? '-' }}</td>
    <td>@if($item->condition=='baik')<span class="badge badge-premium badge-success-premium">Baik</span>@elseif($item->condition=='rusak_ringan')<span class="badge badge-premium badge-warning-premium">Rusak Ringan</span>@else<span class="badge badge-premium badge-danger-premium">{{ ucfirst(str_replace('_',' ',$item->condition)) }}</span>@endif</td>
    <td class="text-center">@if($item->availableStock()>3)<span class="badge badge-premium badge-success-premium">{{ $item->availableStock() }} {{ $item->unit }}</span>@elseif($item->availableStock()>0)<span class="badge badge-premium badge-warning-premium">{{ $item->availableStock() }} {{ $item->unit }}</span>@else<span class="badge badge-premium badge-danger-premium">Habis</span>@endif</td>
    <td class="text-center">
        @if(auth()->user()->role==='admin')
        <div class="btn-group"><a href="{{ route('items.edit',$item) }}" class="btn btn-premium btn-edit btn-sm"><i class="bi bi-pencil-fill"></i></a><form action="{{ route('items.destroy',$item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="btn btn-premium btn-delete btn-sm"><i class="bi bi-trash-fill"></i></button></form></div>
        @else<span class="badge badge-premium" style="background:rgba(102,126,234,.1);color:#667eea;cursor:pointer" data-bs-toggle="modal" data-bs-target="#detailModal" data-name="{{$item->name}}" data-code="{{$item->code??'-'}}" data-category="{{$item->category->name??'-'}}" data-condition="{{$item->condition}}" data-stock="{{$item->availableStock()}}" data-unit="{{$item->unit}}" data-desc="{{$item->description??'Tidak ada deskripsi.'}}" data-image="{{$item->image?asset('storage/'.$item->image):''}}"><i class="bi bi-eye-fill me-1"></i>Read Only</span>@endif
    </td>
</tr>@empty<tr><td colspan="7"><div class="empty-state text-center py-5"><i class="bi bi-box-seam" style="font-size:3rem;color:#ccc"></i><h4 class="mt-3">Belum Ada Barang</h4><p class="text-muted">Barang yang Anda cari tidak ditemukan atau data masih kosong.</p></div></td></tr>@endforelse</tbody></table>
</div>@if($items->hasPages())<div class="p-4 border-top">{{ $items->links() }}</div>@endif</div></div>

<div class="modal fade" id="detailModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content" style="border:none;border-radius:20px;overflow:hidden">
    <div class="modal-header" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;padding:20px 30px"><h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Detail Barang</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body" style="padding:30px"><div class="row g-4"><div class="col-md-8"><h4 id="dName" class="fw-bold mb-3"></h4><table class="table table-borderless"><tr><td width="100" class="fw-semibold text-muted">Kode</td><td id="dCode"></td></tr><tr><td class="fw-semibold text-muted">Kategori</td><td id="dCat"></td></tr><tr><td class="fw-semibold text-muted">Kondisi</td><td id="dCond"></td></tr><tr><td class="fw-semibold text-muted">Stok</td><td id="dStock"></td></tr></table></div><div class="col-md-4"><div style="background:linear-gradient(135deg,#f5f7fa,#c3cfe2);border-radius:16px;padding:20px;text-align:center;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;overflow:hidden"><img id="dImg" src="" style="max-width:100%;max-height:250px;border-radius:12px;display:none"><div id="dPh"><i class="bi bi-box-seam" style="font-size:60px;color:#667eea"></i><small class="text-muted d-block mt-2">Tidak ada foto</small></div></div></div></div><hr class="my-4"><h6 class="fw-bold text-muted mb-2">Deskripsi</h6><p id="dDesc" class="mb-0 text-secondary"></p></div>
    <div class="modal-footer" style="border:none"><button class="btn btn-premium" style="background:#e9ecef;color:#555" data-bs-dismiss="modal">Tutup</button></div>
</div></div></div>
@endsection
@push('scripts')
<script>document.getElementById('detailModal').addEventListener('show.bs.modal',function(e){var t=e.relatedTarget;document.getElementById('dName').textContent=t.dataset.name;document.getElementById('dCode').textContent=t.dataset.code;document.getElementById('dCat').textContent=t.dataset.category;document.getElementById('dCond').textContent=t.dataset.condition;document.getElementById('dStock').textContent=t.dataset.stock+' '+t.dataset.unit;document.getElementById('dDesc').textContent=t.dataset.desc;var img=document.getElementById('dImg'),ph=document.getElementById('dPh');if(t.dataset.image){img.src=t.dataset.image;img.style.display='block';ph.style.display='none'}else{img.style.display='none';ph.style.display='flex'}})</script>
@endpush