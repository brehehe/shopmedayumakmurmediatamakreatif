<?php

namespace App\Http\Controllers;

use App\Asked;
use App\Blog;
use App\Category;
use App\Configuration;
use App\Critic;
use App\Item;
use App\Store;
use App\About;
use App\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use File;


class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $Slider = Slider::all();
        $Category = Category::all();
        $Store1 = DB::table('items')->join('stores', 'items.store_id', '=', 'stores.id');
        $Store = Store::all();
        $Item = Item::all();
        $Blog = Blog::all();
        $Configuration = Configuration::all();
        return view('index', compact('Category','Store','Item','Blog','Store1','Configuration','Slider'));
    }
    public function blog()
    {
        //
        $Blog = Blog::paginate(6);
        $Store = Store::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        return view('blog', compact('Blog','Store','Configuration','Category'));
    }

    public function about()
    {
        //
        $About = About::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        return view('about_us', compact('About','Configuration','Category', 'Store'));
    }

    public function contact()
    {
        //
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        return view('contact_us', compact('Configuration','Category', 'Store'));
    }

    public function kategori()
    {
        //
        $Store = Store::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Item = Item::all();
        return view('kategori', compact('Store','Configuration','Category', 'Item'));
    }

    public function produk()
    {
        //
        $Store = Store::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Item = Item::paginate(9);
        return view('produk', compact('Store','Configuration','Category', 'Item'));
    }

    public function toko()
    {
        //
        $Store = Store::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $item = Item::all();
        return view('toko', compact('Store','Configuration','Category','item'));
    }

    public function barang_v($item,$store)
    {
        $Replace = str_replace("_", " ", $item);
        $Replace1 = str_replace("_", " ", $store);

        $Store = Store::where('nama_toko',$Replace1)->first();
        $Store_get = Item::where('nama_barang', $Replace)->where('store_id',$Store->id)->get();
        $Item = Item::where('nama_barang', $Replace)->where('store_id',$Store->id)->first();
        $category = Category::where('id', $Item->category_id)->first();
        
        $store = Store::all();
        $Item_get = Item::orderBy('id','desc')->get();
        $Category = Category::all();
        $Configuration = Configuration::all();
        return view('barang_v', compact('item','Configuration','Category', 'Store','Item','store','category','Store_get','Item_get'));
    }

    public function blog_v($blog)
    {
        $Replace = str_replace('_', ' ', $blog);
        $blog = Blog::where('judul',$Replace)->get();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        return view('blog_v', compact('blog','Configuration','Category', 'Store'));
    }

    public function kategori_v($Category)
    {
        $Replace = str_replace('_', ' ', $Category);
        $Category1 = Category::where('nama_kategori',$Replace)->get();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        return view('kategori_v', compact('Configuration','Category','Category1','Store'));
    }

    public function toko_v($store)
    {
        $Replace = str_replace('_', ' ', $store);
        $Store1 = Store::where('nama_toko','=',$Replace)->get();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        $Item = Item::all();
        return view('toko_v', compact('Configuration','Category','Store1','Store', 'Item'));
    }

    public function cari(Request $request)
    {
        $cari = $request->input('cari');

        $posts = Item::query()
        ->where('nama_barang', 'LIKE', "%{$cari}%")
        ->get();

            // mengirim data pegawai ke view index
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        $Item = Item::all();
        return view('cari', compact('posts','Category','Configuration','Store', 'Item','cari'));

    }

    public function iklan()
    {
        $About = About::all();
        $Configuration = Configuration::all();
        $Category = Category::all();
        $Store = Store::all();
        return view('iklan', compact('About','Configuration','Category', 'Store'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function tambah_kritik(Request $request)
    {
        //
        $request->validate([
            'nama_pengirim' => 'required',
            'isi_pesan' => 'required',
        ]);

        Critic::create([
            'nama_pengirim' => $request->nama_pengirim,
            'isi_pesan' => $request->isi_pesan,
            'shop' => 1
        ]);
        return redirect('/contact')->with('status', 'Pesan Telah Kami Terima, Masukan Anda Sangat Berarti Buat Kami Terima Kasih');
    }
}
