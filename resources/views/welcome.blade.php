@extends('layouts.app')

@push('head')
@auth
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
@endauth
@endpush

@section('content')
@guest
    {{-- TAMPILAN SEBELUM LOGIN: INFO LOGIN DI ATAS, SISANYA INFORMASI SAJA --}}
    <section class="bg-gradient-to-b from-sky-100 via-sky-50/40 to-white border-b border-sky-100">
        <div class="max-w-4xl mx-auto px-4 py-14 text-center">
            <p class="text-xs sm:text-sm font-semibold text-sky-700 bg-sky-100/90 inline-block px-4 py-1.5 rounded-full">
                Perlu login terlebih dahulu untuk melihat peta, pilihan wisma, dan fitur lengkap.
            </p>

            <h1 class="mt-4 text-3xl md:text-5xl font-extrabold tracking-tight text-slate-800">
                Menginap nyaman di <span class="text-sky-600">Pekanbaru</span>
            </h1>
            <p class="mt-4 text-slate-600 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
                WismaPku menghadirkan informasi seputar wisma di Pekanbaru—mulai dari lokasi strategis, tipe kamar dan fasilitas, hingga kemudahan transaksi dengan QRIS atau transfer bank.
            </p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 py-12 mb-8">
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-sky-100 bg-white p-5">
                <h2 class="font-bold text-slate-800">Lokasi & Sebaran</h2>
                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                    Membantu Anda mengenal pilihan wisma di berbagai area Kota Pekanbaru sesuai kebutuhan perjalanan.
                </p>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-white p-5">
                <h2 class="font-bold text-slate-800">Fasilitas & Kamar</h2>
                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                    Menyajikan gambaran fasilitas, tipe kamar, foto, serta ulasan agar lebih mudah menentukan pilihan.
                </p>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-white p-5">
                <h2 class="font-bold text-slate-800">Pembayaran Mudah</h2>
                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                    Mendukung pembayaran melalui QRIS maupun transfer bank dengan alur pemesanan yang jelas.
                </p>
            </div>
        </div>
    </section>
@else
    {{-- TAMPILAN SETELAH LOGIN: INFO SINGKAT WISMA TERDAFTAR, PETA & PILIHAN WISMA --}}
    <section class="bg-gradient-to-b from-sky-100 to-white">
        <div class="max-w-6xl mx-auto px-4 pt-14 pb-20 text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-800">Menginap nyaman di <span class="text-sky-600">Pekanbaru</span></h1>
            <p class="mt-3 text-slate-600 max-w-xl mx-auto">Pilih wisma terverifikasi, lihat lokasinya di peta, dan pesan langsung dengan pembayaran QRIS atau transfer bank.</p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 -mt-10">
        <div class="bg-white rounded-2xl shadow-lg shadow-sky-100 border border-sky-100 px-5 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm shrink-0">
                <span class="text-slate-400 block text-xs">Wisma terdaftar</span>
                <strong class="text-slate-800 font-extrabold">{{ $wismas->count() }} lokasi</strong>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @forelse ($wismas as $w)
                    <a href="{{ route('wisma.show', $w) }}" class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs sm:text-sm font-semibold transition">
                        {{ $w->name }}
                    </a>
                @empty
                    <span class="text-sm text-slate-500">Belum ada wisma terdaftar.</span>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PETA --}}
    <section id="peta" class="max-w-6xl mx-auto px-4 mt-12 scroll-mt-24">
        <div class="flex items-end justify-between mb-4">
            <div>
                <h2 class="text-2xl font-extrabold">Peta wisma di Pekanbaru</h2>
                <p class="text-sm text-slate-500">Klik pin untuk melihat foto, harga, dan rating.</p>
            </div>
            <span class="text-sm text-slate-500">{{ $markers->count() }} lokasi</span>
        </div>
        <div id="map" class="h-[420px] rounded-2xl border border-sky-100 shadow-sm z-0"></div>
    </section>

    {{-- DAFTAR --}}
    <section id="daftar-wisma" class="max-w-6xl mx-auto px-4 mt-14 mb-16 scroll-mt-24">
        <h2 class="text-2xl font-extrabold mb-4">Wisma tersedia <span class="text-slate-400 font-semibold text-lg">({{ $wismas->count() }})</span></h2>
        @if ($wismas->isEmpty())
            <div class="rounded-2xl border border-sky-100 bg-sky-50 text-center text-slate-500 py-14">Belum ada wisma tersedia saat ini.</div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($wismas as $w)
                    <a href="{{ route('wisma.show', $w) }}" class="group rounded-2xl overflow-hidden border border-sky-100 bg-white hover:shadow-lg hover:shadow-sky-100 transition">
                        <div class="h-48 overflow-hidden bg-sky-50">
                            <img src="{{ $w->image_url ?: asset('images/wisma/wisma2.webp') }}" alt="{{ $w->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between gap-2">
                                <h3 class="font-bold leading-snug">{{ $w->name }}</h3>
                                <span class="text-sm font-semibold text-amber-500 whitespace-nowrap">★ {{ $w->reviews->count() ? number_format($w->avg_rating, 1) : 'Baru' }}</span>
                            </div>
                            <p class="text-sm text-slate-500 mt-0.5">{{ $w->street }}</p>
                            <p class="mt-3 text-sky-600 font-extrabold">{{ $w->min_price ? 'Rp ' . number_format($w->min_price, 0, ',', '.') : '–' }} <span class="text-xs font-medium text-slate-500">/ malam</span></p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endguest
@endsection

@push('scripts')
@auth
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
const MARKERS = @json($markers);
const FALLBACK_IMG = @json(asset('images/wisma/wisma2.webp'));
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

const map = L.map('map', {maxBounds: [[0.3, 101.25], [0.7, 101.65]], minZoom: 11}).setView([0.5071, 101.4478], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);

const pin = L.divIcon({
    className: '',
    html: '<svg width="34" height="44" viewBox="0 0 34 44"><path d="M17 43C17 43 32 27 32 16A15 15 0 002 16c0 11 15 27 15 27z" fill="#0ea5e9" stroke="#fff" stroke-width="2"/><circle cx="17" cy="16" r="6" fill="#fff"/></svg>',
    iconSize: [34, 44], iconAnchor: [17, 43], popupAnchor: [0, -40]
});

const bounds = [];
MARKERS.forEach(m => {
    const rating = m.reviews ? `★ ${Number(m.rating).toFixed(1)} (${m.reviews} ulasan)` : 'Belum ada ulasan';
    L.marker([m.lat, m.lng], {icon: pin}).addTo(map).bindPopup(`
        <div style="width:210px;font-family:inherit">
            <img src="${esc(m.image || FALLBACK_IMG)}" alt="" style="width:100%;height:110px;object-fit:cover;border-radius:10px">
            <div style="font-weight:700;margin-top:8px">${esc(m.name)}</div>
            <div style="font-size:12px;color:#64748b">${esc(m.street)}</div>
            <div style="font-size:12px;color:#f59e0b;margin-top:2px">${rating}</div>
            <div style="color:#0284c7;font-weight:800;margin-top:4px">${rupiah(m.price)} <span style="font-weight:500;font-size:11px;color:#64748b">/ malam</span></div>
            <a href="${esc(m.url)}" style="display:block;text-align:center;margin-top:8px;background:#0ea5e9;color:#fff;padding:6px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none">Lihat detail</a>
        </div>`);
    bounds.push([m.lat, m.lng]);
});
if (bounds.length > 1) map.fitBounds(bounds, {padding: [40, 40], maxZoom: 15});
else if (bounds.length === 1) map.setView(bounds[0], 15);
</script>
@endauth
@endpush