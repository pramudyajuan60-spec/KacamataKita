$(document).ready(function () {
    if (localStorage.getItem("kacamatakita-theme") === "dark") {
        $("body").addClass("dark");
        $("#btnTheme i").attr("class", "bi bi-sun");
    }

    $("#btnTheme").click(function () {
        $("body").toggleClass("dark");
        var gelap = $("body").hasClass("dark");
        localStorage.setItem("kacamatakita-theme", gelap ? "dark" : "light");
        $("#btnTheme i").attr("class", gelap ? "bi bi-sun" : "bi bi-moon");
    });

    $("#btnSearch").click(function () {
        $("#searchBox").slideToggle(200, function () {
            $("#keyword").focus();
        });
    });

    function tampilHasil(judul, keyword, kategori) {
        $.ajax({
            url: "product_search.php",
            type: "POST",
            data: { keyword: keyword, kategori: kategori },
            success: function (result) {
                $("#judulHasil").text(judul);
                $("#isiHasil").html(result);
                $("#hasilPencarian").slideDown(200);
                $("html, body").animate({ scrollTop: $("#hasilPencarian").offset().top - 80 }, 300);
            }
        });
    }

    $("#keyword").on("keyup", function () {
        var keyword = $(this).val().trim();
        if (keyword === "") {
            $("#hasilPencarian").slideUp(200);
            return;
        }
        tampilHasil("Search: " + keyword, keyword, "");
    });

    $("#btnViewAllProducts").click(function (e) {
        e.preventDefault();
        tampilHasil("All Products", "", "");
    });

    $(".category-card").click(function () {
        var kategori = $(this).data("kategori");
        tampilHasil("Category: " + kategori, "", kategori);
    });

    $("#btnTutupHasil").click(function () {
        $("#hasilPencarian").slideUp(200);
        $("#keyword").val("");
    });


    $(document).on("click", ".wish-btn", function () {
        $(this).toggleClass("active");
        $(this).find("i").attr("class", $(this).hasClass("active") ? "bi bi-heart-fill" : "bi bi-heart");
    });

    function jamDigital() {
        var sekarang = new Date();
        var jam = String(sekarang.getHours()).padStart(2, "0");
        var menit = String(sekarang.getMinutes()).padStart(2, "0");
        var detik = String(sekarang.getSeconds()).padStart(2, "0");
        $("#jamDigital").text(jam + ":" + menit + ":" + detik);
    }
    jamDigital();
    setInterval(jamDigital, 1000);

    var target = localStorage.getItem("kacamatakita-flash");
    if (!target || target < Date.now()) {
        target = Date.now() + (2 * 24 * 60 * 60 + 15 * 60 * 60 + 45 * 60) * 1000;
        localStorage.setItem("kacamatakita-flash", target);
    }
    function countdown() {
        var sisa = Math.max(0, target - Date.now());
        var hari = Math.floor(sisa / 86400000);
        var jam = Math.floor(sisa % 86400000 / 3600000);
        var menit = Math.floor(sisa % 3600000 / 60000);
        var detik = Math.floor(sisa % 60000 / 1000);
        $("#cdHari").text(String(hari).padStart(2, "0"));
        $("#cdJam").text(String(jam).padStart(2, "0"));
        $("#cdMenit").text(String(menit).padStart(2, "0"));
        $("#cdDetik").text(String(detik).padStart(2, "0"));
    }
    countdown();
    setInterval(countdown, 1000);

    $("#btnViewAllBest").click(function (e) {
        e.preventDefault();
        var ekstra = $(".best-extra");
        if (ekstra.hasClass("d-none")) {
            ekstra.removeClass("d-none");
            $(this).html("View Less Best Sellers <i class=\"bi bi-arrow-up\"></i>");
        } else {
            ekstra.addClass("d-none");
            $(this).html("View All Best Sellers <i class=\"bi bi-arrow-right\"></i>");
            $("html, body").animate({ scrollTop: $("#best").offset().top - 80 }, 300);
        }
    });
    function formatRp(angka) {
        return "Rp" + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function ambilCart() {
        try { return JSON.parse(localStorage.getItem("kacamatakita-cart")) || []; }
        catch (e) { return []; }
    }

    function simpanCart(cart) {
        localStorage.setItem("kacamatakita-cart", JSON.stringify(cart));
        var totalItem = cart.reduce(function (a, b) { return a + b.qty; }, 0);
        $("#cartCount").text(totalItem);
    }

    simpanCart(ambilCart());

    var produkDetail = null;
    var checkoutItems = [];
    var checkoutDariCart = false;

    $(document).on("click", ".btn-add", function () {
        produkDetail = {
            id: parseInt($(this).data("id")),
            nama: $(this).data("nama"),
            harga: parseFloat($(this).data("harga")),
            gambar: $(this).data("gambar"),
            deskripsi: $(this).data("deskripsi"),
            stok: parseInt($(this).data("stok")),
            kategori: $(this).data("kategori")
        };
        $("#detailNama").text(produkDetail.nama);
        $("#detailGambar").attr("src", "img/" + produkDetail.gambar);
        $("#detailKategori").text("Kategori: " + produkDetail.kategori);
        $("#detailDeskripsi").text(produkDetail.deskripsi);
        $("#detailHarga").text(formatRp(produkDetail.harga));
        $("#detailStok").text("Stok: " + produkDetail.stok);
        $("#detailQty").val(1).attr("max", produkDetail.stok);
        new bootstrap.Modal(document.getElementById("modalDetail")).show();
    });

    function tambahKeCart(produk, qty) {
        var cart = ambilCart();
        var ada = cart.find(function (c) { return c.id === produk.id; });
        if (ada) { ada.qty += qty; } else { cart.push({ id: produk.id, nama: produk.nama, harga: produk.harga, gambar: produk.gambar, qty: qty }); }
        simpanCart(cart);
    }

    $("#btnAddCart").click(function () {
        var qty = Math.max(1, parseInt($("#detailQty").val()) || 1);
        tambahKeCart(produkDetail, qty);
        bootstrap.Modal.getInstance(document.getElementById("modalDetail")).hide();
        $("#toastBox").text(produkDetail.nama + " masuk keranjang.").fadeIn(200).delay(1600).fadeOut(300);
    });

    function tampilCart() {
        var cart = ambilCart();
        if (cart.length === 0) {
            $("#isiCart").html("<p class=\"text-center text-secondary py-4\">Keranjang masih kosong.</p>");
            $("#totalCart").text("Rp0");
            return;
        }
        var html = "";
        var total = 0;
        cart.forEach(function (c, i) {
            total += c.harga * c.qty;
            html += "<div class=\"d-flex align-items-center gap-3 border-bottom py-2\">"
                + "<img src=\"img/" + c.gambar + "\" style=\"width:64px;height:52px;object-fit:cover;border-radius:8px\">"
                + "<div class=\"flex-grow-1\"><strong>" + c.nama + "</strong><br><small class=\"text-secondary\">" + formatRp(c.harga) + "</small></div>"
                + "<input type=\"number\" min=\"1\" class=\"form-control qty-cart\" data-index=\"" + i + "\" value=\"" + c.qty + "\" style=\"width:76px\">"
                + "<strong style=\"min-width:110px;text-align:right\">" + formatRp(c.harga * c.qty) + "</strong>"
                + "<button type=\"button\" class=\"btn btn-outline-danger btn-sm hapus-cart\" data-index=\"" + i + "\"><i class=\"bi bi-trash\"></i></button>"
                + "</div>";
        });
        $("#isiCart").html(html);
        $("#totalCart").text(formatRp(total));
    }

    $("#btnCart").click(function () {
        tampilCart();
        new bootstrap.Modal(document.getElementById("modalCart")).show();
    });

    $(document).on("change", ".qty-cart", function () {
        var cart = ambilCart();
        cart[$(this).data("index")].qty = Math.max(1, parseInt($(this).val()) || 1);
        simpanCart(cart);
        tampilCart();
    });

    $(document).on("click", ".hapus-cart", function () {
        var cart = ambilCart();
        cart.splice($(this).data("index"), 1);
        simpanCart(cart);
        tampilCart();
    });

    function bukaCheckout(items, dariCart) {
        checkoutItems = items;
        checkoutDariCart = dariCart;
        var total = items.reduce(function (a, b) { return a + b.harga * b.qty; }, 0);
        var html = items.map(function (c) {
            return "<div class=\"d-flex justify-content-between\"><span>" + c.nama + " x" + c.qty + "</span><strong>" + formatRp(c.harga * c.qty) + "</strong></div>";
        }).join("");
        html += "<hr><div class=\"d-flex justify-content-between fw-bold fs-5\"><span>Total Bayar</span><span>" + formatRp(total) + "</span></div>";
        $("#ringkasanCheckout").html(html);
        $("#peringatanCheckout").addClass("d-none");
        $("#suksesCheckout").addClass("d-none");
        new bootstrap.Modal(document.getElementById("modalCheckout")).show();
    }

    $("#btnCheckoutLangsung").click(function () {
        var qty = Math.max(1, parseInt($("#detailQty").val()) || 1);
        bootstrap.Modal.getInstance(document.getElementById("modalDetail")).hide();
        bukaCheckout([{ id: produkDetail.id, nama: produkDetail.nama, harga: produkDetail.harga, gambar: produkDetail.gambar, qty: qty }], false);
    });

    $("#btnCheckoutCart").click(function () {
        var cart = ambilCart();
        if (cart.length === 0) {
            $("#toastBox").text("Keranjang masih kosong.").fadeIn(200).delay(1600).fadeOut(300);
            return;
        }
        bootstrap.Modal.getInstance(document.getElementById("modalCart")).hide();
        bukaCheckout(cart, true);
    });

    $(".metode-bayar").change(function () {
        var metode = $(this).val();
        $("#bagianCard").toggleClass("d-none", metode !== "Credit Card");
        $("#bagianCod").toggleClass("d-none", metode !== "COD");
    });

    function peringatan(pesan) {
        $("#peringatanCheckout").text(pesan).removeClass("d-none");
    }

    $("#btnBayar").click(function () {
        var nama = $("#checkoutNama").val().trim();
        var hp = $("#checkoutHp").val().trim();
        var alamat = $("#checkoutAlamat").val().trim();
        var metode = $(".metode-bayar:checked").val();
        if (nama === "") { peringatan("Masukkan nama penerima dulu."); return; }
        if (hp === "") { peringatan("Masukkan nomor HP / WA dulu."); return; }
        if (alamat === "") { peringatan("Masukkan alamat lengkap dulu. Alamat wajib diisi untuk pengiriman."); return; }
        if (!metode) { peringatan("Pilih metode pembayaran dulu: Credit Card atau COD."); return; }
        var payload = { nama: nama, no_hp: hp, alamat: alamat, metode: metode, items: checkoutItems };
        if (metode === "Credit Card") {
            var nomor = $("#nomorKartu").val().replace(/\D/g, "");
            var expiry = $("#expiryKartu").val().trim();
            var cvv = $("#cvvKartu").val().trim();
            if (nomor === "" || expiry === "" || cvv === "") {
                peringatan("Masukkan data Credit Card: nomor kartu, masa berlaku, dan CVV.");
                return;
            }
            payload.nomor_kartu = nomor;
            payload.expiry_kartu = expiry;
            payload.cvv_kartu = cvv;
        }
        $("#peringatanCheckout").addClass("d-none");
        $.ajax({
            url: "checkout.php",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify(payload),
            success: function (res) {
                if (res.sukses) {
                    if (checkoutDariCart) { simpanCart([]); }
                    $("#suksesCheckout").html("Pesanan <strong>#" + res.order_id + "</strong> berhasil dibuat dengan total <strong>" + formatRp(res.total) + "</strong>. Admin akan memproses pesanan kamu. Terima kasih!").removeClass("d-none");
                } else {
                    peringatan(res.pesan);
                }
            },
            error: function () { peringatan("Checkout gagal. Coba lagi ya."); }
        });
    });

});
