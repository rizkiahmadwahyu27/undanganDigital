<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Kehadiran;
use App\Models\OrderUndangan;
use App\Models\Pesan;
use App\Models\Story;
use App\Models\Undangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Undangan2DController extends Controller
{
    public function undangan1(){

        return view('Undangan2D.undangan1');
    }

    // LIST DATA
    public function index()
    {
        $data_undangan = Undangan::latest()->paginate(10);
        return view('Admin.create_undangans', compact('data_undangan'));
    }

    
    // SIMPAN DATA
    public function store(Request $request)
    {
        
     // Pastikan import ini di atas

// ... di dalam fungsi controller ...

    DB::transaction(function () use ($request) {
        // 1. UPLOAD FOTO
        $fotoCoverPath = $request->hasFile('foto_cover') 
            ? $request->file('foto_cover')->store('covers', 'public') : null;
        $fotoFooterPath = $request->hasFile('foto_footer') 
            ? $request->file('foto_footer')->store('footers', 'public') : null;

        $fotoMempelaiPria = $request->hasFile('foto_mempelai_pria') 
            ? $request->file('foto_mempelai_pria')->store('mempelai_pria', 'public') : null;

        $fotoMempelaiWanita = $request->hasFile('foto_mempelai_wanita') 
            ? $request->file('foto_mempelai_wanita')->store('mempelai_wanita', 'public') : null;
        $fotoBackground = $request->hasFile('background') 
            ? $request->file('background')->store('background', 'public') : null;

        $galleryPaths = [];

        if($request->hasFile('gallery')) {

            foreach($request->file('gallery') as $file) {

            $path = $file->store('gallery', 'public'); // simpan di storage/app/public/gallery

            $galleryPaths[] = $path;

            }

        }
        $bunga_kiri_atas = [];

        if($request->hasFile('bunga_kiri_atas')) {

            foreach($request->file('bunga_kiri_atas') as $file) {

            $path = $file->store('bunga_kiri_atas', 'public'); // simpan di storage/app/public/bunga_kiri_atas

            $bunga_kiri_atas[] = $path;

            }

        }

        $bunga_kanan_atas = [];

        if($request->hasFile('bunga_kanan_atas')) {

            foreach($request->file('bunga_kanan_atas') as $file) {

            $path = $file->store('bunga_kanan_atas', 'public'); // simpan di storage/app/public/bunga_kanan_atas

            $bunga_kanan_atas[] = $path;

            }

        }

        $bunga_kiri_tengah = [];

        if($request->hasFile('bunga_kiri_tengah')) {

            foreach($request->file('bunga_kiri_tengah') as $file) {

            $path = $file->store('bunga_kiri_tengah', 'public'); // simpan di storage/app/public/bunga_kiri_tengah

            $bunga_kiri_tengah[] = $path;

            }

        }

        $bunga_kanan_tengah = [];

        if($request->hasFile('bunga_kanan_tengah')) {

            foreach($request->file('bunga_kanan_tengah') as $file) {

            $path = $file->store('bunga_kanan_tengah', 'public'); // simpan di storage/app/public/bunga_kanan_tengah

            $bunga_kanan_tengah[] = $path;

            }

        }

        $bunga_kiri_bawah = [];

        if($request->hasFile('bunga_kiri_bawah')) {

            foreach($request->file('bunga_kiri_bawah') as $file) {

            $path = $file->store('bunga_kiri_bawah', 'public'); // simpan di storage/app/public/bunga_kiri_bawah

            $bunga_kiri_bawah[] = $path;

            }

        }

        $bunga_kanan_bawah = [];

        if($request->hasFile('bunga_kanan_bawah')) {

            foreach($request->file('bunga_kanan_bawah') as $file) {

            $path = $file->store('bunga_kanan_bawah', 'public'); // simpan di storage/app/public/bunga_kanan_bawah

            $bunga_kanan_bawah[] = $path;

            }

        }

        $file = $request->file('soundtrack');

        $namaFile = time().'.'.$file->getClientOriginalExtension();

        $file->storeAs('soundtrack', $namaFile, 'public');


        // 2. LOGIKA KODE PESAN (Disederhanakan)
        $kode_pesan = OrderUndangan::count() + 1;
        $slug = Str::slug($request->nama_mempelai_pria . ' ' . $request->nama_mempelai_wanita);
        // 3. SIMPAN DATA UNDANGAN
        OrderUndangan::create([
            'kode_pesan'          => $kode_pesan,
            'slug'                => $slug,
            'template'            => $request->template,
            'jenis_undangan'      => $request->jenis_undangan,
            'judul_undangan'      => $request->judul_undangan,
            'subjudul1_undangan'  => $request->subjudul1_undangan,
            'subjudul2_undangan'  => $request->subjudul2_undangan,
            'hastag'              => $request->hastag,
            'nama_mempelai_wanita'=> $request->nama_mempelai_wanita,
            'fb_mempelai_wanita'  => $request->fb_mempelai_wanita,
            'ig_mempelai_wanita'  => $request->ig_mempelai_wanita,
            'nama_mempelai_pria'  => $request->nama_mempelai_pria,
            'fb_mempelai_pria'    => $request->fb_mempelai_pria,
            'ig_mempelai_pria'    => $request->ig_mempelai_pria,
            'nama_ayah_pria'      => $request->nama_ayah_pria,
            'nama_ibu_pria'       => $request->nama_ibu_pria,
            'nama_ayah_wanita'    => $request->nama_ayah_wanita,
            'nama_ibu_wanita'     => $request->nama_ibu_wanita,
            'pria_anak_ke'        => $request->pria_anak_ke,
            'wanita_anak_ke'      => $request->wanita_anak_ke,
            'tgl_akad'            => $request->tgl_akad,
            'tgl_resepsi'         => $request->tgl_resepsi,
            'alamat_akad'         => $request->lokasi_akad,
            'alamat_resepsi'      => $request->lokasi_resepsi,
            'maps_akad'           => $request->maps_akad,
            'maps_resepsi'        => $request->maps_resepsi,
            'alamat_kirim_hadiah' => $request->alamat_kirim_hadiah,
            'dompet_digital'           => $request->dompet_digital,
        ]);

        // 4. SIMPAN DATA IMAGE
        Image::create([
            'kode_pesan'           => $kode_pesan,
            'slug'                 => $slug,
            'foto_cover'           => $fotoCoverPath,
            'foto_footer'           => $fotoFooterPath,
            // Gunakan json_encode agar array gallery bisa masuk ke database string/text
            'gallery'              => $galleryPaths, 
            'foto_mempelai_wanita' => $fotoMempelaiWanita, // Perbaikan nama variabel
            'foto_mempelai_pria'   => $fotoMempelaiPria,   // Perbaikan nama 
            'soundtrack'           => $namaFile,
            'background'            => $fotoBackground,
            'bunga_kiri_atas'       => $bunga_kiri_atas,
            'bunga_kanan_atas'       => $bunga_kanan_atas,
            'bunga_kiri_tengah'       => $bunga_kiri_tengah,
            'bunga_kanan_tengah'       => $bunga_kanan_tengah,
            'bunga_kiri_bawah'       => $bunga_kiri_bawah,
            'bunga_kanan_bawah'       => $bunga_kanan_bawah,
        ]);

        //stroi
        Story::create([
            'kode_pesan'        => $kode_pesan,
            'slug'              => $slug,
            'tgl_stori_1'              => $request->tgl_stori_1,
            'tgl_stori_2'              => $request->tgl_stori_2,
            'tgl_stori_3'              => $request->tgl_stori_3,
            'tgl_stori_4'              => $request->tgl_stori_4,
            'tgl_stori_5'              => $request->tgl_stori_5,
            'tgl_stori_6'              => $request->tgl_stori_6,
            'story_1'              => $request->story_1,
            'story_2'              => $request->story_2,
            'story_3'              => $request->story_3,
            'story_4'              => $request->story_4,
            'story_5'              => $request->story_5,
            'story_6'              => $request->story_6,
        ]);
    });

        return redirect()->route('admin.data_order')->with('success', 'Undangan berhasil dibuat');
    }


    //kirim pesan
public function kirim_pesan(Request $request)
    {
        // 1. Validasi semua data yang masuk dengan ketat
        $validated = $request->validate([
            'slug' => 'required|string',
            'kode_pesan' => 'required|string',
            'nama' => 'required|string|max:255',
            'pesan' => 'required|string',
            'konfirmasi_kehadiran' => 'required', // sesuaikan rule-nya (misal: in:hadir,tidak_hadir)
        ]);

        // 2. Gunakan DB Transaction untuk keamanan data ganda/setengah tersimpan
        DB::beginTransaction();

        try {
            // Simpan ke tabel Pesan
            Pesan::create([
                'slug' => $validated['slug'],
                'kode_pesan' => $validated['kode_pesan'],
                'nama' => $validated['nama'],
                'pesan' => $validated['pesan']
            ]);

            // Simpan ke tabel Kehadiran
            Kehadiran::create([
                'slug' => $validated['slug'],
                'kode_pesan' => $validated['kode_pesan'],
                'nama' => $validated['nama'],
                'konfirmasi_kehadiran' => $request->konfirmasi_kehadiran,
            ]);

            // Jika semua aman, commit ke database
            DB::commit();

            return back()->with('success', 'Pesan dan konfirmasi kehadiran berhasil dikirim!');

        } catch (\Exception $e) {
            // Jika ada satu saja yang error, batalkan semua perubahan di database
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
}
    public function konfirmasi_kehadiran(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Kehadiran::create([
            'kode_pesan' => $request->kode_pesan,
            'slug' => $request->slug,
            'nama' => $request->nama,
            'konfirmasi_kehadiran' => $request->konfirmasi_kehadiran,
        ]);

       return back()->with('success', 'Pesan berhasil dikirim');
    }


    // FORM EDIT
    public function edit(Undangan $undangan)
    {
        return view('admin.undangan.edit', compact('undangan'));
    }

    // UPDATE DATA
    public function update(Request $request, Undangan $undangan)
    {
        dd($request->all);

        if ($request->hasFile('foto_cover')) {
            $fotoCoverPath = $request->file('foto_cover')->store('covers', 'public');
        } else {
            $fotoCoverPath = $undangan->foto_cover;
        }

        $undangan->update([
            'jenis_undangan'      => $request->jenis_undangan,
            'judul_undangan'      => $request->judul_undangan,
            'subjudul1_undangan'  => $request->subjudul1_undangan,
            'subjudul2_undangan'  => $request->subjudul2_undangan,
            'hastag'              => $request->hastag,

            'nama_pria' => $request->nama_pria,
            'nama_ayah_mempelai_pria' => $request->nama_ayah_mempelai_pria,
            'nama_ibu_mempelai_pria' => $request->nama_ibu_mempelai_pria,
            'mempelai_pria_anak_ke' => $request->mempelai_pria_anak_ke,

            'nama_wanita' => $request->nama_wanita,
            'nama_ayah_mempelai_wanita' => $request->nama_ayah_mempelai_wanita,
            'nama_ibu_mempelai_wanita' => $request->nama_ibu_mempelai_wanita,
            'mempelai_wanita_anak_ke' => $request->mempelai_wanita_anak_ke,

            'tanggal_acara' => $request->tanggal_acara,
            'lokasi' => $request->lokasi,
            'maps_url' => $request->maps_url,

            'foto_cover' => $fotoCoverPath,

            'gallery' => json_decode($request->gallery, true),
            'video_url' => $request->video_url,
            'rekening' => json_decode($request->rekening, true),

            'rsvp_enabled' => $request->has('rsvp_enabled'),
            'template' => $request->template,
            'sections' => json_decode($request->sections, true),
        ]);

        return redirect()->route('admin.undangan.index')->with('success', 'Data berhasil diperbarui');
    }

    // DELETE DATA
    public function destroy(Undangan $undangan)
    {
        $undangan->delete();
        return back()->with('success', 'Undangan berhasil dihapus');
    }


    //template floral

    public function undangan2(){
        return view('Undangan2D.undangan2');
    }

    public function undangan3(){
        return view('Undangan2D.undangan3');
    }

    public function contoh_undangan(){
        return view('Undangan3D.undangan1');
    }
}
