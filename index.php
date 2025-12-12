<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';



$profile = [
    'nama' => 'Chairul Iman - (Aozora)',
    'judul' => 'Web Artisan of the Rising Dawn — Mencipta Kode Seindah Sakura yang Gugur',
    'lokasi' => 'Pekalongan, Indonesia',
    'email' => 'khoirulimann15@gmail.com',
    'bio' => "Di setiap baris kode, aku menanam ketenangan seperti hujan yang turun di Kyoto. 
              Aku percaya bahwa desain bukan hanya tampilan, tapi harmoni antara pikiran dan keindahan. 
              Dengan semangat 'Aozora', aku terus belajar, menyempurnakan setiap detail, 
              dan menghadirkan karya digital yang berjiwa manusia.",
    'foto' => 'foto1.jpg'
];


$projects = [
    [
        'title' => 'Japanese Learning Application',
        'desc' => 'Aplikasi untuk pembelajaran Bahasa Jepang dari dasar.',
        'img' => 'assets/img/sakura.png',
        'tags' => ['PHP', 'MySQL', 'Bootstrap'],
        'link' => '#'
    ],
    [
        'title' => 'Sistem Sakura Glow Salon',
        'desc' => 'Aplikasi untuk pengelolaan sistem salon dengan nuansa bunga sakura.',
        'img' => 'assets/img/salon.png',
        'tags' => ['CodeIgniter 4', 'MySQL', 'Bootstrap'],
        'link' => '#'
    ],
    [
        'title' => 'Aplikasi Manajemen Peternakan',
        'desc' => 'Sistem manajemen kandang, pakan, dan periode terstruktur menggunakan CI4.',
        'img' => 'assets/img/farm.png',
        'tags' => ['CodeIgniter 4', 'MySQL', 'Bootstrap'],
        'link' => '#'
    ],
];

// Kirim email pakai PHPMailer
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_name'])) {
    $nama = strip_tags($_POST['contact_name']);
    $email = filter_var($_POST['contact_email'], FILTER_VALIDATE_EMAIL);
    $message = strip_tags($_POST['contact_message']);

    if ($email) {
        $mail = new PHPMailer(true);

        try {
            // Konfigurasi SMTP Gmail
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'khoirulimann15@gmail.com'; // email kamu
            $mail->Password = 'flrq shkd slxy lzsn'; // ganti dengan App Password Gmail kamu
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Pengaturan pengirim dan penerima
            $mail->setFrom('khoirulimann15@gmail.com', 'Portofolio Chairul Iman');
            $mail->addAddress('khoirulimann15@gmail.com'); // email penerima (kamu sendiri)
            $mail->addReplyTo($email, $nama);

            // Isi email
            $mail->isHTML(true);
            $mail->Subject = "Pesan dari portofolio: $nama";
            $mail->Body = "
                <b>Nama:</b> $nama <br>
                <b>Email:</b> $email <br><br>
                <b>Pesan:</b><br>
                $message
            ";

            $mail->send();
            $sent = true;
        } catch (Exception $e) {
            error_log("Email gagal dikirim: {$mail->ErrorInfo}");
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($profile['nama']) ?> • Portfolio</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root{--accent:#6C63FF;--muted:#6b7280;--bg:#0f172a}
        *{box-sizing:border-box}
        
        body{font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial;smooth-font-smoothing:antialiased;margin:0;color:#0b1220;background:linear-gradient(180deg,#0b1220 0%, #071029 100%);}
        .container{max-width:1100px;margin:0 auto;padding:32px}
        header{display:flex;align-items:center;justify-content:space-between;gap:16px}
        .brand{display:flex;align-items:center;gap:12px}
        .brand img{width:48px;height:48px;border-radius:10px;object-fit:cover;box-shadow:0 6px 18px rgba(108,99,255,0.16)}
        .brand h1{font-size:18px;margin:0;color:white}
        nav a{color:#cbd5e1;text-decoration:none;margin-left:18px;font-weight:600}
        .hero{display:grid;grid-template-columns:1fr 420px;gap:32px;margin-top:28px;align-items:center}

        .card{background:linear-gradient(180deg, rgba(255, 0, 0, 0.02), rgba(255,255,255,0.01));padding:22px;border-radius:12px;box-shadow:0 6px 30px rgba(2,6,23,0.6);border:1px solid rgba(255,255,255,0.03)}

        .intro h2{color:white;margin:0 0 10px;font-size:28px}
        .intro p{color:var(--muted);line-height:1.6}
        .cta{margin-top:18px}
        .btn{display:inline-block;padding:10px 16px;border-radius:10px;background:var(--accent);color:white;font-weight:700;text-decoration:none;box-shadow:0 6px 18px rgba(108,99,255,0.18)}

        .profile {text-align:center}
        .profile img{width:160px;height:160px;border-radius:18px;object-fit:cover;border:4px solid rgba(255,255,255,0.03)}
        .profile h3{color:white;margin:12px 0 6px}
        .profile p{color:var(--muted);margin:0}

        section{margin-top:28px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}

        .proj{position:relative;overflow:hidden;border-radius:12px}
        .proj img{width:100%;height:170px;object-fit:cover;display:block}
        .proj .meta{padding:12px;background:linear-gradient(180deg,transparent,rgba(0,0,0,0.25));color:white}
        .tags{margin-top:8px}
        .tag{display:inline-block;padding:6px 8px;border-radius:999px;background:rgba(255,255,255,0.04);margin-right:6px;font-size:12px;color:#d1d5db}

        footer{margin-top:48px;padding:22px;text-align:center;color:var(--muted)}

        /* responsive */
        @media (max-width:880px){.hero{grid-template-columns:1fr}.container{padding:18px}}

        /* subtle hover */
        .proj:hover img{transform:scale(1.04);transition:transform .45s}


/* Container sakura di belakang seluruh halaman */
#sakura-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none; /* Tidak bisa diklik */
    z-index: -1; /* Paling belakang */
  }

  .sakura {
    position: absolute;
    top: -10px;
    background: url('assets/img/sakuraa.png') no-repeat center center;
    background-size: contain;
    width: 25px;
    height: 25px;
    opacity: 0.8;
    animation: fall linear infinite;
  }

  @keyframes fall {
    0% {
      transform: translateY(0) rotate(0deg);
      opacity: 1;
    }
    100% {
      transform: translateY(100vh) rotate(360deg);
      opacity: 0.6;
    }
  }

  /* Pastikan semua konten utama berada di atas efek */
  body > *:not(#sakura-container) {
    position: relative;
    z-index: 1;
  }

    </style>
</head>
<body>
<div id="sakura-container"></div>
    <div class="container">
        <header>
            <div class="brand">
                <img src="foto2.jpg"<?= $profile['foto'] ?> alt="profile">
                <div>
                    <h1><?= htmlspecialchars($profile['nama']) ?></h1>
                    <div style="color:var(--muted);font-size:13px"><?= htmlspecialchars($profile['judul']) ?></div>
                </div>
            </div>
            <nav>
                <a href="#about">About</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </nav>
        </header>

        <main>
            <div class="hero">
                <div class="intro card">
                    <h2>Hi, saya <?= htmlspecialchars($profile['nama']) ?>.</h2>
                    <p><?= htmlspecialchars($profile['bio']) ?></p>
                    <div class="cta">
                        <a class="btn" href="#projects">Lihat Proyek</a>
                        <a style="margin-left:10px;color:#cbd5e1;text-decoration:none;font-weight:700" href="#contact">Hubungi</a>
                    </div>

                    <section id="about" style="margin-top:18px">
                    <h3 style="color:white">Tentang Saya</h3>
                <p style="color:var(--muted)">
Saya adalah Chairul Iman, seorang pengembang web yang percaya bahwa teknologi adalah seni dalam bentuk logika. 
Saya senang menciptakan sistem yang tidak hanya berfungsi dengan baik, tetapi juga memiliki keindahan dalam kesederhanaannya. 
Sebagai mahasiswa di Institut Widya Pratama Pekalongan, saya aktif dalam organisasi, menjadi ketua UKM Pengembangan Komputer, serta pemateri yang berbagi pengetahuan seputar dunia digital.  
Terinspirasi oleh filosofi Jepang seperti <em>Aozora</em> dan <em>Takane</em>, saya terus belajar, memperbaiki diri, dan menghadirkan karya yang bermakna bagi banyak orang.
</p>

                        <ul style="color:var(--muted);margin-top:10px">
                            <li>Lokasi: <?= htmlspecialchars($profile['lokasi']) ?></li>
                            <li>Email: <?= htmlspecialchars($profile['email']) ?></li>
                        </ul>
                    </section>
                </div>

                <aside class="card profile">
                    <img src="foto1.jpg"<?= $profile['foto'] ?> alt="Foto Profil">
                    <h3><?= htmlspecialchars($profile['nama']) ?></h3>
                    <p><?= htmlspecialchars($profile['judul']) ?></p>
                    <div style="margin-top:10px">
                        <a class="btn" href="#contact">Hire Me</a>
                    </div>
                </aside>
            </div>


            <!-- Pengalaman & Prestasi -->
            <section id="experience">
    <h3 style="color:white;margin-top:28px">Pengalaman & Prestasi</h3>
    <p style="color:var(--muted)">Beberapa pengalaman dan pencapaian yang saya peroleh selama perjalanan akademik dan profesional.</p>

    <div class="grid" style="margin-top:14px">
        <div class="card">
            <h4 style="color:white;margin-top:0">Duta Kampus Institut Widya Pratama</h4>
            <p style="color:var(--muted);margin:6px 0">
                Terpilih sebagai duta kampus, aktif dalam promosi kampus, serta menjadi perwakilan dalam kegiatan eksternal dan internal kampus.
            </p>
        </div>

        <div class="card">
            <h4 style="color:white;margin-top:0">Ketua Umum UKM Pengembangan Komputer</h4>
            <p style="color:var(--muted);margin:6px 0">
                Memimpin organisasi, mengatur program pelatihan IT, dan mengembangkan sistem berbasis web untuk kegiatan UKM.
            </p>
        </div>

        <div class="card">
            <h4 style="color:white;margin-top:0">Pemateri & Editor</h4>
            <p style="color:var(--muted);margin:6px 0">
                Aktif memberikan materi seputar teknologi dan literasi digital, serta menjadi editor dalam publikasi kampus.
            </p>
        </div>

        <div class="card">
    <h4 style="color:white;margin-top:0">Designer UI/UX</h4>
    <p style="color:var(--muted);margin:6px 0">
        Berpengalaman merancang antarmuka yang intuitif dan estetik, 
        dengan fokus pada pengalaman pengguna yang lembut, efisien, dan bermakna. 
        Setiap desain saya lahir dari keseimbangan antara fungsi, visual, dan emosi.
    </p>
</div>

    </div>
</section>


            <section id="projects">
                <h3 style="color:white">Projects</h3>
                <p style="color:var(--muted)">Beberapa proyek pilihan — klik untuk melihat detail.</p>

                <div class="grid" style="margin-top:12px">
                    <?php foreach($projects as $i => $p): ?>
                        <article class="proj card" data-index="<?= $i ?>">
                            <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['title']) ?>">
                            <div class="meta">
                                <strong><?= htmlspecialchars($p['title']) ?></strong>
                                <p style="margin:6px 0 0;font-size:13px;color:#cbd5e1"><?= htmlspecialchars($p['desc']) ?></p>
                                <div class="tags">
                                    <?php foreach($p['tags'] as $t): ?>
                                        <span class="tag"><?= htmlspecialchars($t) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="contact">
    <h3 style="color:white;margin-top:22px">Contact</h3>
    <p style="color:var(--muted)">Tinggalkan pesan, saya akan membalas secepatnya.</p>

    <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:12px">
        <div style="flex:1;min-width:260px" class="card">
            <?php if($sent): ?>
                <div style="padding:12px;background:rgba(34,197,94,0.08);border-radius:8px;color:#bbf7d0">
                    Pesan berhasil dikirim. Terima kasih!
                </div>
            <?php endif; ?>
            <form method="post" action="#contact">
                <label style="display:block;color:var(--muted);font-weight:600;margin-bottom:6px">Nama</label>
                <input name="contact_name" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:white">

                <label style="display:block;color:var(--muted);font-weight:600;margin:10px 0 6px">Email</label>
                <input name="contact_email" type="email" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:white">

                <label style="display:block;color:var(--muted);font-weight:600;margin:10px 0 6px">Pesan</label>
                <textarea name="contact_message" rows="5" style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:white"></textarea>

                <button type="submit" class="btn" style="margin-top:10px">Kirim</button>
            </form>
        </div>

        <div style="flex:1;min-width:240px" class="card">
            <h4 style="color:white;margin-top:0">Info Kontak</h4>
            <p style="color:var(--muted);margin-top:6px">Email: <?= htmlspecialchars($profile['email']) ?></p>
            <p style="color:var(--muted);margin-top:6px">Lokasi: <?= htmlspecialchars($profile['lokasi']) ?></p>

            <div style="margin-top:12px">
    <a href="https://www.instagram.com/yuu_aozora" target="_blank" style="text-decoration:none;margin-right:8px;color:#E1306C;">
        <i class="fa-brands fa-instagram"></i> Instagram
    </a>
    <a href="https://wa.me/6287826108793" target="_blank" style="text-decoration:none;margin-right:8px;color:#25D366;">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
    </a>
</div>

        </div>
    </div>
</section>


        </main>

        <footer>
            <small>&copy; <?= date('Y') ?> <?= htmlspecialchars($profile['nama']) ?> — Built with ❤️ - Takane Komori</small>
        </footer>

    </div>

    <script>
        // interaksi ringan: klik project untuk membuka modal (simple)
        const projects = <?php echo json_encode($projects); ?>;
        document.querySelectorAll('.proj').forEach(card => {
            card.addEventListener('click', () => {
                const idx = card.getAttribute('data-index');
                const p = projects[idx];
                // simple modal using alert (bisa tingkatkan). Akan menampilkan judul & deskripsi
                alert(p.title + "\n\n" + p.desc + "\n\nTags: " + p.tags.join(', '));
            });
        });
    </script>

<script>
  const sakuraContainer = document.getElementById('sakura-container');

function createSakura() {
  const sakura = document.createElement('div');
  sakura.classList.add('sakura');
  sakura.style.left = Math.random() * 100 + 'vw';
  sakura.style.animationDuration = (Math.random() * 5 + 10) + 's'; // durasi 10-15 detik
  sakura.style.width = sakura.style.height = (Math.random() * 15 + 10) + 'px';
  sakuraContainer.appendChild(sakura);

  setTimeout(() => {
    sakura.remove();
  }, 15000); // hapus setelah 15 detik
}

// interval diperpanjang agar tidak terlalu banyak
setInterval(createSakura, 800); // sakura muncul setiap 0.8 detik

</script>



</body>
</html>
