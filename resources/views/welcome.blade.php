<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIGAP-IT</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
  <style>
    body{font-family:Figtree,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:#f3f4f6;margin:0}
    .container{max-width:1120px;margin:0 auto;padding:24px; padding-top:0;} /* tidak perlu padding-top ekstra */
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 10px 20px rgba(0,0,0,.05)}
    .grid{display:grid;gap:24px}
    @media(min-width:1024px){.grid-2{grid-template-columns:1.2fr .8fr}}

    /* HEADER BAR untuk logo: mendorong konten ke bawah, tanpa overlap */
    .header{background:transparent;padding:24px 0}
    .header-inner{max-width:1120px;margin:0 auto;padding:0 24px;display:flex;justify-content:flex-end;align-items:center}
    .logo{height:clamp(64px, 10vw, 110px);width:auto}  /* min 64px, normal ~10vw, max 110px */
    .title{font-size:32px;line-height:1.2;margin:0 0 8px 0;font-weight:700;color:#111827}
    .sub{color:#6b7280;font-size:15px;line-height:1.6}
    .muted{color:#6b7280;font-size:14px}
    .btn{display:inline-block;background:#111827;color:#fff;padding:10px 14px;border-radius:8px;border:none;cursor:pointer;font-weight:600}
    .btn:hover{opacity:.95}
    .input{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:14px}
    .label{display:block;font-size:13px;color:#374151;margin-bottom:6px}
    .flex{display:flex;align-items:center;gap:8px}
    .right{display:flex;justify-content:flex-end}
    .mt-1{margin-top:6px}.mt-2{margin-top:8px}.mt-3{margin-top:12px}.mt-4{margin-top:16px}.mt-6{margin-top:24px}.mt-8{margin-top:32px}
    .p-6{padding:24px}.p-8{padding:32px}
    .row{display:grid;gap:12px} @media(min-width:640px){.row-2{grid-template-columns:1fr 1fr}}
    .logo{height:48px;width:auto}
    .topbar{position:relative} .topbar .logo-wrap{position:absolute;right:0;top:0}
    .badge{display:inline-block;background:#eef2ff;color:#3730a3;border-radius:9999px;padding:4px 10px;font-size:15px;font-weight:600}
    .section-title{font-weight:700;color:#111827;margin:0 0 8px 0}
    .note{font-size:12px;color:#9ca3af}
    .err{color:#b91c1c;font-size:13px;margin-top:6px}
    .ok{color:#065f46;font-size:13px;margin-top:6px}
    .hl{font-weight:700}
    .list{margin:0;padding-left:18px;color:#6b7280;font-size:15px}
    .list li{margin:6px 0}
    .status{display:inline-block;padding:2px 8px;border-radius:9999px;font-size:12px;background:#f3f4f6}
    .red{color:#b91c1c}
  </style>
</head>
<body>
  {{-- HEADER: logo kanan atas, di baris terpisah --}}
  <header class="header">
    <div class="header-inner">
      <img src="{{ asset('img/logo kab.png') }}" alt="Logo Kabupaten" class="logo" loading="lazy">
    </div>
  </header>
  <div class="container">
    <div class="grid grid-2 mt-6">
      {{-- Kiri: Deskripsi --}}
      <div class="card p-8">
        <div class="badge">Sistem Informasi Pengaduan & Penanganan IT</div>
        <h1 class="title mt-2">Layanan Pengaduan IT Diskominfo</h1>
        <p class="sub mt-2">
  Dinas Komunikasi dan Informatika Kabupaten berkomitmen meningkatkan kualitas layanan
  Teknologi Informasi bagi seluruh perangkat daerah. Melalui <b>Program Layanan TI Terpadu</b>,
  kami menyediakan dukungan operasional untuk <b>jaringan & internet kantor</b>,
  <b>aplikasi layanan publik & perkantoran</b>, <b>perangkat kerja</b>, serta <b>akses data & kolaborasi</b>.
  Portal ini menjadi pusat <b>Helpdesk</b> untuk mencatat, memantau, dan menyelesaikan setiap pengaduan.
</p>
<ul class="list mt-2">
  <li>Pengaduan terekam sebagai <b>tiket</b> dan diproses melalui <b>disposisi berjenjang</b>.</li>
  <li>Kepatuhan <b>SLA</b> memastikan penanganan tepat waktu dan terukur.</li>
  <li>Pelapor dapat <b>melacak status</b> dan melihat <b>riwayat penanganan</b> secara <i>real-time</i>.</li>
  <li>Admin & Kepala Dinas memperoleh <b>statistik</b> dan <b>laporan</b> untuk evaluasi kinerja layanan.</li>
</ul>

        <p class="note mt-3">Untuk akses internal, silakan login di sisi kanan.</p>
      </div>

      {{-- Kanan: Login --}}
      <div class="card p-8">
        <h2 class="section-title">Masuk Aplikasi</h2>
        <form method="POST" action="{{ route('login') }}" class="mt-3">
          @csrf
          <label class="label" for="email">Email</label>
          <input id="email" name="email" type="email" class="input" required autofocus autocomplete="username" value="{{ old('email') }}">
          @error('email')<div class="err">{{ $message }}</div>@enderror

          <label class="label mt-3" for="password">Password</label>
          <input id="password" name="password" type="password" class="input" required autocomplete="current-password">
          @error('password')<div class="err">{{ $message }}</div>@enderror

          <div class="flex mt-3">
            <input id="remember_me" name="remember" type="checkbox">
            <label for="remember_me" class="muted">Ingat saya</label>
          </div>

          <button class="btn mt-4" type="submit">Masuk</button>
          {{-- Tidak menampilkan register & lupa password --}}
        </form>
      </div>
    </div>

    {{-- Bawah: Lacak Tiket (masih di halaman ini) --}}
    <div id="lacak" class="card p-8 mt-6">
      <h3 class="section-title">Lacak Tiket Publik</h3>
      <p class="muted">Masukkan kode tiket (mis. <b>KF2025081201</b>) untuk melihat status.</p>

      <form class="row row-2 mt-3" method="POST" action="{{ url('/') }}">
        @csrf
        <div>
          <label class="label" for="code">Kode Tiket</label>
          <input id="code" name="code" class="input" placeholder="KFYYYYMMDDNN" value="{{ old('code', request('code')) }}">
          @error('code')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="right self-end">
          <button class="btn" type="submit">Lacak</button>
        </div>
      </form>

      {{-- Hasil pencarian --}}
      @if(isset($error) && $error)
        <div class="err mt-3">{{ $error }}</div>
      @endif

      @if(isset($ticket) && $ticket)
        <div class="card p-6 mt-4">
          <div><span class="muted">Kode</span> · <b>{{ $ticket->code }}</b></div>
          <div class="mt-2"><span class="muted">Subjek</span> · {{ $ticket->subject }}</div>
          <div class="mt-2"><span class="muted">Kategori</span> · {{ $ticket->category->name ?? '-' }}</div>
          <div class="mt-2"><span class="muted">Status</span> · <span class="status">{{ str_replace('_',' ', $ticket->status->value ?? $ticket->status) }}</span></div>
          <div class="mt-2"><span class="muted">Dibuat</span> · {{ $ticket->created_at->format('d/m/Y H:i') }}</div>
          <div class="mt-2">
            <span class="muted">Batas SLA</span> · {{ optional($ticket->due_at)->format('d/m/Y H:i') ?? '-' }}
            @if($ticket->due_at && $ticket->due_at->isPast() && !in_array(($ticket->status->value ?? $ticket->status),['resolved','closed']))
              <span class="red">— Terlambat</span>
            @endif
          </div>
        </div>
      @endif
    </div>

    <p class="note mt-6" style="text-align:center">© {{ date('Y') }} Dinas Kominfo — Helpdesk IT</p>
  </div>
</body>
</html>
