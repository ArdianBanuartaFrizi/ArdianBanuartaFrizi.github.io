<?php
/**
 * ============================================================================
 * WEBSITE PORTOFOLIO PRIBADI — UI/UX RESPONSIVE (PHP + HTML5 + CSS3 + JS)
 * ============================================================================
 * Cara mengubah data:
 * Cukup edit bagian KONFIGURASI DATA di bawah ini. Semua tampilan pada website
 * akan otomatis menyesuaikan untuk perangkat Android, iOS, iPadOS, macOS, & Windows.
 */

$profile = [
    'name'          => 'Banuarta',
    'initials'      => 'B',
    'greeting'      => 'Halo, selamat datang — saya',
    'role'          => 'UI/UX Designer & Web Developer',
    'tagline'       => 'Merancang pengalaman digital yang bersih, fungsional, dan nyaman digunakan di semua perangkat.',
    'bio'           => 'Fresh Graduate Teknik Elektro yang berfokus pada perancangan antarmuka (UI/UX), pengembangan web responsif, dan sistem desain modern. Senang mengubah ide kompleks menjadi produk digital yang rapi, cepat, dan mudah dipahami.',
    'location'      => 'Semarang, Indonesia',
    'availability'  => 'Terbuka untuk Kolaborasi & Magang',
    'email'         => 'banuarta@gmail.com',
    'photo'         => 'assets/img/profile-placeholder.jpg',
    'photo_alt'     => 'Foto profil Banuarta',
    'cv_url'        => '#kontak', // Ganti dengan path file CV, misal: 'assets/CV-Banuarta.pdf'
    'floating_top'  => ['value' => '5+ Thn', 'label' => 'Eksplorasi UI/UX'],
    'floating_bot'  => ['value' => '15+',    'label' => 'Projek & Desain'],
    'year'          => date('Y'),
];

$stats = [
    ['value' => '3.81', 'label' => 'IPK'],
    ['value' => '15+',  'label' => 'Projek & Desain'],
    ['value' => '2',    'label' => 'Pengalaman Organisasi'],
    ['value' => '100%', 'label' => 'Responsif Multi-Perangkat'],
];

// 2. RIWAYAT PENDIDIKAN
$educations = [
    [
        'period'      => '2022 — 2026',
        'school'      => 'Universitas Negeri Semarang',
        'degree'      => 'S1 Teknik Elektro',
        'location'    => 'Semarang, Jawa Tengah',
        'highlight'   => 'IPK 3.81 / 4.00',
        'description' => 'Fokus studi pada NGONTEN banyak yang nuduh gw malesan BANGSAT.',
    ],
    [
        'period'      => '2019 — 2022',
        'school'      => 'SMA Negeri 1 Kesesi',
        'degree'      => 'Jurusan Matematika & Ilmu Pengetahuan Alam (MIPA)',
        'location'    => 'Kab. Pekalongan, Jawa Tengah',
        'highlight'   => 'Lulusan Terbaik Dari Belakang',
        'description' => 'Aktif mengembangkan minat di bidang desain grafis, fotografi, dan pembuatan website statis.',
    ],
];

// 3. PENGALAMAN ORGANISASI
$organizations = [
    [
        'code'   => 'HMTE',
        'period' => '2024 — Sekarang',
        'role'   => 'Presiden Mahasiswa 2010',
        'name'   => 'Mahasiswa Teknik Elektro Kontol',
        'points' => [
            'Memimpin tim berisi 10 desainer & videografer untuk mengelola identitas visual organisasi.',
            'Merancang sistem desain konten Instagram yang meningkatkan engagement sebesar 42%.',
            'Mengoordinasikan materi publikasi untuk 6 seminar & workshop teknologi tingkat kampus.',
        ],
        'tags'   => ['Kepemimpinan', 'Branding', 'UI/UX'],
    ],
    [
        'code'   => 'GDSC',
        'period' => '2024 — 2025',
        'role'   => 'UI/UX Design Lead',
        'name'   => 'Komunitas Pengembang Mahasiswa Kampus',
        'points' => [
            'Membawakan sesi hands-on Figma, wireframing, dan prototyping untuk 80+ peserta.',
            'Menjadi mentor tim hackathon dalam penyusunan desain antarmuka aplikasi mobile.',
            'Menyusun panduan desain aksesibilitas (kontras warna & tipografi responsif).',
        ],
        'tags'   => ['Mentoring', 'Figma', 'Workshop'],
    ],
    [
        'code'   => 'FEST',
        'period' => '2023 — 2024',
        'role'   => 'Koordinator Desain & Website Event',
        'name'   => 'Festival Teknologi & Kreatif Mahasiswa',
        'points' => [
            'Membangun landing page informasi acara dan pendaftaran peserta yang ramah perangkat mobile.',
            'Mendesain poster utama, lanyard, sertifikat digital, serta feed promosi acara.',
        ],
        'tags'   => ['Web Design', 'Event', 'Visual Identity'],
    ],
    [
        'code'   => 'BEM',
        'period' => '2023 — 2024',
        'role'   => 'Staf Publikasi & Dokumentasi',
        'name'   => 'Badan Eksekutif Mahasiswa Fakultas',
        'points' => [
            'Mengelola dokumentasi visual kegiatan mahasiswa dan infografis informasi akademik.',
            'Berhasil mempercepat alur revisi desain melalui template komponen yang terstandar.',
        ],
        'tags'   => ['Komunikasi', 'Infografis', 'Kolaborasi'],
    ],
];

// 4. SKILL YANG DIMILIKI
$skill_categories = [
    'all'      => 'Semua',
    'design'   => 'UI/UX & Desain',
    'frontend' => 'Front-end',
    'backend'  => 'Back-end & Tools',
    'soft'     => 'Soft Skills',
];

$skills = [
    [
        'code'     => 'FG',
        'name'     => 'Figma & Prototyping',
        'category' => 'design',
        'catLabel' => 'UI/UX & Desain',
        'level'    => 94,
        'desc'     => 'Auto-layout, komponen interaktif, design system, dan wireframe.',
    ],
    [
        'code'     => 'UX',
        'name'     => 'UX Research & Flow',
        'category' => 'design',
        'catLabel' => 'UI/UX & Desain',
        'level'    => 88,
        'desc'     => 'User persona, journey mapping, information architecture, dan usability testing.',
    ],
    [
        'code'     => 'GR',
        'name'     => 'Desain Grafis & Branding',
        'category' => 'design',
        'catLabel' => 'UI/UX & Desain',
        'level'    => 85,
        'desc'     => 'Identitas visual, tipografi editorial, poster, dan konten media sosial.',
    ],
    [
        'code'     => 'HT',
        'name'     => 'HTML5 & CSS3 Modern',
        'category' => 'frontend',
        'catLabel' => 'Front-end',
        'level'    => 92,
        'desc'     => 'Flexbox, CSS Grid, responsive layout, dark mode, dan aksesibilitas.',
    ],
    [
        'code'     => 'JS',
        'name'     => 'JavaScript (ES6+)',
        'category' => 'frontend',
        'catLabel' => 'Front-end',
        'level'    => 84,
        'desc'     => 'DOM manipulation, animasi interaktif ringan, validasi form, dan Fetch API.',
    ],
    [
        'code'     => 'TW',
        'name'     => 'Tailwind & Bootstrap',
        'category' => 'frontend',
        'catLabel' => 'Front-end',
        'level'    => 86,
        'desc'     => 'Pengembangan antarmuka cepat dengan utility-first & komponen responsif.',
    ],
    [
        'code'     => 'PH',
        'name'     => 'PHP & MySQL',
        'category' => 'backend',
        'catLabel' => 'Back-end & Tools',
        'level'    => 80,
        'desc'     => 'Struktur template dinamis, CRUD, autentikasi dasar, dan relasi database.',
    ],
    [
        'code'     => 'GT',
        'name'     => 'Git & GitHub',
        'category' => 'backend',
        'catLabel' => 'Back-end & Tools',
        'level'    => 83,
        'desc'     => 'Version control, kolaborasi tim melalui branch, dan pull request.',
    ],
    [
        'code'     => 'TM',
        'name'     => 'Komunikasi & Kerja Tim',
        'category' => 'soft',
        'catLabel' => 'Soft Skills',
        'level'    => 90,
        'desc'     => 'Presentasi ide desain, menerima feedback konstruktif, dan manajemen waktu.',
    ],
];

// 5. PORTOFOLIO PROJEK
$project_categories = [
    'all'    => 'Semua',
    'web'    => 'Web App',
    'mobile' => 'Mobile App',
    'system' => 'Sistem Informasi',
];

$projects = [
    [
        'title'         => 'Campus Portal Dashboard',
        'year'          => '2026',
        'category'      => 'web',
        'categoryLabel' => 'Web App',
        'image'         => 'assets/img/project-campus-app.jpg',
        'summary'       => 'Dashboard akademik terpadu untuk jadwal kuliah, tugas, progres SKS, dan pengumuman kampus.',
        'fullDesc'      => 'Platform web responsif yang membantu mahasiswa memantau jadwal harian, tenggat tugas, serta ringkasan nilai dalam satu layar yang rapi dan bebas distraksi.',
        'role'          => 'UI/UX Designer & Front-end Developer',
        'tech'          => ['PHP', 'HTML/CSS', 'JavaScript', 'MySQL'],
        'challenge'     => 'Menyederhanakan navigasi akademik yang sebelumnya tersebar di banyak menu menjadi alur yang bisa dipahami dalam sekali lihat.',
        'result'        => 'Waktu pencarian jadwal & tugas turun signifikan saat uji coba kepada 25 mahasiswa.',
        'demoUrl'       => '#',
        'repoUrl'       => '#',
    ],
    [
        'title'         => 'Kopi Nusantara — App UMKM',
        'year'          => '2025',
        'category'      => 'mobile',
        'categoryLabel' => 'Mobile App',
        'image'         => 'assets/img/project-umkm-commerce.jpg',
        'summary'       => 'Aplikasi e-commerce mobile untuk memasarkan biji kopi lokal Gayo dan Toraja dengan checkout cepat.',
        'fullDesc'      => 'Konsep & prototipe aplikasi belanja kopi lokal dengan penekanan pada fotografi produk, pemilihan tingkat sangrai (roast level), dan alur pembayaran satu tangan di ponsel.',
        'role'          => 'Product Designer & Prototyper',
        'tech'          => ['Figma', 'Interactive Prototype', 'Design System'],
        'challenge'     => 'Menjaga tampilan katalog tetap ringan dan terasa hangat tanpa membuat informasi spesifikasi kopi terasa penuh.',
        'result'        => 'Skor usability testing mencapai 91% kemudahan navigasi oleh pengguna baru.',
        'demoUrl'       => '#',
        'repoUrl'       => '#',
    ],
    [
        'title'         => 'FinTrack — Analitik Keuangan',
        'year'          => '2025',
        'category'      => 'system',
        'categoryLabel' => 'Sistem Informasi',
        'image'         => 'assets/img/project-finance-tracker.jpg',
        'summary'       => 'Sistem pencatatan pemasukan, pengeluaran, dan visualisasi anggaran bulanan bagi mahasiswa.',
        'fullDesc'      => 'Aplikasi pencatat keuangan pribadi berbasis web dengan grafik interaktif, kategori pengeluaran otomatis, dan pengingat batas anggaran bulanan.',
        'role'          => 'Full-stack Developer (Web)',
        'tech'          => ['PHP', 'MySQL', 'CSS Grid', 'JavaScript'],
        'challenge'     => 'Merancang input transaksi yang sangat cepat agar pengguna betah mencatat pengeluaran harian di ponsel.',
        'result'        => 'Digunakan sebagai tugas besar mata kuliah Rekayasa Perangkat Lunak dengan predikat A.',
        'demoUrl'       => '#',
        'repoUrl'       => '#',
    ],
];

// 6. PORTOFOLIO DESIGN
$design_categories = [
    'all'      => 'Semua',
    'uiux'     => 'UI/UX Design',
    'branding' => 'Branding',
    'poster'   => 'Poster & Sosmed',
];

$designs = [
    [
        'title'         => 'NusantaraGo — Mobile Travel UI',
        'year'          => '2026',
        'category'      => 'uiux',
        'categoryLabel' => 'UI/UX Design',
        'image'         => 'assets/img/design-mobile-ui.svg',
        'tools'         => 'Figma, Prototyping, Auto Layout',
        'client'        => 'Studi Kasus Eksplorasi Pribadi',
        'deliverables'  => '24+ layar mobile, komponen design system, & prototipe interaktif',
        'desc'          => 'Eksplorasi antarmuka aplikasi pemesanan destinasi wisata lokal dengan navigasi bottom-bar ramah jempol, hierarki foto yang kuat, dan pemilihan warna cobalt yang menenangkan.',
        'behanceUrl'    => '#',
    ],
    [
        'title'         => 'Atelier Karsa — Identitas Brand',
        'year'          => '2025',
        'category'      => 'branding',
        'categoryLabel' => 'Branding',
        'image'         => 'assets/img/design-brand-identity.svg',
        'tools'         => 'Adobe Illustrator, Figma, Photoshop',
        'client'        => 'Projek Branding Studio Kreatif',
        'deliverables'  => 'Logo monogram, kartu nama, tote bag, kemasan gelas, & panduan warna',
        'desc'          => 'Sistem identitas visual minimalis yang memadukan monogram geometris tegas, warna deep cobalt dan charcoal, serta kertas bertekstur hangat agar tampil elegan di media cetak maupun digital.',
        'behanceUrl'    => '#',
    ],
    [
        'title'         => 'Seri Poster Swiss Tech Expo',
        'year'          => '2025',
        'category'      => 'poster',
        'categoryLabel' => 'Poster & Sosmed',
        'image'         => 'assets/img/design-editorial-poster.svg',
        'tools'         => 'Figma, Adobe Illustrator',
        'client'        => 'Festival Teknologi & Kreatif Kampus',
        'deliverables'  => 'Poster cetak A2, template Instagram carousel, & banner web',
        'desc'          => 'Eksperimen komposisi Swiss grid dengan bentuk geometris melingkar, ruang negatif yang lega, serta kontras tipografi tinggi untuk menyampaikan informasi acara secara cepat dan modern.',
        'behanceUrl'    => '#',
    ],
];

// 7. SOSIAL MEDIA (ganti username & URL dengan akun asli Anda)
$socials = [
    [
        'platform' => 'Instagram',
        'handle'   => '@banuarta.fn',
        'url'      => 'https://www.instagram.com/banuarta.fn/',
        'icon'     => 'instagram',
    ],
    [
        'platform' => 'LinkedIn',
        'handle'   => 'in/ardianbanuartafrizi',
        'url'      => 'https://www.linkedin.com/in/ardianbanuartafrizi',
        'icon'     => 'linkedin',
    ],
    [
        'platform' => 'GitHub',
        'handle'   => 'github.com/ArdianBanuartaFrizi',
        'url'      => 'https://github.com/ArdianBanuartaFrizi',
        'icon'     => 'github',
    ],
    [
        'platform' => 'Dribbble',
        'handle'   => 'dribbble.com/banuarta',
        'url'      => 'https://dribbble.com/',
        'icon'     => 'dribbble',
    ],
    [
        'platform' => 'WhatsApp',
        'handle'   => '+62 812-3456-7890',
        'url'      => 'https://wa.me/6281234567890',
        'icon'     => 'whatsapp',
    ],
];

/* ---------- Helper Functions ---------- */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_attr(array $data): string {
    return htmlspecialchars(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
}

function render_icon(string $name): string {
    switch ($name) {
        case 'instagram':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';
        case 'linkedin':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v5M8 8v.01M12 16v-5M16 16v-3a2 2 0 0 0-4 0"/></svg>';
        case 'github':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-4.5 1.4-4.5-2.5-6-3m12 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 19 4.77 5.07 5.07 0 0 0 18.91 1S17.73.65 15 2.48a13.38 13.38 0 0 0-6 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>';
        case 'behance':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h5.2a2.5 2.5 0 0 1 0 5H3V7Zm0 5h5.8a2.7 2.7 0 0 1 0 5.4H3V12ZM14 14.5h7a3.5 3.5 0 1 0-.9 2.6M15.2 8.2h4.6"/></svg>';
        case 'dribbble':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.56 3.69c4.2 5.2 6.8 9.9 8.2 16.5M3.6 11.4c5.8.1 10.6-1 15.1-4.8M20.9 14.1c-4.7-1.1-9.4.3-13.5 5.1"/></svg>';
        case 'whatsapp':
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5Z"/><path d="M9.5 8.8c.2-.5.6-.6 1-.5l1.1.5c.3.2.5.6.3 1l-.4.8c.6 1.1 1.6 2.1 2.7 2.7l.8-.4c.4-.2.8 0 1 .3l.5 1.1c.1.4 0 .8-.5 1-.9.4-2.1.4-3.3-.2a9.6 9.6 0 0 1-3.4-3.4c-.6-1.2-.6-2.4-.2-3.3Z"/></svg>';
        default:
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/></svg>';
    }
}

$nav_items = [
    ['id' => 'beranda',    'label' => 'Beranda'],
    ['id' => 'pendidikan', 'label' => 'Pendidikan'],
    ['id' => 'organisasi', 'label' => 'Organisasi'],
    ['id' => 'skill',      'label' => 'Skill'],
    ['id' => 'projek',     'label' => 'Projek'],
    ['id' => 'desain',     'label' => 'Desain'],
    ['id' => 'kontak',     'label' => 'Kontak'],
];
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="Portofolio pribadi <?= e($profile['name']) ?> — <?= e($profile['role']) ?>. Menampilkan riwayat pendidikan, pengalaman organisasi, skill, projek, desain, dan sosial media.">
  <meta name="theme-color" content="#f8f7f4">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="format-detection" content="telephone=no">
  <title><?= e($profile['name']) ?> — Portofolio UI/UX</title>

  <!-- Inline SVG Favicon (berfungsi di Android, Windows, macOS, & iOS tanpa file ekstra) -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23111827'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' dominant-baseline='middle' font-family='Arial,sans-serif' font-weight='700' font-size='26' fill='%23ffffff'%3E<?= urlencode($profile['initials']) ?>%3C/text%3E%3C/svg%3E">

  <!-- Web Fonts (dengan fallback sistem yang rapi bila dibuka offline) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
  <div class="scroll-progress" aria-hidden="true"></div>

  <!-- ========== NAVBAR ========== -->
  <header class="site-header" id="site-header">
    <div class="container nav-inner">
      <a href="#beranda" class="brand" aria-label="Kembali ke beranda <?= e($profile['name']) ?>">
        <span class="brand-mark" aria-hidden="true"><?= e($profile['initials']) ?></span>
        <span><?= e($profile['name']) ?></span>
      </a>

      <nav class="nav-links" aria-label="Navigasi utama">
        <?php foreach ($nav_items as $index => $item): ?>
          <a href="#<?= e($item['id']) ?>" class="nav-link<?= $index === 0 ? ' active' : '' ?>"><?= e($item['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <div class="nav-actions">
        <button type="button" class="icon-btn theme-toggle" aria-label="Ganti mode terang atau gelap" title="Ganti tema">
          <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>
          </svg>
          <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
          </svg>
        </button>

        <button type="button" class="icon-btn mobile-menu-btn" id="mobile-menu-open" aria-label="Buka menu navigasi" aria-controls="mobile-drawer" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16"/>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div class="mobile-drawer-backdrop" id="mobile-drawer-backdrop"></div>
  <aside class="mobile-drawer" id="mobile-drawer" aria-label="Menu navigasi seluler" aria-hidden="true">
    <div class="mobile-drawer-header">
      <div class="brand">
        <span class="brand-mark"><?= e($profile['initials']) ?></span>
        <span>Menu</span>
      </div>
      <button type="button" class="icon-btn" id="mobile-menu-close" aria-label="Tutup menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18"/>
        </svg>
      </button>
    </div>

    <nav class="mobile-nav-list">
      <?php foreach ($nav_items as $item): ?>
        <a href="#<?= e($item['id']) ?>" class="mobile-nav-link">
          <span><?= e($item['label']) ?></span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="mobile-drawer-footer">
      <strong><?= e($profile['name']) ?></strong><br>
      <?= e($profile['location']) ?>
    </div>
  </aside>

  <main id="main-content">
    <!-- ========== 1. BERANDA: NAMA & FOTO ========== -->
    <section class="hero" id="beranda">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <div class="status-badge">
              <span class="status-dot" aria-hidden="true"></span>
              <span><?= e($profile['availability']) ?></span>
            </div>

            <div>
              <p class="hero-greeting"><?= e($profile['greeting']) ?></p>
              <h1 class="hero-name"><?= e($profile['name']) ?></h1>
              <p class="hero-role"><?= e($profile['role']) ?></p>
            </div>

            <p class="hero-bio"><?= e($profile['bio']) ?></p>

            <div class="hero-actions">
              <a href="#projek" class="btn btn-primary">
                <span>Lihat Portofolio</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14M13 5l7 7-7 7"/>
                </svg>
              </a>
              <a href="#kontak" class="btn btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="2" y="4" width="20" height="16" rx="2"/>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
                <span>Hubungi Saya</span>
              </a>
            </div>

            <div class="hero-socials" aria-label="Tautan sosial media cepat">
              <?php foreach (array_slice($socials, 0, 4) as $soc): ?>
                <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="<?= e($soc['platform']) ?>">
                  <?= render_icon($soc['icon']) ?>
                  <span><?= e($soc['platform']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="hero-visual reveal is-visible">
            <div class="hero-stat-card hero-stat-card--top" aria-hidden="true">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>
                </svg>
              </div>
              <div>
                <div class="stat-value"><?= e($profile['floating_top']['value']) ?></div>
                <div class="stat-label"><?= e($profile['floating_top']['label']) ?></div>
              </div>
            </div>

            <div class="portrait-frame">
              <img src="<?= e($profile['photo']) ?>" alt="<?= e($profile['photo_alt']) ?>" width="420" height="525" loading="eager" decoding="async">
            </div>

            <div class="hero-stat-card hero-stat-card--bottom" aria-hidden="true">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>
                </svg>
              </div>
              <div>
                <div class="stat-value"><?= e($profile['floating_bot']['value']) ?></div>
                <div class="stat-label"><?= e($profile['floating_bot']['label']) ?></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ringkasan Cepat -->
        <div class="overview-strip reveal">
          <?php foreach ($stats as $stat): ?>
            <div class="overview-card">
              <div class="overview-num"><?= e($stat['value']) ?></div>
              <div class="overview-desc"><?= e($stat['label']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 2. RIWAYAT PENDIDIKAN ========== -->
    <section class="section section-alt" id="pendidikan">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">01 · Riwayat Pendidikan</span>
          <h2 class="section-title">Perjalanan Akademik</h2>
          <p class="section-subtitle">Latar belakang pendidikan formal yang membentuk fondasi teknis dan cara berpikir desain saya.</p>
        </div>

        <div class="timeline">
          <?php foreach ($educations as $edu): ?>
            <article class="timeline-item reveal">
              <span class="timeline-dot" aria-hidden="true"></span>
              <div class="edu-card">
                <div class="edu-top">
                  <div>
                    <h3 class="edu-school"><?= e($edu['school']) ?></h3>
                    <p class="edu-degree"><?= e($edu['degree']) ?></p>
                  </div>
                  <span class="edu-period"><?= e($edu['period']) ?></span>
                </div>
                <p class="edu-desc"><?= e($edu['description']) ?></p>
                <div class="edu-meta">
                  <span>📍 <?= e($edu['location']) ?></span>
                  <span>★ <?= e($edu['highlight']) ?></span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 3. PENGALAMAN ORGANISASI ========== -->
    <section class="section" id="organisasi">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">02 · Pengalaman Organisasi</span>
          <h2 class="section-title">Kepemimpinan & Kolaborasi</h2>
          <p class="section-subtitle">Peran aktif saya dalam himpunan, komunitas, dan kepanitiaan kampus untuk mengasah komunikasi serta eksekusi tim.</p>
        </div>

        <div class="org-grid">
          <?php foreach ($organizations as $org): ?>
            <article class="org-card reveal">
              <div class="org-header">
                <div class="org-badge-icon" aria-hidden="true"><?= e($org['code']) ?></div>
                <span class="org-period"><?= e($org['period']) ?></span>
              </div>
              <div>
                <h3 class="org-role"><?= e($org['role']) ?></h3>
                <p class="org-name"><?= e($org['name']) ?></p>
              </div>
              <ul class="org-points">
                <?php foreach ($org['points'] as $point): ?>
                  <li><?= e($point) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="org-tags">
                <?php foreach ($org['tags'] as $tag): ?>
                  <span class="tag"><?= e($tag) ?></span>
                <?php endforeach; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 4. SKILL YANG DIMILIKI ========== -->
    <section class="section section-alt" id="skill">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">03 · Keahlian & Tools</span>
            <h2 class="section-title">Skill yang Saya Miliki</h2>
            <p class="section-subtitle">Kombinasi antara desain UI/UX, pengembangan front-end responsif, serta fondasi back-end dan kolaborasi.</p>
          </div>
        </div>

        <div class="filter-bar reveal" id="skills-filter" role="group" aria-label="Filter kategori skill">
          <?php foreach ($skill_categories as $key => $label): ?>
            <button type="button" class="filter-btn<?= $key === 'all' ? ' active' : '' ?>" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>">
              <?= e($label) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="skills-grid">
          <?php foreach ($skills as $skill): ?>
            <article class="skill-card reveal" data-category="<?= e($skill['category']) ?>">
              <div class="skill-top">
                <div class="skill-identity">
                  <div class="skill-icon" aria-hidden="true"><?= e($skill['code']) ?></div>
                  <div>
                    <h3 class="skill-name"><?= e($skill['name']) ?></h3>
                    <span class="skill-cat"><?= e($skill['catLabel']) ?></span>
                  </div>
                </div>
                <span class="skill-percent"><?= (int) $skill['level'] ?>%</span>
              </div>
              <div class="skill-track" role="progressbar" aria-valuenow="<?= (int) $skill['level'] ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat keahlian <?= e($skill['name']) ?>">
                <div class="skill-fill" data-level="<?= (int) $skill['level'] ?>"></div>
              </div>
              <p class="skill-desc"><?= e($skill['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 5. PORTOFOLIO PROJEK ========== -->
    <section class="section" id="projek">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">04 · Portofolio Projek</span>
            <h2 class="section-title">Karya Pengembangan</h2>
            <p class="section-subtitle">Beberapa aplikasi web, mobile, dan sistem informasi yang telah saya rancang dan kembangkan.</p>
          </div>
        </div>

        <div class="filter-bar reveal" id="projects-filter" role="group" aria-label="Filter kategori projek">
          <?php foreach ($project_categories as $key => $label): ?>
            <button type="button" class="filter-btn<?= $key === 'all' ? ' active' : '' ?>" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>">
              <?= e($label) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="projects-grid">
          <?php foreach ($projects as $project): ?>
            <article class="project-card reveal" data-category="<?= e($project['category']) ?>">
              <div class="project-thumb">
                <img src="<?= e($project['image']) ?>" alt="Tampilan projek <?= e($project['title']) ?>" loading="lazy" decoding="async">
                <span class="project-cat-badge"><?= e($project['categoryLabel']) ?></span>
              </div>
              <div class="project-body">
                <div class="project-title-row">
                  <h3 class="project-title"><?= e($project['title']) ?></h3>
                  <span class="project-year"><?= e($project['year']) ?></span>
                </div>
                <p class="project-summary"><?= e($project['summary']) ?></p>
                <div class="project-tech">
                  <?php foreach ($project['tech'] as $tech): ?>
                    <span class="tag"><?= e($tech) ?></span>
                  <?php endforeach; ?>
                </div>
                <div class="project-footer">
                  <button type="button" class="card-link-btn" data-project-json="<?= json_attr($project) ?>">
                    <span>Detail Studi Kasus</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M5 12h14M13 5l7 7-7 7"/>
                    </svg>
                  </button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 6. PORTOFOLIO DESIGN ========== -->
    <section class="section section-alt" id="desain">
      <div class="container">
        <div class="section-header section-header--split reveal">
          <div>
            <span class="section-kicker">05 · Portofolio Design</span>
            <h2 class="section-title">Galeri Visual & UI/UX</h2>
            <p class="section-subtitle">Klik kartu desain mana saja untuk melihat pratinjau ukuran penuh beserta informasi tools dan konteks projeknya.</p>
          </div>
        </div>

        <div class="filter-bar reveal" id="designs-filter" role="group" aria-label="Filter kategori desain">
          <?php foreach ($design_categories as $key => $label): ?>
            <button type="button" class="filter-btn<?= $key === 'all' ? ' active' : '' ?>" data-filter="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>">
              <?= e($label) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="design-grid">
          <?php foreach ($designs as $design): ?>
            <button type="button" class="design-card reveal" data-category="<?= e($design['category']) ?>" data-design-json="<?= json_attr($design) ?>" aria-label="Lihat detail desain <?= e($design['title']) ?>">
              <div class="design-media">
                <img src="<?= e($design['image']) ?>" alt="Desain <?= e($design['title']) ?>" loading="lazy" decoding="async">
                <span class="design-zoom-hint" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/>
                  </svg>
                  <span>Perbesar</span>
                </span>
              </div>
              <div class="design-info">
                <div class="design-meta">
                  <span><?= e($design['categoryLabel']) ?></span>
                  <span><?= e($design['year']) ?></span>
                </div>
                <h3 class="design-title"><?= e($design['title']) ?></h3>
                <p class="design-tools"><?= e($design['tools']) ?></p>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========== 7. SOSIAL MEDIA & KONTAK ========== -->
    <section class="section" id="kontak">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-kicker">06 · Sosial Media & Kontak</span>
          <h2 class="section-title">Mari Terhubung</h2>
          <p class="section-subtitle">Tertarik berdiskusi tentang projek, desain UI/UX, atau kolaborasi organisasi? Hubungi saya melalui platform berikut.</p>
        </div>

        <div class="contact-layout">
          <div class="reveal">
            <div class="social-grid">
              <?php foreach ($socials as $soc): ?>
                <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-card">
                  <div class="social-card-icon" aria-hidden="true">
                    <?= render_icon($soc['icon']) ?>
                  </div>
                  <div class="social-card-body">
                    <div class="social-card-platform"><?= e($soc['platform']) ?></div>
                    <div class="social-card-handle"><?= e($soc['handle']) ?></div>
                  </div>
                  <svg class="social-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7 17 17 7M7 7h10v10"/>
                  </svg>
                </a>
              <?php endforeach; ?>
            </div>

            <div class="email-copy-card">
              <div>
                <div class="email-copy-label">EMAIL LANGSUNG</div>
                <div class="email-copy-value"><?= e($profile['email']) ?></div>
              </div>
              <button type="button" class="btn btn-secondary btn-sm" id="copy-email-btn" data-email="<?= e($profile['email']) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                </svg>
                <span>Salin Email</span>
              </button>
            </div>
          </div>

          <div class="contact-form-card reveal">
            <h3 class="form-title">Kirim Pesan Cepat</h3>
            <p class="form-subtitle">Form ini akan membuka draf email siap kirim ke alamat email saya.</p>

            <form id="contact-form" data-email="<?= e($profile['email']) ?>">
              <div class="form-group">
                <label for="sender-name" class="form-label">Nama Lengkap</label>
                <input type="text" id="sender-name" name="name" class="form-input" placeholder="Masukkan nama Anda" required autocomplete="name">
              </div>

              <div class="form-group">
                <label for="sender-email" class="form-label">Email Anda</label>
                <input type="email" id="sender-email" name="email" class="form-input" placeholder="nama@email.com" required autocomplete="email">
              </div>

              <div class="form-group">
                <label for="sender-message" class="form-label">Pesan</label>
                <textarea id="sender-message" name="message" class="form-textarea" placeholder="Ceritakan singkat tentang projek atau keperluan Anda..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary" style="width: 100%;">
                <span>Kirim Pesan</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ========== FOOTER ========== -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <div>© <?= e((string) $profile['year']) ?> <strong><?= e($profile['name']) ?></strong>. Dibuat dengan fokus UI/UX responsif.</div>
      <div class="mono" style="font-size: 0.78rem;">Android · iOS · iPadOS · macOS · Windows</div>
    </div>
  </footer>

  <!-- Back to top button -->
  <button type="button" class="back-to-top" aria-label="Kembali ke atas">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="m18 15-6-6-6 6"/>
    </svg>
  </button>

  <!-- ========== MODAL DETAIL (PROJEK & DESAIN) ========== -->
  <div class="modal-overlay" id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
      <button type="button" class="modal-close" id="modal-close-btn" aria-label="Tutup jendela detail">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18"/>
        </svg>
      </button>
      <div class="modal-media" id="modal-media-wrap">
        <img id="modal-img" src="" alt="">
      </div>
      <div class="modal-content">
        <div class="modal-badges" id="modal-badges"></div>
        <h3 class="modal-title" id="modal-title"></h3>
        <p class="modal-desc" id="modal-desc"></p>
        <div class="modal-details-grid" id="modal-details-grid"></div>
        <div class="modal-actions" id="modal-actions"></div>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="assets/js/app.js" defer></script>
</body>
</html>
