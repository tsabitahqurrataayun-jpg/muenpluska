<x-filament-panels::layout.base>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/style.css">
  <style>
    :root {
      --porcelain: #ffffff;
      --navy-950: #0a1f44;
      --navy-900: #0d3e7c;
      --blue-700: #1579e6;
      --sky-light: #b9deff;
      --sky-mid: #5bafff;
      --ink: #0a1f44;
      --muted: #4a6486;
      --ease: cubic-bezier(0.77, 0, 0.175, 1);
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body.auth-page {
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
      padding: 90px 16px 40px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink);
      background: linear-gradient(180deg, #ffffff 0%, #eaf6ff 100%);
    }

    .auth-back {
      position: fixed; top: 22px; left: 22px; z-index: 10;
      padding: 10px 18px; border-radius: 999px; border: 2px solid var(--navy-950);
      color: var(--navy-950); font-weight: 600; font-size: 14px; text-decoration: none; background: #fff;
      transition: background .2s, color .2s;
    }
    .auth-back:hover { background: var(--navy-950); color: #fff; }

    .border-shell {
      width: 100%; max-width: 780px; padding: 1.5px; border-radius: 22px;
      background: linear-gradient(135deg, rgba(185,222,255,.9) 0%, rgba(21,121,230,.5) 45%, rgba(10,31,68,.28));
      box-shadow: 0 24px 56px -20px rgba(10,31,68,.26);
    }

    .lg-card {
      position: relative; width: 100%; height: 500px; background: var(--porcelain);
      border-radius: 20.5px; overflow: hidden; isolation: isolate;
    }

    /* Tirai diagonal (dari desain asli) */
    .curved-shape, .curved-shape2 { position: absolute; width: 880px; pointer-events: none; }
    .curved-shape {
      right: -10px; top: -10px; height: 600px;
      background: linear-gradient(135deg, var(--navy-950), var(--navy-900) 58%, #1579e6);
      border-bottom: 1.5px solid var(--sky-light);
      transform-origin: bottom right; transform: rotate(10deg) skewY(40deg);
      transition: transform 0.9s var(--ease) 0.3s; z-index: 2;
    }
    .lg-card.active .curved-shape { transform: rotate(0deg) skewY(0deg); transition-delay: 0.1s; }
    .curved-shape2 {
      left: 185px; top: 100%; height: 660px; background: var(--porcelain);
      border-top: 1.5px solid transparent;
      transform-origin: bottom left; transform: rotate(0deg) skewY(0deg);
      transition: transform 0.9s var(--ease) 0.1s, border-color 0.3s ease; z-index: 3;
    }
    .lg-card.active .curved-shape2 { border-top-color: var(--sky-light); transform: rotate(-11deg) skewY(-41deg); transition-delay: 0.3s; }

    /* Form */
    .form-box, .info-content {
      position: absolute; top: 0; height: 100%; display: flex; flex-direction: column; justify-content: center;
      transition: opacity 0.45s ease, transform 0.55s var(--ease);
    }
    .form-box { width: 50%; z-index: 5; }
    .form-box.login { left: 0; padding: 0 48px 0 42px; transition-delay: 0.35s; }
    .lg-card.active .form-box.login { opacity: 0; transform: translateX(-32px); pointer-events: none; transition-delay: 0s; }
    .form-box.register { right: 0; padding: 0 42px 0 52px; opacity: 0; transform: translateX(32px); pointer-events: none; }
    .lg-card.active .form-box.register { opacity: 1; transform: translateX(0); pointer-events: auto; transition-delay: 0.35s; }

    /* admin.js memakai atribut hidden untuk mode awal; animasi tirai yang mengatur tampilan */
    .form-box[hidden] { display: flex !important; }

    .form-title {
      font-family: 'Playfair Display', Georgia, serif; font-size: 30px; font-weight: 700;
      letter-spacing: -0.02em; color: var(--navy-950); margin-bottom: 18px; line-height: 1.2;
    }

    .input-box { position: relative; height: 48px; margin-top: 16px; }
    .input-box input {
      width: 100%; height: 100%; background: transparent; border: none; outline: none;
      border-bottom: 1.5px solid rgba(13,62,124,.24); padding: 14px 0 4px;
      font-family: inherit; font-size: 14.5px; font-weight: 500; color: var(--ink);
      transition: border-color .3s ease;
    }
    .input-box input.has-toggle { padding-right: 36px; }
    .input-box input:focus, .input-box input:not(:placeholder-shown) { border-bottom-color: var(--blue-700); }
    .input-box label {
      position: absolute; top: 54%; left: 0; transform: translateY(-50%);
      font-size: 14px; font-weight: 500; color: var(--muted); pointer-events: none;
      transition: top .25s ease, font-size .25s ease, color .25s ease;
    }
    .input-box input:focus ~ label, .input-box input:not(:placeholder-shown) ~ label {
      top: 4px; font-size: 11.5px; font-weight: 600; color: var(--navy-900);
    }
    .input-box .password-toggle { right: 0; bottom: 8px; width: 32px; height: 32px; color: var(--navy-900); }

    .btn-submit {
      width: 100%; height: 44px; margin-top: 24px; border: 1px solid rgba(185,222,255,.6); border-radius: 12px;
      background: linear-gradient(135deg, var(--navy-950), var(--navy-900) 60%, #1579e6); color: #eaf6ff;
      font-family: inherit; font-size: 14px; font-weight: 600; letter-spacing: 0.05em; cursor: pointer;
      transition: transform .2s ease, border-color .2s ease;
    }
    .btn-submit:hover { transform: translateY(-1px); border-color: var(--sky-light); }
    .switch-row { margin: 16px 0 0; text-align: center; font-size: 13.5px; color: var(--muted); }
    .switch-btn {
      background: none; border: none; margin-left: 4px; font-family: inherit; font-size: 13.5px;
      font-weight: 700; color: var(--navy-900); cursor: pointer;
    }
    .switch-btn:focus-visible, .btn-submit:focus-visible { outline: 2px solid var(--sky-mid); outline-offset: 2px; }

    /* Teks sambutan di sisi tirai */
    .info-content { width: 44%; z-index: 4; pointer-events: none; }
    .info-content.login { right: 0; text-align: right; align-items: flex-end; padding: 0 38px 80px 72px; transition-delay: 0.35s; }
    .lg-card.active .info-content.login { opacity: 0; transform: translateX(32px); transition-delay: 0s; }
    .info-content.register { left: 0; text-align: left; align-items: flex-start; padding: 0 72px 38px 38px; opacity: 0; transform: translateX(-32px); }
    .lg-card.active .info-content.register { opacity: 1; transform: translateX(0); transition-delay: 0.35s; }

    .gold-heading {
      font-family: 'Playfair Display', Georgia, serif; font-size: 34px; font-weight: 700; line-height: 1.12;
      background: linear-gradient(135deg, #eaf6ff, #b9deff 50%, #5bafff);
      -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
      margin-bottom: 10px;
    }
    .gold-heading em { font-style: italic; font-weight: 600; }
    .info-copy { font-size: 13.5px; line-height: 1.6; color: rgba(234,246,255,.9); max-width: 210px; margin: 0; }
    .info-note {
      margin-top: 18px; font-size: 11.5px; line-height: 1.55; color: rgba(234,246,255,.8);
      max-width: 240px;
    }

    .auth-status {
      position: absolute; left: 42px; right: 42px; bottom: 12px; z-index: 6;
      font-size: 13px; color: #b42318; min-height: 18px; text-align: center; margin: 0;
    }

    @media (max-width: 720px) {
      body.auth-page { padding: 76px 14px 24px; }
      .auth-back { top: 14px; left: 14px; padding: 8px 14px; font-size: 13px; }
      .lg-card { height: auto; min-height: 440px; }
      .curved-shape, .curved-shape2, .info-content { display: none; }
      .form-box { width: 100%; padding: 38px 26px 32px !important; transition-delay: 0s !important; }
      .form-box.login { position: relative; height: auto; }
      .lg-card.active .form-box.login, .form-box.register { position: absolute; inset: 0; visibility: hidden; }
      .lg-card.active .form-box.register { position: relative; height: auto; visibility: visible; }
      .auth-status { position: relative; left: auto; right: auto; bottom: auto; padding: 0 26px 18px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .curved-shape, .curved-shape2, .form-box, .info-content { transition-duration: 0.01ms !important; transition-delay: 0ms !important; }
    }
  </style>

  <div class="auth-page">

  <a class="auth-back" href="/" aria-label="Kembali ke halaman beranda">← Beranda</a>

  <div class="border-shell">
    <main class="lg-card" id="authCard">
      <div class="curved-shape" aria-hidden="true"></div>
      <div class="curved-shape2" aria-hidden="true"></div>

      <section class="form-box login" aria-label="Login">
        <h1 class="form-title">Login Admin</h1>
        <form wire:submit="authenticate">
          {{ $this->form }}
          <button type="submit" class="btn-submit">Login</button>
        </form>
      </section>

      <aside class="info-content login" aria-hidden="false">
        <h2 class="gold-heading">Selamat datang<br /><em>kembali!</em></h2>
        <p class="info-copy">Masuk untuk mengelola berita dan konten situs sekolah.</p>
      </aside>
    </main>
  </div>
  </div>
</x-filament-panels::layout.base>
