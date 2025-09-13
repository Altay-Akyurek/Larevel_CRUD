@extends('layouts.app') {{-- layouts.app şablonunu miras alıyoruz --}}
@section('content') {{-- content bölümünü başlatıyoruz --}}
<h4>Ürün Düzenle</h4> {{-- Başlık olarak "Ürün Düzenle" yazdırıyoruz --}}

<form action="{{ route('products.update',$product->id) }}" method="post" enctype="multipart/form-data"> {{-- Ürün güncelleme için form açıyoruz --}}
@csrf {{-- CSRF güvenlik tokeni ekliyoruz --}}

    <div class="mb-3">
        <label for="">Ürün Adı:</label> {{-- Ürün adı etiketi --}}
        <input type="text" name="title" value="{{ $product->title }}" class="form-control" required> {{-- Ürün adı için zorunlu metin girişi --}}
    </div>

    <div class="mb-3">
        <label for="">Kategori:</label> {{-- Kategori etiketi --}}
        <select name="category_id" class="form-control">{{-- Kategorilerden seçim yapılacak dropdown --}}
            @foreach ($categories as $id=>$cat) {{-- Tüm kategoriler döngüyle listeleniyor --}}
                <option value="{{ $id }}"{{ $product->category_id ==$id ? 'selected':' ' }}>{{ $cat }}</option> {{-- Kategori seçenekleri ekleniyor --}}
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="">Açıklama:</label> {{-- Açıklama etiketi --}}
        <textarea name="description" class="form-control" cols="30" rows="10" required>{{ $product->description }}</textarea> {{-- Ürün açıklaması için alan --}}
    </div>

    <div class="mb-3">
        <label for="">Fiyat:</label> {{-- Fiyat etiketi --}}
        <input type="number" value="{{ $product->price }}" step="0.01" name="price" class="form-control" required> {{-- Fiyat için ondalıklı sayı girişi --}}
    </div>

    <div class="mb-3">
        <label for="">Resim:</label> {{-- Resim etiketi --}}
        @if ($product ->image)
            <img src="{{ asset('uploads/products/'.$product->image) }}" width="200px" height="200px"  alt="">
        @endif
        <input type="file" name="image" class="form-control" required> {{-- Ürün resmi yükleme alanı --}}
    </div>
    
    <button class="btn btn-primary">Güncelle</button> {{-- Kaydet butonu --}}
    
</form>
@endsection {{-- content bölümünü kapatıyoruz --}}
