@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
  <section class="ap-hero">
    <div>
      <span class="pill">Berita &amp; Kegiatan</span>
      <h1>Artikel <em>sekolah</em> terbaru</h1>
      <p>Ikuti kegiatan, prestasi, dan pengumuman terbaru dari SMP Muhammadiyah 6 Surakarta.</p>
    </div>
  </section>

  <section class="ap-list">
    <form method="GET" action="{{ route('berita.index') }}" class="ap-chips">
      <a href="{{ route('berita.index') }}" class="ap-chip {{ request('kategori') ? '' : 'on' }}">Semua</a>
      @foreach($kategoris as $k)
        <a href="{{ route('berita.index', ['kategori' => $k->slug]) }}"
           class="ap-chip {{ request('kategori') === $k->slug ? 'on' : '' }}">{{ $k->nama }}</a>
      @endforeach
      <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari artikel..."
             style="margin-left:auto;height:31px;border-radius:999px;border:1px solid var(--line);padding:0 14px;font:inherit;font-size:11px;">
    </form>

    <div class="art-grid">
      @forelse($beritas as $berita)
        <a href="{{ route('berita.show', $berita) }}" class="art-card" style="text-decoration:none;color:inherit;">
          <div class="art-cover">
            @if($berita->gambar_utama)
              <img src="{{ asset('storage/'.$berita->gambar_utama) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
            @else
              <span class="art-ring"></span>
            @endif
          </div>
          <div class="art-body">
            <div class="art-meta">
              <span class="art-tag">{{ $berita->kategori->nama ?? 'Umum' }}</span>
              <span>{{ optional($berita->tanggal_kegiatan ?? $berita->published_at)->translatedFormat('d F Y') }}</span>
            </div>
            <h3>{{ $berita->judul }}</h3>
            <p>{{ $berita->ringkasan }}</p>
            <span class="art-more">Baca selengkapnya &rarr;</span>
          </div>
        </a>
      @empty
        <p class="ap-empty">Belum ada artikel di kategori ini.</p>
      @endforelse
    </div>

    <div style="margin-top:24px;">{{ $beritas->links() }}</div>
  </section>
@endsection
