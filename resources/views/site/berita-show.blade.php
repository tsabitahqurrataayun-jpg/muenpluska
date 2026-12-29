@extends('site.layout')

@section('title', $berita->judul.' · SMP Muhammadiyah 6 PLUS Surakarta')

@section('content')
  <main class="ap">
    <div class="wrap">
      <a href="{{ route('berita.index') }}" class="art-back">&larr; Kembali ke daftar artikel</a>

      <article>
        <div class="art-hero">
          <span class="art-tag">{{ $berita->kategori->nama ?? 'Umum' }}</span>
          <h3>{{ $berita->judul }}</h3>
          <div class="art-meta">
            <span>{{ optional($berita->tanggal_kegiatan ?? $berita->published_at)->translatedFormat('d F Y') }}</span>
            <span>&middot;</span>
            <span>{{ $berita->user->name ?? 'Sekolah' }}</span>
          </div>
        </div>

        @if($berita->gambar_utama)
          <img src="{{ asset('storage/'.$berita->gambar_utama) }}" alt="" style="width:100%;border-radius:16px;margin-top:18px;">
        @endif

        <div class="art-content">
          {!! $berita->isi !!}
        </div>
      </article>

      @if($terkait->count())
        <div class="art-related">
          <h4>Artikel lainnya</h4>
          <div class="art-grid">
            @foreach($terkait as $t)
              <a href="{{ route('berita.show', $t) }}" class="art-card" style="text-decoration:none;color:inherit;">
                <div class="art-cover"><span class="art-ring"></span></div>
                <div class="art-body">
                  <div class="art-meta"><span class="art-tag">{{ $t->kategori->nama ?? 'Umum' }}</span></div>
                  <h3>{{ $t->judul }}</h3>
                  <span class="art-more">Baca selengkapnya &rarr;</span>
                </div>
              </a>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </main>
@endsection
