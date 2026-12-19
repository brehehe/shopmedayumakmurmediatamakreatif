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

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        //
    	return view('admin.index');
    }

    public function blog()
    {
        //
    	$Blog = Blog::all();
    	return view('admin.blog', compact('Blog'));
    }

    public function kategori()
    {
        //
    	$Category = Category::all();
    	return view('admin.kategori', compact('Category'));
    }

    public function iklan()
    {
        //
    	$Store = Store::all();
    	return view('admin.iklan', compact('Store'));
    }

    public function barang()
    {
        //
    	$item = item::all();
    	return view('admin.barang', compact('item'));
    }
    
    public function configuration()
    {
        //
        $configuration = Configuration::all();
        return view('admin.configuration', compact('configuration'));
    }

    public function toko()
    {
        //
    	$store = store::all();
    	return view('admin.toko', compact('store'));
    }

    public function tanya()
    {
        //
    	$asked = Asked::all();
    	return view('admin.tanya', compact('asked'));
    }

    public function kritik()
    {
        //
        $critic = Critic::where('shop','1')->get();
        return view('admin.kritik', compact('critic'));
    }

    public function kritik_medayu()
    {
        //
        $critic = Critic::where('shop','2')->get();
        return view('admin.kritik_medayu', compact('critic'));
    }

    public function about()
    {
        //
        $About = About::all();
        return view('admin.about', compact('About'));
    }

    public function slider()
    {
        //
        $Slider = Slider::all();
        return view('admin.slider', compact('Slider'));
    }




    // Crud Barang
    public function t_barang()
    {
    	$Category = Category::all();
    	$Store = Store::all();
    	return view('admin.t_barang', compact('Category','Store'));
    }

    public function e_barang($barang)
    {
    	$Barang = Item::find($barang);
    	$Category = Category::all();
    	$Store = Store::all();
    	return view('admin.e_barang', compact('Barang','Category','Store'));
    }

    public function barang_e(Request $request)
    {
    	$request->validate([
    		'nama_barang' => 'required',
    		'deskripsi' => 'required',
    		'stok' => 'required|min:1|max:3',
    		'harga' => 'required',
    		'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg',
    		'store_id' => 'required',
    		'category_id' => 'required',
    	]);

    	if ($request->gambar !=  null) {
    		$delete = Item::find($request->id);
    		File::delete(public_path('image/'.$delete->gambar));

    		$filepath = uniqid().'.'.$request->gambar->extension();  
    		$request->gambar->move(public_path('image'), $filepath);
    	}

    	Item::find($request->id)
    	->update([
    		'nama_barang' => $request->nama_barang,
    		'deskripsi' => $request->deskripsi,
    		'stok' => $request->stok,
    		'harga' => $request->harga,
    		'gambar' => $request->gambar == null ? Item::find($request->id)->gambar : $filepath,
    		'store_id' => $request->store_id,
    		'category_id' => $request->category_id,
    	]);
    	return redirect('/admin/barang')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_barang(Request $request)
    {

    	$delete = Item::find($request->id);
    	File::delete(public_path('image/'.$delete->gambar));
    	Item::destroy($request->id);
    	return redirect('/admin/barang')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_barang(Request $request)
    {
        //

    	$validatedData = $request->validate([
    		'nama_barang' => 'required',
    		'deskripsi' => 'required',
    		'stok' => 'required|min:1|max:3',
    		'harga' => 'required',
    		'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
    		'store_id' => 'required',
    		'category_id' => 'required',   
    	],
    	[
    		'store_id.required'=> 'Field Nama Toko harus diisi.',
    		'category_id.required'=> 'Field Kategori harus diisi.',
    		'gambar.required' => 'Gambar Tidak Boleh Kosong',
    		'gambar.image' => 'Upload Harus Berupa Gambar',
    		'gambar.mimes' => 'Format Hanya jpeg,png,gif,svg',
    		'gambar.max' => 'Maksimal Ukuran Hanya 2048 mb',
    	]);

    	$filepath = uniqid().'.'.$request->gambar->extension();  
    	$request->gambar->move(public_path('image'), $filepath);

    	Item::create([
    		'nama_barang' => $request->nama_barang,
    		'deskripsi' => $request->deskripsi,
    		'stok' => $request->stok,
    		'harga' => $request->harga,
    		'gambar' => $filepath,
    		'store_id' => $request->store_id,
    		'category_id' => $request->category_id,
    	]);

    	return redirect('/admin/barang')->with('status', 'Data Berhasil Ditambahkan');
    }





    // Crud Blog
    public function t_blog()
    {
    	return view('admin.t_blog');
    }

    public function e_blog($blog)
    {
    	$blog = Blog::find($blog);
    	return view('admin.e_blog', compact('blog'));
    }

    public function blog_e(Request $request)
    {
    	$request->validate([
    		'judul' => 'required',
    		'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg',
    		'deskripsi' => 'required',
    	]);

    	if ($request->gambar !=  null) {
    		$delete = Blog::find($request->id);
    		File::delete(public_path('image/'.$delete->gambar));

    		$filepath = uniqid().'.'.$request->gambar->extension();  
    		$request->gambar->move(public_path('image'), $filepath);
    	}

    	Blog::find($request->id)
    	->update([
    		'judul' => $request->judul,
    		'deskripsi' => $request->deskripsi,
    		'gambar' => $request->gambar == null ? Blog::find($request->id)->gambar : $filepath,
            'created_at' => null,
            'updated_at' => date("Y-m-d H:i:s")
        ]);
    	return redirect('/admin/blog')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_blog(Request $request)
    {
    	$delete = Blog::find($request->id);
    	File::delete(public_path('image/'.$delete->gambar));
    	Blog::destroy($request->id);
    	return redirect('/admin/blog')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_blog(Request $request)
    {
        //
    	$request->validate([
    		'judul' => 'required',
    		'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
    		'deskripsi' => 'required',
    	]);

    	$filepath = uniqid().'.'.$request->gambar->extension();  
    	$request->gambar->move(public_path('image'), $filepath);

    	Blog::create([
    		'judul' => $request->judul,
    		'deskripsi' => $request->deskripsi,
    		'gambar' => $filepath,
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => null
        ]);

    	return redirect('/admin/blog')->with('status', 'Data Berhasil Ditambahkan');
    }





    // Crud Iklan
    public function t_iklan()
    {
    	$Store = Store::all();
    	return view('admin.t_iklan',compact('Store'));
    }

    public function e_iklan($toko)
    {
    	$toko = Store::find($toko);
    	return view('admin.e_iklan', compact('toko'));
    }

    public function iklan_e(Request $request)
    {

    	$request->validate([
    		'link_iklan' => 'required',
            'iklan' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);

    	if ($request->iklan !=  null) {
    		$delete = Store::find($request->id);
    		File::delete(public_path('image/'.$delete->iklan));

    		$filepath = uniqid().'.'.$request->iklan->extension();  
    		$request->iklan->move(public_path('image'), $filepath);
    	}

    	Store::find($request->id)
    	->update([
            'link_iklan' => $request->link_iklan,
            'iklan' => $request->iklan == null ? Store::find($request->id)->iklan : $filepath,
        ]);
    	return redirect('/admin/iklan')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_iklan(Request $request)
    {
    	$delete = Store::find($request->id);
    	File::delete(public_path('image/'.$delete->iklan));
    	Store::find($request->id)
    	->update([
    		'iklan' => '',
            'link_iklan' => ''
        ]);
    	return redirect('/admin/iklan')->with('status', 'Data Berhasil Dihapus');
    }




    // Crud Kategori
    public function t_kategori()
    {
    	return view('admin.t_kategori');
    }

    public function e_kategori($category)
    {
    	$category = Category::find($category);
    	return view('admin.e_kategori', compact('category'));
    }

    public function kategori_e(Request $request)
    {

    	$request->validate([
    		'nama_kategori' => 'required',
    	]);
    	Category::where('id', $request->id)
    	->update([
    		'nama_kategori' => $request->nama_kategori,
    	]);
    	return redirect('/admin/kategori')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_kategori(Request $request)
    {

    	Category::destroy($request->id);
    	return redirect('/admin/kategori')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_kategori(Request $request)
    {
        //
    	$request->validate([
    		'nama_kategori' => 'required',
    	]);

    	Category::create($request->all());
    	return redirect('/admin/kategori')->with('status', 'Data Berhasil Ditambahkan');
    }




    // Crud Tanya
    public function t_tanya()
    {
    	return view('admin.t_tanya');
    }

    public function e_tanya($asked)
    {
    	$asked = Asked::find($asked);
    	return view('admin.e_tanya', compact('asked'));
    }

    public function tanya_e(Request $request)
    {

    	$request->validate([
    		'judul' => 'required',
    		'deskripsi' => 'required',
    	]);
    	Asked::where('id', $request->id)
    	->update([
    		'judul' => $request->judul,
    		'deskripsi' => $request->deskripsi,
    	]);
    	return redirect('/admin/tanya')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_tanya(Request $request)
    {

    	Asked::destroy($request->id);
    	return redirect('/admin/tanya')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_tanya(Request $request)
    {
        //
    	$request->validate([
    		'judul' => 'required',
    		'deskripsi' => 'required',
    	]);

    	Asked::create($request->all());
    	return redirect('/admin/tanya')->with('status', 'Data Berhasil Ditambahkan');
    }






    // Crud Toko
    public function t_toko()
    {
    	return view('admin.t_toko');
    }

    public function e_toko($toko)
    {
    	$toko = Store::find($toko);
    	return view('admin.e_toko', compact('toko'));
    }

    public function toko_e(Request $request)
    {

    	$request->validate([
    		'nama_toko' => 'required',
    		'logo' => 'image|mimes:jpeg,png,jpg,gif,svg',
    		'no_wa' => 'required|min:10|max:15',
    	]);

    	if ($request->logo !=  null) {
    		$delete = Store::find($request->id);
    		File::delete(public_path('image/'.$delete->logo));

    		$filepath = uniqid().'.'.$request->logo->extension();  
    		$request->logo->move(public_path('image'), $filepath);
    	}

    	Store::find($request->id)
    	->update([
    		'nama_toko' => $request->nama_toko,
    		'no_wa' => $request->no_wa,
    		'logo' => $request->logo == null ? Store::find($request->id)->logo : $filepath,
    	]);
    	return redirect('/admin/toko')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_toko(Request $request)
    {
        $delete = Store::find($request->id);
    	if ($delete->id == 1) {
    		return redirect('/admin/toko')->with('Gagal', 'Data Tidak Berhasil Dihapus');
    	} else {
            $deleteimage = Item::where('store_id',$request->id)->get();
            foreach($deleteimage as $result) {
            File::delete(public_path('image/' . $result->gambar));
        }
    		File::delete(public_path('image/'.$delete->logo));
    		Store::destroy($request->id);
    		return redirect('/admin/toko')->with('status', 'Data Berhasil Dihapus');
    	}
    }

    public function tambah_toko(Request $request)
    {
        // dd($request->no_wa);
    	$validatedData = $request->validate([
    		'nama_toko' => 'required',
    		'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
    		'no_wa' => 'required|min:10|max:15',    
    	],
    	[
            'nama_toko.required'=> 'Nama Toko Di boleh Kosong', // custom message
            'no_wa.required'=> 'Nomor Toko Tidak Boleh Kosong', // custom message
            'logo.required' => 'Gambar Tidak Boleh Kosong',
            'logo.image' => 'Upload Harus Berupa Gambar',
            'logo.mimes' => 'Format Hanya jpeg,png,gif,svg',
            'logo.max' => 'Maksimal Ukuran Hanya 2048 mb',
        ]);

    	$filepath = uniqid().'.'.$request->logo->extension();  
    	$request->logo->move(public_path('image'), $filepath);

    	Store::create([
    		'nama_toko' => $request->nama_toko,
    		'no_wa' => $request->no_wa,
    		'logo' => $filepath,
    	]);

    	return redirect('/admin/toko')->with('status', 'Data Berhasil Ditambahkan');
    }








    // Crud Config
    public function t_config()
    {
    	return view('admin.t_config');
    }

    public function e_config($config)
    {
    	$config = Configuration::find($config);
    	return view('admin.e_config', compact('config'));
    }

    public function config_e(Request $request)
    {

    	$request->validate([
    		'deskripsi' => 'required',
    		'icon' => 'image|mimes:jpeg,png,jpg,gif,svg',
    		'logo' => 'image|mimes:jpeg,png,jpg,gif,svg',
    		'alamat' => 'required',
            'maps' => 'required',
            'no_contact' => 'required|min:10|max:15',
            'email' => 'required|email',
        ]);

    	if ($request->icon !=  null) {
    		$delete = Configuration::find($request->id);
    		File::delete(public_path('image/'.$delete->icon));

    		$filepath = uniqid().'.'.$request->icon->extension();  
    		$request->icon->move(public_path('image'), $filepath);
    	}

    	if ($request->logo !=  null) {
    		$delete = Configuration::find($request->id);
    		File::delete(public_path('image/'.$delete->logo));

    		$filepath2 = uniqid().'.'.$request->logo->extension();  
    		$request->logo->move(public_path('image'), $filepath2);
    	}

    	Configuration::find($request->id)
    	->update([
    		'deskripsi' => $request->deskripsi,
    		'icon' => $request->icon == null ? Configuration::find($request->id)->icon : $filepath,
    		'logo' => $request->logo == null ? Configuration::find($request->id)->logo : $filepath2,
    		'alamat' => $request->alamat,
            'maps' => $request->maps,
            'no_contact' => $request->no_contact,
            'email' => $request->email,
        ]);
    	return redirect('/admin/configuration')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_config(Request $request)
    {

    	$delete = Configuration::find($request->id);
    	File::delete(public_path('image/'.$delete->icon));
    	File::delete(public_path('image/'.$delete->logo));
    	Configuration::destroy($request->id);
    	return redirect('/admin/configuration')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_config(Request $request)
    {
        // dd($request->no_wa);
    	$validatedData = $request->validate([
    		'deskripsi' => 'required',
    		'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
    		'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
    		'alamat' => 'required',
            'maps' => 'required',
            'no_contact' => 'required|min:10|max:15',
            'email' => 'required|email',
        ],
        [
            'deskripsi.required'=> 'Deskripsi Tidak Boleh Kosong', // custom message
            'alamat.required'=> 'Alamat Di boleh Kosong', // custom message
            'maps.required'=> 'Link Maps Di boleh Kosong', // custom message
            'icon.required' => 'Gambar Tidak Boleh Kosong',
            'icon.image' => 'Upload Harus Berupa Gambar',
            'icon.mimes' => 'Format Hanya jpeg,png,gif,svg',
            'icon.max' => 'Maksimal Ukuran Hanya 2048 mb',
            'logo.required' => 'Gambar Tidak Boleh Kosong',
            'logo.image' => 'Upload Harus Berupa Gambar',
            'logo.mimes' => 'Format Hanya jpeg,png,gif,svg',
            'logo.max' => 'Maksimal Ukuran Hanya 2048 mb',
        ]);

    	$filepath = uniqid().'.'.$request->icon->extension();  
    	$request->icon->move(public_path('image'), $filepath);

    	$filepath2 = uniqid().'.'.$request->logo->extension();  
    	$request->logo->move(public_path('image'), $filepath2);

    	Configuration::create([
    		'deskripsi' => $request->deskripsi,
    		'icon' => $filepath,
    		'logo' => $filepath2,
    		'alamat' => $request->alamat,
            'maps' => $request->maps,
            'no_contact' => $request->no_contact,
            'email' => $request->email,
        ]);

    	return redirect('/admin/configuration')->with('status', 'Data Berhasil Ditambahkan');
    }





    // Crud About
    public function t_about()
    {
        return view('admin.t_about');
    }

    public function e_about($about)
    {
        $about = About::find($about);
        return view('admin.e_about', compact('about'));
    }

    public function about_e(Request $request)
    {

        $request->validate([
            'nama_toko' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg',
            'deskripsi' => 'required',
        ]);

        if ($request->gambar !=  null) {
            $delete = About::find($request->id);
            File::delete(public_path('image/'.$delete->gambar));

            $filepath = uniqid().'.'.$request->gambar->extension();  
            $request->gambar->move(public_path('image'), $filepath);
        }

        About::find($request->id)
        ->update([
            'nama_toko' => $request->nama_toko,
            'gambar' => $request->gambar == null ? About::find($request->id)->gambar : $filepath,
            'deskripsi' => $request->deskripsi,
        ]);
        return redirect('/admin/about')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_about(Request $request)
    {

        $delete = About::find($request->id);
        File::delete(public_path('image/'.$delete->gambar));
        File::delete(public_path('image/'.$delete->logo));
        About::destroy($request->id);
        return redirect('/admin/about')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_about(Request $request)
    {
        // dd($request->no_wa);
        $validatedData = $request->validate([
            'nama_toko' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'deskripsi' => 'required',
        ],
        [
            'nama_toko.required'=> 'Nama Toko Di boleh Kosong', // custom message
            'deskripsi.required'=> 'Nama Toko Di boleh Kosong', // custom message
            'gambar.required' => 'Gambar Tidak Boleh Kosong',
            'gambar.image' => 'Upload Harus Berupa Gambar',
            'gambar.mimes' => 'Format Hanya jpeg,png,gif,svg',
            'gambar.max' => 'Maksimal Ukuran Hanya 2048 mb',
        ]);

        $filepath = uniqid().'.'.$request->gambar->extension();  
        $request->gambar->move(public_path('image'), $filepath);

        About::create([
            'nama_toko' => $request->nama_toko,
            'gambar' => $filepath,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/admin/about')->with('status', 'Data Berhasil Ditambahkan');
    }

    public function h_kritik(Request $request)
    {
        Critic::destroy($request->id);
        return redirect('/admin/kritik')->with('status', 'Data Berhasil Dihapus');
    }







// Crud Slider
    public function t_slider()
    {
        return view('admin.t_slider');
    }

    public function e_slider($slider)
    {
        $slider = Slider::find($slider);
        return view('admin.e_slider', compact('slider'));
    }

    public function slider_e(Request $request)
    {
        $request->validate([
            'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        if ($request->gambar !=  null) {
            $delete = Slider::find($request->id);
            File::delete(public_path('image/'.$delete->gambar));

            $filepath = uniqid().'.'.$request->gambar->extension();  
            $request->gambar->move(public_path('image'), $filepath);
        }

        Slider::find($request->id)
        ->update([
            'gambar' => $request->gambar == null ? Slider::find($request->id)->gambar : $filepath,
            'created_at' => null,
            'updated_at' => date("Y-m-d H:i:s")
        ]);
        return redirect('/admin/slider')->with('status', 'Data Berhasil Dirubah');
    }

    public function h_slider(Request $request)
    {
        $delete = Slider::find($request->id);
        File::delete(public_path('image/'.$delete->gambar));
        Slider::destroy($request->id);
        return redirect('/admin/slider')->with('status', 'Data Berhasil Dihapus');
    }

    public function tambah_slider(Request $request)
    {
        //
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        $filepath = uniqid().'.'.$request->gambar->extension();  
        $request->gambar->move(public_path('image'), $filepath);

        Slider::create([
            'gambar' => $filepath,
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => null
        ]);

        return redirect('/admin/slider')->with('status', 'Data Berhasil Ditambahkan');
    }

}


        // $validatedData = $request->validate([
        //     'nama_barang' => 'required',
        //     'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        //     'no_wa' => 'required|min:10|max:15|numeric',    
        // ],
        // [
        //     'nama_toko.required'=> 'Nama Toko Di boleh Kosong',
        //     'no_wa.required'=> 'Nomor Toko Tidak Boleh Kosong',
        //     'gambar.required' => 'Gambar Tidak Boleh Kosong',
        //     'gambar.image' => 'Upload Harus Berupa Gambar',
        //     'gambar.mimes' => 'Format Hanya jpeg,png,gif,svg',
        //     'gambar.max' => 'Maksimal Ukuran Hanya 2048 mb',
        // ]);