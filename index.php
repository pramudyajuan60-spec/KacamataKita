<?php
include "koneksi.php";
include "function.php";

$kategori = [
    ["MAN", "category-man.jpg"],
    ["WOMAN", "category-fashion.jpg"],
    ["SUNGLASSES", "sunglasses.jpg"]
];

$laris = $conn->query("SELECT * FROM product WHERE best_seller = 1 ORDER BY terjual DESC, id DESC");
$floatProduk = $conn->query("SELECT * FROM product ORDER BY terjual DESC, id DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KacamataKita - Frame &amp; Sunglasses</title>
    <link rel="icon" href="img/avatar.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=nobadge1">
</head>
<body>

    <nav class="main-nav sticky-top">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <a class="brand" href="index.php">Kacamata<span>Kita</span></a>
            <ul class="nav d-none d-lg-flex">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="#best">Best Sellers</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <button class="icon-btn" id="btnSearch" type="button" title="Search"><i class="bi bi-search"></i></button>
                <button class="icon-btn" id="btnTheme" type="button" title="Dark / Light"><i class="bi bi-moon"></i></button>
                <a class="icon-btn" href="login.php" title="Login Admin"><i class="bi bi-person"></i></a>
                <button class="icon-btn" type="button" title="Cart" id="btnCart"><i class="bi bi-cart3"></i><span class="cart-count" id="cartCount">0</span></button>
            </div>
        </div>
        <div class="container pb-3" id="searchBox" style="display:none">
            <input type="text" class="form-control form-control-lg" id="keyword" placeholder="Search kacamata... contoh: Columbia, Converse, QINA, Guy Laroche">
        </div>
    </nav>

    <header class="hero py-5" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="eyebrow">TRENDING NOW</p>
                    <h1>Discover Glasses<br>You'll Love</h1>
                    <p class="lead mt-3">Frame dan sunglasses pilihan untuk gaya dan kenyamanan matamu setiap hari.</p>
                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <a href="#best" class="btn btn-orange btn-lg px-4">Shop Now <i class="bi bi-arrow-right"></i></a>
                        <a href="#categories" class="btn btn-outline-ink btn-lg px-4">Explore Collection</a>
                    </div>
                    <p class="mt-4 mb-0"><small class="text-secondary"><i class="bi bi-clock"></i> <span id="jamDigital">--:--:--</span> WIB</small></p>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <img src="img/hero.png" alt="KacamataKita fashion model">
                        <?php foreach ($floatProduk as $i => $fp) { ?>
                        <div class="float-card float-<?= $i + 1 ?>"><img src="img/<?= e($fp["gambar"]) ?>" alt="<?= e($fp["nama"]) ?>"><strong><?= e($fp["nama"]) ?></strong><?= formatHarga($fp["harga"]) ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="feature-strip py-4">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-truck"></i></span><div><strong>Free Shipping</strong><small>On orders over Rp500.000</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-shield-lock"></i></span><div><strong>Secure Payments</strong><small>100% secure checkout</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-arrow-counterclockwise"></i></span><div><strong>Easy Returns</strong><small>30-day return policy</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-headset"></i></span><div><strong>24/7 Support</strong><small>Always here to help</small></div></div>
            </div>
        </div>
    </section>

    <section class="py-5 pb-0">
        <div class="container">
            <div id="carouselPromo" class="carousel slide promo-carousel" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/photo1.png" class="d-block w-100" alt="New Collection">
                        <div class="carousel-caption">
                            <p class="eyebrow mb-1">NEW COLLECTION</p>
                            <h2>Koleksi Frame Terbaru</h2>
                            <p>Frame untuk pria dan wanita, siap menemani harimu.</p>
                            <a href="#best" class="btn btn-orange">Shop Now</a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo2.png" class="d-block w-100" alt="Sunglasses Collection">
                        <div class="carousel-caption">
                            <p class="eyebrow mb-1">SUNGLASSES</p>
                            <h2>See The Sun In Style</h2>
                            <p>UV protection with a bold everyday look.</p>
                            <a href="#categories" class="btn btn-orange">Shop Sunglasses</a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="img/photo3.png" class="d-block w-100" alt="Flash Sale">
                        <div class="carousel-caption">
                            <p class="eyebrow mb-1">FLASH SALE</p>
                            <h2>Up To 70% Off</h2>
                            <p>Limited time deals on trending products.</p>
                            <a href="#best" class="btn btn-orange">Shop Sale</a>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselPromo" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselPromo" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <section class="py-5" id="categories">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Shop by Categories</h2>
                <a class="view-all" href="#best">View All Categories <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                <?php foreach ($kategori as $kat) { ?>
                <div class="col-md-4">
                    <div class="category-card" data-kategori="<?= e($kat[0]) ?>">
                        <img src="img/<?= e($kat[1]) ?>" alt="<?= e($kat[0]) ?>">
                        <div class="body">
                            <div><strong><?= e($kat[0]) ?></strong><small>Shop Now</small></div>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="search-result py-5" id="hasilPencarian">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0" id="judulHasil">Search Results</h2>
                <button class="btn btn-outline-ink btn-sm" id="btnTutupHasil" type="button">Tutup</button>
            </div>
            <div class="row g-4" id="isiHasil"></div>
        </div>
    </section>

    <section class="py-5" id="best">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Best Sellers</h2>
                <a class="view-all" href="#best" id="btnViewAllBest">View All Best Sellers <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <?php $nomorBest = 0; while ($row = $laris->fetch_assoc()) { $nomorBest++; ?>
                <div class="col-6 col-md-4 col-lg-3<?= $nomorBest > 3 ? " best-extra d-none" : "" ?>">
                    <article class="product-card">
                        <div class="thumb">
                            <img src="img/<?= e($row["gambar"]) ?>" alt="<?= e($row["nama"]) ?>">
                            <button class="wish-btn" type="button"><i class="bi bi-heart"></i></button>
                        </div>
                        <div class="body">
                            <h3><?= e($row["nama"]) ?></h3>
                            <small class="text-secondary"><?= e($row["kategori"]) ?></small>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="price"><?= formatHarga($row["harga"]) ?></span>
                                <button class="add-btn btn-add" type="button" data-id="<?= e($row["id"]) ?>" data-nama="<?= e($row["nama"]) ?>" data-harga="<?= e($row["harga"]) ?>" data-gambar="<?= e($row["gambar"]) ?>" data-deskripsi="<?= e($row["deskripsi"]) ?>" data-stok="<?= e($row["stok"]) ?>" data-kategori="<?= e($row["kategori"]) ?>"><i class="bi bi-cart-plus"></i></button>
                            </div>
                            <div class="stok">Stok: <?= e($row["stok"]) ?></div>
                        </div>
                    </article>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="flash">
                        <div class="row g-0 align-items-center">
                            <div class="col-7 p-4">
                                <small class="fw-bold">Flash Sale</small>
                                <h2 class="fw-bold">Up To 70% Off</h2>
                                <div class="d-flex gap-3 countdown text-center">
                                    <div><span id="cdHari">02</span><small>Days</small></div><span>:</span>
                                    <div><span id="cdJam">15</span><small>Hours</small></div><span>:</span>
                                    <div><span id="cdMenit">45</span><small>Mins</small></div><span>:</span>
                                    <div><span id="cdDetik">30</span><small>Secs</small></div>
                                </div>
                                <a href="#best" class="btn btn-light fw-bold mt-3">Shop Sale Now</a>
                            </div>
                            <div class="col-5"><img src="img/guy-laroche-gl243-black.jpg" alt="Flash sale frame"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="collection">
                        <img src="img/qina-round-metal-silver.jpg" alt="New frame collection">
                        <div class="inner">
                            <small class="fw-bold">New Collection</small>
                            <h2 class="fw-bold">Frame Collection</h2>
                            <p>Temukan frame terbaru yang cocok dengan wajahmu.</p>
                            <a href="#categories" class="btn btn-light fw-bold">Shop Collection</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="feature-strip py-4" id="about">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-patch-check"></i></span><div><strong>Premium Quality</strong><small>Guaranteed best materials</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-truck"></i></span><div><strong>Fast Delivery</strong><small>Quick and reliable shipping</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-shield-check"></i></span><div><strong>Secure Checkout</strong><small>Your data is protected</small></div></div>
                <div class="col-6 col-md-3 d-flex gap-3 justify-content-center"><span class="icon"><i class="bi bi-emoji-smile"></i></span><div><strong>Customer Satisfaction</strong><small>Top rated by our customers</small></div></div>
            </div>
        </div>
    </section>

    <footer class="site-footer" id="contact">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <h3>Mencari produk</h3>
                    <ul>
                        <li><span class="footer-text">Kacamata</span></li>
                        <li><span class="footer-text">Kacamata hitam</span></li>
                        <li><span class="footer-text">Lensa</span></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h3>Tentang pembelian</h3>
                    <ul>
                        <li><span class="footer-text">Garansi konsumen KacamataKita</span></li>
                        <li><span class="footer-text">Layanan Penggantian Lensa</span></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h3>Tentang KacamataKita</h3>
                    <ul>
                        <li><span class="footer-text">Mencari Toko</span></li>
                        <li><span class="footer-text">Layanan KacamataKita</span></li>
                        <li><span class="footer-text">Informasi perusahaan</span></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <h3>Dukungan</h3>
                    <ul>
                        <li><span class="footer-text">FAQ</span></li>
                        <li><span class="footer-text">Lingkungan yang direkomendasikan</span></li>
                        <li><span class="footer-text">Peta situs</span></li>
                        <li class="mt-3"><span class="footer-text">Untuk pelanggan baru</span></li>
                        <li><span class="footer-text">Pendaftaran anggota baru</span></li>
                    </ul>
                </div>
                <div class="col-12 col-md-4 col-lg-3 text-lg-end">
                    <h3>Hubungi kami</h3>
                    <p class="footer-phone">1500-809</p>
                </div>
            </div>
            <div class="footer-social">
                <a class="footer-wa" href="https://wa.me/6285604986134" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            </div>
            <p class="footer-copy">COPYRIGHT (C) KacamataKita. ALL RIGHTS RESERVED.</p>
            <div class="footer-bottom">
                <span><span class="footer-text">Kebijakan Privasi</span> &nbsp;|&nbsp; <span class="footer-text">SYARAT DAN KETENTUAN</span></span>
                <span class="footer-lang"><span class="flag-id"><span></span></span> Indonesia</span>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="detailNama">Detail Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <img id="detailGambar" src="" alt="" class="w-100 rounded mb-3" style="height:260px;object-fit:cover">
                    <p class="text-secondary small mb-1" id="detailKategori"></p>
                    <p id="detailDeskripsi"></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="fs-5" id="detailHarga"></strong>
                        <span class="text-secondary" id="detailStok"></span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-3">
                        <label class="form-label mb-0">Jumlah</label>
                        <input type="number" id="detailQty" class="form-control" value="1" min="1" style="width:90px">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-ink" id="btnAddCart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button type="button" class="btn btn-orange" id="btnCheckoutLangsung">Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCart" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Keranjang Belanja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div id="isiCart"></div>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                        <span>Total</span><span id="totalCart">Rp0</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-ink" data-bs-dismiss="modal">Lanjut Belanja</button>
                    <button type="button" class="btn btn-orange" id="btnCheckoutCart">Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCheckout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Checkout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div id="ringkasanCheckout" class="mb-3"></div>
                    <div class="alert alert-danger d-none" id="peringatanCheckout"></div>
                    <div class="alert alert-success d-none" id="suksesCheckout"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Penerima *</label>
                            <input type="text" id="checkoutNama" class="form-control" placeholder="Nama lengkap">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor HP / WA *</label>
                            <input type="text" id="checkoutHp" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Lengkap *</label>
                            <textarea id="checkoutAlamat" class="form-control" rows="2" placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Metode Pembayaran *</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="form-check"><input class="form-check-input metode-bayar" type="radio" name="metode" value="Credit Card" id="metodeCard"><label class="form-check-label" for="metodeCard">Credit Card</label></div>
                                <div class="form-check"><input class="form-check-input metode-bayar" type="radio" name="metode" value="COD" id="metodeCod"><label class="form-check-label" for="metodeCod">COD (Bayar di Tempat)</label></div>
                            </div>
                        </div>
                        <div class="col-12 d-none" id="bagianCard">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nomor Credit Card *</label>
                                    <input type="text" id="nomorKartu" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Berlaku Sampai *</label>
                                    <input type="text" id="expiryKartu" class="form-control" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">CVV *</label>
                                    <input type="password" id="cvvKartu" class="form-control" placeholder="123" maxlength="4">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 d-none" id="bagianCod">
                            <div class="alert alert-info mb-0">Bayar tunai saat barang sampai di alamat kamu. Siapkan uang pas ya.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-ink" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-orange" id="btnBayar">Bayar / Buat Pesanan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-box" id="toastBox"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js?v=checkout2"></script>
</body>
</html>
