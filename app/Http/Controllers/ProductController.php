<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image; 
use App\Models\Category;
use App\Models\Product;
use function PHPUnit\Framework\returnArgument;
class ProductController extends Controller
//---------------------------
{
   public function index(){
      //gelen ürününü başa almak için yaptık

      $products=Product::with('category')->latest()->get();
      return view('products.index',compact('products'));
   }
//---------------------------
   public function create(){
        $categories=Category::pluck('title','id');
        return view('products.create',compact('categories'));
   }
//---------------------------
   public function store(Request $request){


      $validated=$request->validate([
         'title'         =>'required',
         'category_id'   =>'required|exists:categories,id',
         'description'   =>'required|string',
         'price'         =>'required|numeric',
         'image'         =>'required|image|mimes:jpeg,png,jpg|max:2042',
      ],[
         'title.required'        =>'Ürün başlık alanı zorunludur!',
         'category_id.required'  =>'Kategori seçimi zorunludur!',
         'category_id.exists'    =>'Seçilen kategori geçerli değildir!',
         'price.required'        =>'Fiyat alanı zorunludur!',
         'price.numeric'         =>'Fiyat sayısal olmak zorundadır!',
         'image.image'           =>'yüklenen dosya resim dosyası olmalıdır!(jpeg,png,jpg)',
         'image.mimes'           =>'Resim sadece jpeg,png veya jpg olmalıdır!',
         'image.max'             =>'Resim boyutu en fazla 2MB olmalıdır ', 
      ]);
      $validated['status']=true;
      if($request->hasFile('image')){
         $img=$request->file('image');
         $filename=time().'.'.$img->getClientOriginalExtension();
         $imagePath=public_path('uploads/products/'.$filename);
         Image::read($img)->resize(600,400)->save($imagePath);
         $validated['image']=$filename;
      }

      Product::query()->create($validated);
      return redirect()->route('products.index')->with('success','Ürün Başarılı Eklendi.');
   }
//---------------------------

   public function edit($id){
      $product = Product::findOrFail($id);
      $categories = Category::pluck('title','id');
      return view('products.edit',compact('product','categories'));
   }
//---------------------------


   public function update(Request $request,$id){
      $validated=$request->validate([
            'title'         =>'required',
            'category_id'   =>'required|exists:categories,id',
            'description'   =>'required|string',
            'price'         =>'required|numeric',
            'image'         =>'required|image|mimes:jpeg,png,jpg|max:2042',
         ],[
            'title.required'        =>'Ürün başlık alanı zorunludur!',
            'category_id.required'  =>'Kategori seçimi zorunludur!',
            'category_id.exists'    =>'Seçilen kategori geçerli değildir!',
            'price.required'        =>'Fiyat alanı zorunludur!',
            'price.numeric'         =>'Fiyat sayısal olmak zorundadır!',
            'image.image'           =>'yüklenen dosya resim dosyası olmalıdır!(jpeg,png,jpg)',
            'image.mimes'           =>'Resim sadece jpeg,png veya jpg olmalıdır!',
            'image.max'             =>'Resim boyutu en fazla 2MB olmalıdır ', 
         ]);
         $product=Product::findOrFail($id);


         if($request->hasFile('image')){
            $img=$request->file('image');
            $filename=time().'.'.$img->getClientOriginalExtension();
            $imagePath=public_path('uploads/products/'.$filename);
            Image::read($img)->resize(600,400)->save($imagePath);
            $validated['image']=$filename;
         }
//Amaç:yorum satırına aldığımız kod bloğu tüm verileri ayni olarka güncellemeye sebep oluyordu
         //Product::query()->update($validated);
         Product::query()->where('id',$id)->update($validated);

         return redirect()->route('products.index')->with('success','Ürün Başarılı Güncellendi.');
   }
//---------------------------
   public function destroy($id){
    Product::findOrFail($id)->delete();
    return redirect()->route('products.index')->with('success','Ürün Başarılıyla Silindi.');
   }
//---------------------------
   public function statusChange($id){
      $product = Product::findOrFail($id);
      $product -> status = !$product -> status;
      $product->save();

      return response()->json(['status'=>$product->status]);
   }
//---------------------------
}
