@extends('site.layout')

@section('title', 'Artikel · SMP Muhammadiyah 6 PLUS Surakarta')

@section('content')
  <main class="ap">
    <div class="wrap">
      <section class="ap-hero">
        <div>
          <span class="pill">Berita &amp; Kegiatan</span>
          <h1>Artikel <em>sekolah</em> terbaru</h1>
          <p>Ikuti kegiatan, prestasi, dan pengumuman terbaru dari SMP Muhammadiyah 6 Surakarta.</p>
          <div class="ap-hero-actions">
            <a href="#daftar" class="ap-btn ap-btn-primary">Baca Artikel</a>
            <a href="/#profil" class="ap-btn ap-btn-outline">Profil Sekolah</a>
          </div>
        </div>
        <div class="ap-hero-card" aria-hidden="true">
          <div class="ap-stat ap-stat-a"><strong>{{ $totalArtikel }}</strong><span>Artikel</span></div>
          <div class="ap-stat ap-stat-b"><strong>{{ $kategoris->count() }}</strong><span>Kategori</span></div>
        </div>
      </section>

      <section class="ap-list" id="daftar">
        <div class="ap-chips">
          <a href="{{ route('berita.index') }}" class="ap-chip {{ request('kategori') ? '' : 'on' }}">Semua</a>
          @foreach($kategoris as $k)
            <a href="{{ route('berita.index', ['kategori' => $k->slug]) }}" class="ap-chip {{ request('kategori') === $k->slug ? 'on' : '' }}">{{ $k->nama }}</a>
          @endforeach
        </div>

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

      <section class="ap-cta">
        <div>
          <h3>Ingin tahu lebih banyak tentang sekolah?</h3>
          <p>Kenali profil, ekstrakurikuler, dan program unggulan kami.</p>
        </div>
        <div class="ap-cta-btns">
          <a href="/#profil" class="ap-btn ap-btn-white">Profil Sekolah</a>
          <a href="/#ekskul" class="ap-btn ap-btn-line">Ekstrakurikuler</a>
        </div>
      </section>
    </div>
  </main>
@endsection
