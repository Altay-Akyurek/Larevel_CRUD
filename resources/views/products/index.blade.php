@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Ürünler</h4>
    <a href="{{ route('products.create')}}" class="btn btn-success">Yeni Ürün Ekle</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>Resim</th>
            <th>Başlık</th>
            <th>Kategori</th>
            <th>Fiyat</th>
            <th>Durum</th>
            <th>İşlemler</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $item)
            <tr>
                <td>
                    <img src="{{ asset('uploads/products/'.$item->image) }}" width="100px" height="100px"  alt="">
                </td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->category->title }}</td>
                <td>{{ $item->price }} TL</td>
                <td>
                    <button class="btn btn-sm toggle-status {{ $item->status ? 'btn-success':'btn-secondary'}}" data-id="{{ $item->id }}">
                        {{ $item->status ? 'Aktif' : 'Pasif' }}
                    </button>
                </td>
                <td>
                    <a href="{{ route('products.edit', $item->id) }}" class="btn btn-warning btn-sm">Düzenle</a>
                    <a href="{{ route('products.destroy', $item->id) }}" onclick="return confirm('Bu ürün silinsinmi,Bu işlem geri alınamaz')" class="btn btn-danger btn-sm">Sil</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
@push('scripts')
    <script>
        $('.toggle-status').click(function(){
            var btn=$(this);
            var id=btn.data('id');
            
            $.post("{{url('products/status/')}}/" + id,{_token:'{{ csrf_token() }}'}, function(res){
                if(res.status){
                    btn.removeClass('btn-secondary').addClass('btn-success').text('Aktif');
                }
                else{
                    btn.removeClass('btn-success').addClass('btn-secondary').text('Pasif');
                }
            });
        });
    </script>
@endpush
