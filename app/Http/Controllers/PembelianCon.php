<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PembelianCon extends Controller
{
    // ── METHOD LAMA (tidak diubah sama sekali) ──
    public function storeinput(Request $request)
    {
        $data = DB::table('pembelians')->count();
        $result = $data + 1;

        DB::table('pembelians')->insert([
            'kode_pembelian' => 'P-' . $request->kodeproduk . '-' . Auth::user()->id . $result,
            'produk_id' => $request->kodeproduk,
            'banyak' => $request->banyak,
            'bayar' => $request->harga * $request->banyak,
            'user_id' => Auth::user()->id,
            'status' => 'Verifikasi',
        ]);

        return redirect('/admin/pembelians');
    }

    // ── METHOD BARU untuk checkout keranjang ──
    public function storeKeranjang(Request $request)
    {
        // DEBUG: uncomment baris ini, lalu klik Konfirmasi di browser
        // Kalau muncul data array → form berhasil POST, masalah di insert
        // Kalau redirect ke login  → middleware / CSRF bermasalah
        // dd($request->all());

        $items = json_decode($request->keranjang_items, true);

        if (!$items || count($items) === 0) {
            return redirect()->back()->with('error', 'Keranjang kosong.');
        }

        foreach ($items as $item) {
            $data = DB::table('pembelians')->count();
            $result = $data + 1;

            DB::table('pembelians')->insert([
                'kode_pembelian' => 'P-' . $item['id'] . '-' . Auth::user()->id . $result,
                'produk_id' => $item['id'],
                'banyak' => $item['qty'],
                'bayar' => $item['harga'] * $item['qty'],
                'user_id' => Auth::user()->id,
                'status' => 'Verifikasi',
            ]);
        }

        return redirect('/admin/pembelians');
    }
}
