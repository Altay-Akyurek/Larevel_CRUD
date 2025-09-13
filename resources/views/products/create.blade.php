@extends('layouts.app')
@section('content')
<h4>Yeni Ürün Ekle</h4> 
<form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
@csrf

    <div class="mb-3">
        <label for="">Ürün Adı:</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="">Kategori:</label>
        <select name="category_id" class="form-control">
            @foreach ($categories as $id=>$cat)
                <option value="{{ $id }}">{{ $cat }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="">Açıklama:</label>
        <textarea name="description" class="form-control" cols="30" rows="10" required></textarea>
    </div>

    <div class="mb-3">
        <label for="">Fiyat:</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="">Resim:</label>
        <input type="file" name="image" class="form-control" required>
    </div>
    
    <button class="btn btn-primary">Kaydet</button>
    
</form>
@endsection