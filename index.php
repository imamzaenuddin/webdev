<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title> Projek yang Sedang Digarap - [Nama Anda]</title>
  <meta name="description" content="Landing page proyek-proyek yang sedang dikerjakan. Fokus pada pemaparan ringkas, teknologi, dan link demo/repo." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg: #0b1020;
      --card: #141a32;
      --muted: #98a2b3;
      --primary: #6c8cff;
      --accent: #22d3ee;
      --border: rgba(255,255,255,0.08);
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; height: 100%; background: radial-gradient(circle at 20% -10%, rgba(108,140,255,0.25), transparent 40%), radial-gradient(circle at 100% 0%, rgba(34,211,238,0.15), transparent 40%), var(--bg); color: #eef2ff; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto; }
    a { color: #c7d2fe; text-decoration: none; }
    header { padding: 40px 20px 20px; text-align: center; }
    .brand { font-weight: 700; font-size: 1.6rem; letter-spacing: .4px; display: inline-flex; align-items: center; gap: 12px; }
    .brand-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 12px var(--accent); }
    main { padding: 0 20px 60px; max-width: 1100px; margin: 0 auto; }
    h1 { font-size: 2rem; margin: 0 0 8px; }
    p.tagline { color: var(--muted); margin: 0 0 28px; }

    /* Grid proyek */
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 18px; }
    .card { background: linear-gradient(180deg, rgba(20,26,50,0.95), rgba(20,26,50,0.75)); border: 1px solid var(--border); border-radius: 14px; padding: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.25); display: flex; flex-direction: column; min-height: 260px; }
    .card h3 { margin: 6px 0 6px; font-size: 1.15rem; }
    .card p { color: #dbe4ff; margin: 6px 0 12px; font-size: 0.95rem; line-height: 1.5; }
    .techs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
    .chip { font-size: 12px; padding: 6px 9px; border-radius: 999px; background: rgba(108,140,255,0.15); border: 1px solid rgba(108,140,255,0.3); color: #e8eaff; }
    .cta { margin-top: auto; display: flex; gap: 8px; }
    .btn { padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.25); background: rgba(255,255,255,0.04); color: #eaf0ff; text-decoration: none; font-weight: 500; text-align: center; }
    .btn.primary { background: linear-gradient(135deg, #6c8cff 0%, #3b82f6 100%); border: none; color: white; }
    .btn.ghost { background: rgba(255,255,255,0.06); }
    footer { text-align: center; color: var(--muted); font-size: 0.9rem; padding: 40px 20px; }

    @media (max-width: 600px){
      header { padding: 28px 12px; }
      h1 { font-size: 1.4rem; }
    }
  </style>
</head>
<body>
  <header>
    <div class="brand" aria-label="Brand">
      <span class="brand-dot" aria-hidden="true"></span>
      <span>Proyek Aktif Oleh [Nama Anda]</span>
    </div>
    <p class="tagline">Kumpulan proyek yang sedang dikembangkan. Deskripsi singkat, teknologi yang dipakai, serta tautan ke repo dan demo.</p>
  </header>

  <main>
    <section aria-label="Proyek yang sedang digarap">
      <h1>Proyek yang sedang digarap</h1>
      <p class="tagline" style="margin-top:0;">Berikut daftar proyek dengan ringkasan, tech stack, dan akses ke repo/demo.</p>

      <div class="grid">
        <!-- Proyek 1 -->
        <article class="card">
          <h3>Nama Proyek A</h3>
          <p>Deskripsi singkat mengenai tujuan proyek ini. Apa masalah yang disasar dan manfaat utama bagi pengguna.</p>
          <div class="techs" aria-label="Teknologi utama">
            <span class="chip">React</span>
            <span class="chip">TypeScript</span>
            <span class="chip">Tailwind</span>
          </div>
          <div class="cta">
            <a class="btn" href="https://github.com/username/proyek-a" target="_blank" rel="noopener">Repo</a>
            <a class="btn primary" href="https://username.github.io/proyek-a" target="_blank" rel="noopener">Demo</a>
          </div>
        </article>

        <!-- Proyek 2 -->
        <article class="card">
          <h3>Nama Proyek B</h3>
          <p>Gambaran singkat tentang fitur utama dan manfaatnya bagi pengguna.</p>
          <div class="techs" aria-label="Teknologi utama">
            <span class="chip">Node.js</span>
            <span class="chip">Express</span>
            <span class="chip">MongoDB</span>
          </div>
          <div class="cta">
            <a class="btn" href="https://github.com/username/proyek-b" target="_blank" rel="noopener">Repo</a>
            <a class="btn primary" href="https://proyek-b.example.com" target="_blank" rel="noopener">Demo</a>
          </div>
        </article>

        <!-- Proyek 3 -->
        <article class="card">
          <h3>Nama Proyek C</h3>
          <p>Penjelasan singkat tentang tujuan dan status pengembangan saat ini.</p>
          <div class="techs" aria-label="Teknologi utama">
            <span class="chip">Python</span>
            <span class="chip">FastAPI</span>
            <span class="chip">PostgreSQL</span>
          </div>
          <div class="cta">
            <a class="btn" href="https://github.com/username/proyek-c" target="_blank" rel="noopener">Repo</a>
            <a class="btn primary" href="https://proyek-c.example.com" target="_blank" rel="noopener">Demo</a>
          </div>
        </article>

        <!-- Proyek 4 (contoh tambahan) -->
        <article class="card">
          <h3>Nama Proyek D</h3>
          <p>Deskripsi singkat proyek D untuk menunjukkan variasi konten.</p>
          <div class="techs" aria-label="Teknologi utama">
            <span class="chip">Flutter</span>
            <span class="chip">Dart</span>
          </div>
          <div class="cta">
            <a class="btn" href="https://github.com/username/proyek-d" target="_blank" rel="noopener">Repo</a>
            <a class="btn primary" href="https://play.google.com/store/apps/details?id=proyekd" target="_blank" rel="noopener">Demo</a>
          </div>
        </article>
      </div>
    </section>
  </main>

  <footer>
    © <span id="year"></span> [Nama Anda]. Semua hak dilindungi.
  </footer>

  <script>
    // Menampilkan tahun saat ini di footer
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
