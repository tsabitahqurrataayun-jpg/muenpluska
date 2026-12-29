@extends('site.layout')

@section('title', 'Formulir Pendaftaran Online · SMP Muhammadiyah 6 PLUS Surakarta')

@section('content')
  <style>
    .form-page { padding: 48px 0 72px; }
    .form-head { margin-bottom: 28px; }
    .form-head h1 { font-size: clamp(24px, 2.2vw, 30px); font-weight: 700; margin: 14px 0 6px; }
    .form-head p { color: var(--muted); font-size: 15px; }
    .form-card { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: 32px; max-width: 820px; }
    .form-section { font-size: 16px; font-weight: 700; color: var(--navy); margin: 24px 0 12px; }
    .form-section:first-child { margin-top: 0; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 20px; }
    .field { display: flex; flex-direction: column; gap: 6px; }
    .field.full { grid-column: 1 / -1; }
    .field label { font-size: 13px; font-weight: 600; color: var(--navy); }
    .field input, .field select, .field textarea {
      font: inherit; font-size: 14px; color: var(--navy);
      border: 1px solid var(--line); border-radius: 12px; padding: 10px 14px;
      background: #f8fbff; width: 100%;
    }
    .field textarea { min-height: 84px; resize: vertical; }
    .field input:focus, .field select:focus, .field textarea:focus { outline: 2px solid var(--blue-soft); border-color: var(--blue); }
    .form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin-top: 28px; }
    .form-note { font-size: 13px; color: var(--muted); }
    .back-link { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: var(--navy-2); margin-bottom: 18px; }
    @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } .form-card { padding: 22px; } }
  </style>
  <main class="form-page">
    <div class="wrap">
      <a href="/#beranda" class="back-link">&larr; Kembali ke beranda</a>
      <div class="form-head">
        <span class="pill">PPDB · SPMB 2027</span>
        <h1>Formulir Pendaftaran Online</h1>
        <p>Isi data calon siswa dengan lengkap. Setelah dikirim, data akan diteruskan ke admin melalui WhatsApp.</p>
      </div>

      <form class="form-card" id="formPendaftaran">
        <div class="form-section">Data Calon Siswa</div>
        <div class="form-grid">
          <div class="field full"><label for="nama">Nama lengkap</label><input id="nama" name="nama" required /></div>
          <div class="field"><label for="nisn">NISN</label><input id="nisn" name="nisn" inputmode="numeric" required /></div>
          <div class="field"><label for="jk">Jenis kelamin</label>
            <select id="jk" name="jk" required><option value="">Pilih</option><option>Laki-laki</option><option>Perempuan</option></select>
          </div>
          <div class="field"><label for="ttl">Tempat lahir</label><input id="ttl" name="tempat" required /></div>
          <div class="field"><label for="tgl">Tanggal lahir</label><input id="tgl" name="tanggal" type="date" required /></div>
          <div class="field full"><label for="asal">Asal sekolah (SD/MI)</label><input id="asal" name="asal" required /></div>
          <div class="field full"><label for="program">Pilihan program</label>
            <select id="program" name="program" required>
              <option value="">Pilih program</option>
              <option>Kelas Tahfidz</option>
              <option>Kelas Reguler</option>
            </select>
          </div>
        </div>

        <div class="form-section">Data Orang Tua / Wali</div>
        <div class="form-grid">
          <div class="field full"><label for="ortu">Nama orang tua / wali</label><input id="ortu" name="ortu" required /></div>
          <div class="field"><label for="hp">No. HP / WhatsApp</label><input id="hp" name="hp" type="tel" inputmode="tel" required /></div>
          <div class="field full"><label for="alamat">Alamat lengkap</label><textarea id="alamat" name="alamat" required></textarea></div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-blue">Kirim via WhatsApp</button>
          <span class="form-note">Anda akan diarahkan ke WhatsApp admin dengan data yang sudah terisi.</span>
        </div>
      </form>
    </div>
  </main>
  <script>
    document.getElementById('formPendaftaran').addEventListener('submit', e => {
      e.preventDefault();
      const f = e.target;
      const v = id => f.querySelector('#' + id).value.trim();
      const pesan =
        'Assalamualaikum, saya ingin mendaftar PPDB SMP Muhammadiyah 6 PLUS Surakarta.\n\n' +
        '*Data Calon Siswa*\n' +
        'Nama: ' + v('nama') + '\n' +
        'NISN: ' + v('nisn') + '\n' +
        'Jenis kelamin: ' + v('jk') + '\n' +
        'Tempat, tanggal lahir: ' + v('ttl') + ', ' + v('tgl') + '\n' +
        'Asal sekolah: ' + v('asal') + '\n' +
        'Pilihan program: ' + v('program') + '\n\n' +
        '*Data Orang Tua / Wali*\n' +
        'Nama: ' + v('ortu') + '\n' +
        'No. HP: ' + v('hp') + '\n' +
        'Alamat: ' + v('alamat').replace(/\n/g, ' ');
      window.open('https://wa.me/6287805403455?text=' + encodeURIComponent(pesan), '_blank', 'noopener');
    });
  </script>
@endsection
