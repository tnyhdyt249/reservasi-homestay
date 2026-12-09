<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ReservationController extends Controller
{
    public function cekKetersediaan(Request $request)
    {
        $checkIn =$request->check_in;
        $checkOut =$request->check_out;

        if ($checkIn && $checkOut) {$request->validate([
                'check_in' => 'required|date|after_or_equal:today',
                'check_out' => 'required|date|after:check_in',
            ]);

            $bookedRoomIds = Reservation::whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->where(function ($query) use ($checkIn,$checkOut) {
                    $query->where('check_in_date', '<',$checkOut)
                          ->where('check_out_date', '>', $checkIn);
                })->pluck('room_id');

            $availableRooms = Room::where('status', 'tersedia')
                ->whereNotIn('id', $bookedRoomIds)
                ->get();
        } else {
            $availableRooms = Room::where('status', 'tersedia')->get();
        }

        return view('reservations.search', compact('availableRooms', 'checkIn', 'checkOut'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $isBooked = Reservation::where('room_id',$request->room_id)
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->where(function ($q) use ($request) {
                $q->where('check_in_date', '<',$request->check_out_date)
                  ->where('check_out_date', '>', $request->check_in_date);
            })->exists();

        if ($isBooked) {
            return back()->withErrors(['msg' => 'Maaf, kamar baru saja dipesan orang lain pada tanggal tersebut.']);
        }

        $room = Room::findOrFail($request->room_id);$in = Carbon::parse($request->check_in_date);$out = Carbon::parse($request->check_out_date);$malam = $in->diffInDays($out);

        Reservation::create([
            'kode_booking' => 'RSV-' . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_malam' => $malam,
            'total_harga' => $malam * $room->harga_per_malam,
            'status' => 'confirmed',
        ]);

        return redirect()->route('reservations.my')->with('success', 'Reservasi berhasil dibuat!');
    }

    public function myReservations()
    {
        $reservations = Reservation::with('room')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('reservations.my', compact('reservations'));
    }

    public function index()
    {
        $reservations = Reservation::with(['user', 'room'])->latest()->get();
        return view('reservations.index', compact('reservations'));
    }

    public function updateStatus(Request $request, Reservation$reservation)
    {
        $request->validate([
            'status' => 'required|in:confirmed,checked_in,checked_out,cancelled'
        ]);

        $reservation->update(['status' =>$request->status]);
        return back()->with('success', 'Status reservasi ' . $reservation->kode_booking . ' diperbarui menjadi ' .$request->status);
    }

    public function laporanOkupansi(Request $request)
    {
        $bulan =$request->bulan ?? date('m');
        $tahun =$request->tahun ?? date('Y');

        $totalKamar = Room::where('status', 'tersedia')->count();$jumlahHari = Carbon::createFromDate($tahun,$bulan, 1)->daysInMonth;
        $kapasitasMalamTotal = $totalKamar * $jumlahHari;

        $transaksi = Reservation::with(['room', 'user'])
            ->whereMonth('check_in_date', $bulan)
            ->whereYear('check_in_date', $tahun)
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->get();

        $totalMalamTerisi =$transaksi->sum('total_malam');
        $totalPendapatan =$transaksi->sum('total_harga');
        $tingkatOkupansi =$kapasitasMalamTotal > 0 
            ? round(($totalMalamTerisi / $kapasitasMalamTotal) * 100, 2) 
            : 0;

        if ($request->has('export_pdf')) {$pdf = Pdf::loadView('laporan.pdf', compact(
                'transaksi', 'bulan', 'tahun', 'totalKamar', 
                'totalMalamTerisi', 'tingkatOkupansi', 'totalPendapatan'
            ));
            return $pdf->download("Laporan_Okupansi_{$bulan}_{$tahun}.pdf");
        }

        return view('laporan.okupansi', compact(
            'transaksi', 'bulan', 'tahun', 'totalKamar', 
            'totalMalamTerisi', 'tingkatOkupansi', 'totalPendapatan'
        ));
    }
}