<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rice Bowl Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --red-1: #ff3b30;
      --red-2: #b71c1c;
      --orange: #ff6d00;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #fffdfd;
      color: #2c2c2c;
    }

    /* ===== HERO ===== */
    .hero {
      position: relative;
      height: 340px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: url("images/bg-chili.jpg") center/cover no-repeat;
      animation: zoomBg 14s ease-in-out infinite alternate;
      filter: brightness(0.8);
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.5);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      color: #fff;
      padding: 0 20px;
    }
    .hero-content h1 {
      font-size: 40px;
      font-weight: 700;
      text-shadow: 0 0 12px rgba(255,0,0,0.6);
    }
    .hero-content p {
      margin-top: 12px;
      font-size: 16px;
      color: #ffecec;
    }
    @keyframes zoomBg {
      from { transform: scale(1); }
      to   { transform: scale(1.1); }
    }

    /* ===== PRODUCT ===== */
    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 22px;
      padding: 40px 20px;
      margin-top: -40px;
    }
    .card {
      background: #fff;
      border-radius: 14px;
      padding: 18px;
      width: 280px;
      box-shadow: 0 8px 18px rgba(0,0,0,0.15);
      border-top: 6px solid var(--red-1);
      transition: transform .2s;
    }
    .card:hover {
      transform: translateY(-6px);
    }
    .card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
      border-radius: 10px;
    }
    .card h3 {
      margin: 12px 0 6px;
      font-size: 18px;
      font-weight: 600;
      color: var(--red-2);
    }
    .harga {
      font-weight: 700;
      color: var(--orange);
      margin-bottom: 8px;
    }
    .card p {
      font-size: 14px;
      color: #444;
    }
    input {
      width: 92%;
      padding: 10px;
      margin: 6px 0;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
    .btn {
      display: inline-block;
      width: 95%;
      padding: 10px;
      background: linear-gradient(90deg,var(--red-1),var(--orange));
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn:hover {
      background: linear-gradient(90deg,var(--orange),var(--red-1));
    }

    /* ===== FOOTER ===== */
    footer {
      background: linear-gradient(90deg,var(--red-1),var(--red-2));
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
    footer p { margin: 6px 0; font-size: 14px; }
  </style>
</head>
<body>
  <!-- HERO -->
  <section class="hero" aria-label="Banner Rice Bowl Shop"> <div class="hero__bg" aria-hidden="true"></div> 
  <div class="hero__overlay" aria-hidden="true"></div>
   <div class="hero__content"> <h1>🍲 Rice Bowl Shop</h1> 
   <p> Selamat datang di <strong>Rice Bowl Shop</strong> — tempat rice bowl pedas favorit! Nikmati sambal khas yang menggoda, bahan segar, dan porsi yang memuaskan. Lezat, pedas, dan bikin nagih — sekali coba pasti kembali lagi! </p> 
</div>
 </section>

  <!-- PRODUK -->
  <div class="container">
    <div class="card">
      <img src="images/matah.jpg" alt="Rice Bowl Ayam Sambal Matah">
      <h3>Rice Bowl Ayam Sambal Matah</h3>
      <div class="harga">Rp 10.000</div>
      <p>Nasi hangat dengan ayam crispy sambal matah pedas segar</p>
      <input type="text" id="nama1" placeholder="Nama">
      <input type="text" id="alamat1" placeholder="Alamat">
      <input type="number" id="jumlah1" placeholder="Jumlah" value="1" min="1">
      <button class="btn" onclick="pesanWA('Rice Bowl Ayam Sambal Matah','nama1','alamat1','jumlah1')">🔥 Pesan Sekarang</button>
    </div>

    <div class="card">
      <img src="images/bawang.jpg" alt="Rice Bowl Ayam Sambal Bawang">
      <h3>Rice Bowl Ayam Sambal Bawang</h3>
      <div class="harga">Rp 10.000</div>
      <p>Nasi hangat dengan ayam crispy sambal bawang gurih pedas</p>
      <input type="text" id="nama2" placeholder="Nama">
      <input type="text" id="alamat2" placeholder="Alamat">
      <input type="number" id="jumlah2" placeholder="Jumlah" value="1" min="1">
      <button class="btn" onclick="pesanWA('Rice Bowl Ayam Sambal Bawang','nama2','alamat2','jumlah2')">🔥 Pesan Sekarang</button>
    </div>

    <div class="card">
      <img src="images/esteh.jpg" alt="Es Teh Manis">
      <h3>Es Teh Manis</h3>
      <div class="harga">Rp 3.000</div>
      <p>Minuman segar es teh manis untuk menemani rice bowl</p>
      <input type="text" id="nama3" placeholder="Nama">
      <input type="text" id="alamat3" placeholder="Alamat">
      <input type="number" id="jumlah3" placeholder="Jumlah" value="1" min="1">
      <button class="btn" onclick="pesanWA('Es Teh Manis','nama3','alamat3','jumlah3')">🔥 Pesan Sekarang</button>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <p>📍 Alamat: Jl. HJ.Khomarudin, Rajabasa, Bandar Lampung</p>
    <p>📞 WhatsApp: 0822-1992-4770</p>
    <p>© 2025 Rice Bowl Shop — Pedasnya Bikin Bahagia 🌶️</p>
  </footer>

  <script>
    function pesanWA(produk, namaId, alamatId, jumlahId) {
      let nama = document.getElementById(namaId).value;
      let alamat = document.getElementById(alamatId).value;
      let jumlah = document.getElementById(jumlahId).value;

      let pesan = `Halo, saya mau pesan:%0A` +
                  `Produk: ${produk}%0A` +
                  `Nama: ${nama}%0A` +
                  `Alamat: ${alamat}%0A` +
                  `Jumlah: ${jumlah}`;
      let noWA = "6282219924770"; // nomor WA tujuan
      window.open(`https://wa.me/${noWA}?text=${pesan}`, "_blank");
    }
  </script>
</body>
</html>
