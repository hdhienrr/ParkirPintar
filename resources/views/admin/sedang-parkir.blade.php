@extends('layouts.app')

@use('App\Support\Format')

@section('label', 'Admin')
@section('judul', 'Semua booking')

@section('aksi-judul')
    @include('admin._tab-booking')
@endsection

@section('isi')
    @include('partials.pesan')

    <section class="panel">
        <div class="panel-kepala">
            <h2>{{ $daftar->count() }} kendaraan sedang parkir</h2>
            <span class="label" style="margin:0">Dari tanggal mana pun · biaya bila keluar sekarang</span>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-kartu" role="table">
                <thead role="rowgroup">
                <tr role="row">
                    <th role="columnheader">Kode booking</th>
                    <th role="columnheader">Plat</th>
                    <th role="columnheader">Slot</th>
                    <th role="columnheader">Masuk</th>
                    <th role="columnheader">Booking sampai</th>
                    <th role="columnheader" class="kanan">Durasi</th>
                    <th role="columnheader" class="kanan">Perkiraan biaya</th>
                    <th role="columnheader" class="kanan">Aksi</th>
                </tr>
                </thead>
                <tbody role="rowgroup">
                @forelse ($daftar as $baris)
                    @php($k = $baris['kendaraan'])
                    <tr role="row" @class(['baris-merah' => $baris['melewati_waktu']])>
                        <td role="cell" class="sel-judul">
                            @if ($k->booking)
                                <a href="{{ route('booking.show', $k->booking) }}" class="mono">{{ $k->booking->kode_booking }}</a>
                            @else
                                <span class="redup">tanpa booking</span>
                            @endif
                        </td>
                        <td role="cell" data-label="Plat" class="mono">{{ $k->plat }}</td>
                        <td role="cell" data-label="Slot"><span class="mono">{{ $k->slot->kode_slot }}</span> <span class="redup">{{ $k->slot->area->nama }}</span></td>
                        <td role="cell" data-label="Masuk" class="angka">{{ Format::waktuSingkat($k->waktu_masuk) }}</td>
                        <td role="cell" data-label="Booking sampai" class="angka">
                            {{ $k->booking ? Format::waktuSingkat($k->booking->waktu_selesai) : '-' }}
                            @if ($baris['melewati_waktu'])
                                <span class="label-merah">Melewati waktu</span>
                            @endif
                        </td>
                        <td role="cell" data-label="Durasi" class="kanan angka">{{ $baris['perkiraan'] ? Format::durasi($baris['perkiraan']['durasi_menit']) : '-' }}</td>
                        <td role="cell" data-label="Perkiraan biaya" class="kanan angka">{{ Format::rupiah($baris['perkiraan']['biaya'] ?? null) }}</td>
                        <td role="cell" class="sel-aksi kanan">
                            @if ($k->nomor_karcis)
                                <a href="{{ route('karcis.show', $k) }}" class="tombol tombol-kecil">Karcis</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr role="row"><td role="cell" colspan="8" class="kosong-data">Tidak ada kendaraan yang sedang parkir.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
