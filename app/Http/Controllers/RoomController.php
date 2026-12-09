<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|unique:rooms',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:50000',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:tersedia,perawatan',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|unique:rooms,nomor_kamar,' . $room->id,
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:50000',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:tersedia,perawatan',
        ]);

        if ($request->hasFile('foto')) {
            if ($room->foto) {
                Storage::disk('public')->delete($room->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->foto) {
            Storage::disk('public')->delete($room->foto);
        }
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil dihapus.');
    }
}