<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::latest()->get();
        return view('backend.v_item.index', compact('items'));
    }

    public function create()
{
    $kategoris = \App\Models\Kategori::all(); // Ambil semua kategori
    return view('backend.v_item.create', compact('kategoris'));
}

    public function store(Request $request)
    {
        $data = $request->all();

        // Cek jika ada file gambar yang diupload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);
        return redirect()->route('backend.item.index')->with('success','Data berhasil ditambah');
    }

    public function show($id)
    {
        $item = Item::with('bids')->findOrFail($id);
        return view('backend.v_item.show', compact('item'));
    }

    public function edit($id)
{
    $item = Item::findOrFail($id);
    $kategoris = \App\Models\Kategori::all();
    return view('backend.v_item.edit', compact('item', 'kategoris'));
}

    public function update(Request $request, $id)
{
    $item = Item::findOrFail($id);

    // Ambil semua input dari form (termasuk kategori_id yang baru Anda tambah)
    $data = $request->all();

    // Logika upload gambar (tetap dipertahankan)
    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada
        if ($item->image) {
            Storage::delete('public/' . $item->image);
        }
        $data['image'] = $request->file('image')->store('items', 'public');
    }

    // Proses Update
    $item->update($data); // $data di sini sudah berisi kategori_id

    return redirect()->route('backend.item.index')->with('success', 'Data berhasil diperbarui');
}

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        
        // Hapus gambar fisik dari storage jika ada
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();
        return back()->with('success','Data dihapus');
    }
}