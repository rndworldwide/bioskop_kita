<?php
require_once __DIR__ . '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama   = htmlspecialchars($_POST['nama']);
  $film   = htmlspecialchars($_POST['film']);
  $jumlah = intval($_POST['jumlah']);
  $kursi  = htmlspecialchars($_POST['kursi']);
  $hargaPerTiket = 50000;
  $totalHarga = $jumlah * $hargaPerTiket;
} else {
  header("Location: booking.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Metode Pembayaran - Bioskop Kita</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
/* ========== EXISTING STYLES ========== */
.hidden { display: none; }
.form-subgroup {
    margin-left: 0;
    margin-top: .5rem;
}
.small-note {
    font-size: .9rem;
    color: #666;
    margin-top: 6px;
}
.card-input {
    letter-spacing: 2px;
    font-family: monospace;
}

/* ========== UBAH WARNA KOTAK JADI BIRU ========== */
.payment-form .form-subgroup {
    background: #001832 !important;
    border: 1px solid #003058 !important;
    border-radius: 10px;
    padding: 15px;
}

.payment-form .form-subgroup label {
    color: #ffffff !important;
    font-weight: 500;
}

.payment-form .form-subgroup input,
.payment-form .form-subgroup select {
    background: #00152c !important;
    color: #ffffff !important;
    border: 1px solid #444 !important;
}

.payment-form .form-subgroup input:focus,
.payment-form .form-subgroup select:focus {
    border-color: #ffcb05 !important;
    box-shadow: 0 0 8px rgba(255, 203, 5, 0.3);
}

.payment-form .form-subgroup .small-note {
    color: #d0d0d0 !important;
}

/* select dengan logo di kanan */
.select-with-logo {
  display: flex;
  align-items: center;
  gap: 8px;
}

.select-with-logo select {
  flex: 1;
}

.select-with-logo img {
  width: 55px;
  height: 28px;
  object-fit: contain;
  opacity: 0;
  transition: opacity 0.25s ease-in-out;
  pointer-events: none;
}
  </style>
</head>
<body>
  <?php include __DIR__ . '../../includes/navbar.php'; ?>

  <section class="payment-section">
    <div class="payment-container">
      <h2>💳 Metode Pembayaran</h2>
      <p class="desc">Periksa detail pesanan Anda dan pilih metode pembayaran.</p>

      <!-- PAYMENT DETAILS -->
      <table class="payment-details-table" aria-describedby="detail-pesanan">
        <tr>
          <th>Nama</th>
          <td id="pd-nama"><?= htmlspecialchars($nama) ?></td>
        </tr>
        <tr>
          <th>Film</th>
          <td id="pd-film"><?= htmlspecialchars($film) ?></td>
        </tr>
        <tr>
          <th>Jumlah Tiket</th>
          <td id="pd-jumlah"><?= intval($jumlah) ?></td>
        </tr>
        <tr>
          <th>Kursi</th>
          <td id="pd-kursi"><?= htmlspecialchars($kursi) ?></td>
        </tr>
        <tr class="total-row">
          <th>Total Harga</th>
          <td id="pd-total">Rp<?= number_format($totalHarga, 0, ',', '.') ?></td>
        </tr>
      </table>

      <form id="paymentForm" method="post" action="proses_pembayaran.php" class="payment-form" novalidate>
        <!-- Hidden values -->
        <input type="hidden" name="nama" value="<?= $nama ?>">
        <input type="hidden" name="film" value="<?= $film ?>">
        <input type="hidden" name="jumlah" value="<?= $jumlah ?>">
        <input type="hidden" name="kursi" value="<?= $kursi ?>">
        <input type="hidden" name="total" value="<?= $totalHarga ?>">

        <!-- Voucher -->
        <div class="form-group">
          <label>Masukkan Kode Voucher</label>
          <div style="display:flex; gap:10px;">
            <input type="text" id="voucherCode" placeholder="Masukkan kode voucher" />
            <button type="button" id="applyVoucherBtn" class="btn">Terapkan</button>
          </div>
          <small id="voucherMsg" class="muted"></small>
        </div>

        <div class="form-group">
          <label for="metode">Pilih Metode Pembayaran</label>
          <select name="metode" id="metode" required>
            <option value=""> Pilih Metode Pembayaran </option>
            <option value="Kartu">Kartu Kredit / Debit</option>
            <option value="Bank Virtual Account">Bank Virtual Account</option>
            <option value="Pembayaran Instan">Pembayaran Instan (QRIS)</option>
            <option value="E-wallet">E-wallet</option>
          </select>
        </div>

        <!-- Kartu -->
        <div id="kartuFields" class="hidden form-subgroup">
          <div class="form-group">
            <label>Nomor Kartu</label>
            <input type="text" name="nomor_kartu" id="nomor_kartu" class="card-input" maxlength="19"
                   inputmode="numeric" placeholder="1234 5678 9012 3456" autocomplete="cc-number">
            <small class="small-note">Hanya angka; otomatis diformat. 13–19 digit (ditampilkan berformat 4-4-4-4).</small>
          </div>

          <div class="form-group">
            <label>Tanggal Berlaku (MM/YY)</label>
            <input type="text" name="exp_date" id="exp_date" maxlength="5" placeholder="MM/YY" inputmode="numeric" autocomplete="cc-exp">
            <small class="small-note">Masukkan format MM/YY (contoh: 12/27).</small>
          </div>

          <div class="form-group">
            <label>CVV</label>
            <input type="password" name="cvv" id="cvv" maxlength="3" inputmode="numeric" pattern="\d{3}" placeholder="123" autocomplete="cc-csc">
            <small class="small-note">CVV harus 3 digit angka.</small>
          </div>
        </div>

        <!-- Bank Virtual Account -->
        <div id="bankFields" class="hidden form-subgroup">
          <div class="form-group">
            <label>Pilih Bank</label>
            <div class="select-with-logo">
              <select name="bank" id="bank">
                <option value=""> Pilih Bank </option>
                <option value="BCA">BCA</option>
                <option value="BRI">BRI</option>
                <option value="BNI">BNI</option>
                <option value="Mandiri">Mandiri</option>
                <option value="CIMB Niaga">CIMB Niaga</option>
                <option value="BTN">BTN</option>
              </select>
              <img id="bankLogo" alt="">
            </div>
            <small class="small-note">Setelah menekan "Lanjutkan Pembayaran" akan muncul nomor rekening 20 digit untuk transfer.</small>
          </div>
        </div>

        <!-- Pembayaran Instan (QRIS saja) -->
        <div id="instanFields" class="hidden form-subgroup">
          <div class="form-group">
            <label>Pembayaran Instan</label>
            <select name="instan" id="instan">
              <option value="QRIS">QRIS</option>
            </select>
            <small class="small-note">Setelah menekan "Lanjutkan Pembayaran" akan muncul QRIS untuk discan.</small>
          </div>
        </div>

        <!-- E-wallet -->
        <div id="ewalletFields" class="hidden form-subgroup">
          <div class="form-group">
            <label>Pilih E-wallet</label>
            <div class="select-with-logo">
              <select name="ewallet" id="ewallet">
                <option value=""> Pilih E-wallet </option>
                <option value="GoPay">GoPay</option>
                <option value="OVO">OVO</option>
                <option value="DANA">DANA</option>
                <option value="ShopeePay">ShopeePay</option>
              </select>
              <img id="ewalletLogo" alt="">
            </div>
          </div>

          <div class="form-group">
            <label>Nomor Telepon (10–14 digit)</label>
            <input type="text" name="ewallet_phone" id="ewallet_phone" maxlength="14" inputmode="numeric" placeholder="Contoh: 08123456789012">
            <small class="small-note">Masukkan nomor telepon tujuan e-wallet (10–14 digit angka).</small>
          </div>
        </div>

        <button type="submit" id="submitBtn" class="btn">Lanjutkan Pembayaran</button>
      </form>
    </div>
  </section>

  <?php include __DIR__ . '../../includes/footer.php'; ?>

  <script>
    window._subtotal = <?= json_encode(floatval($totalHarga)) ?>;
  </script>

  <script>
  (function(){
    const metode = document.getElementById('metode');
    const kartuFields = document.getElementById('kartuFields');
    const bankFields = document.getElementById('bankFields');
    const instanFields = document.getElementById('instanFields');
    const ewalletFields = document.getElementById('ewalletFields');
    const submitBtn = document.getElementById('submitBtn');
    const paymentForm = document.getElementById('paymentForm');

    // field spesifik
    const cardInput = document.getElementById('nomor_kartu');
    const expInput = document.getElementById('exp_date');
    const cvvInput = document.getElementById('cvv');
    const bankInput = document.getElementById('bank');
    const instanInput = document.getElementById('instan');
    const ewalletInput = document.getElementById('ewallet');
    const ewalletPhone = document.getElementById('ewallet_phone');
    const bankLogo = document.getElementById('bankLogo');
    const ewalletLogo = document.getElementById('ewalletLogo');

    // LOGO KARTU
    let cardLogo = document.createElement('img');
    cardLogo.id = 'cardLogo';
    cardLogo.style.width = '40px';
    cardLogo.style.height = '25px';
    cardLogo.style.position = 'absolute';
    cardLogo.style.right = '10px';
    cardLogo.style.top = '38px';
    cardLogo.style.objectFit = 'contain';
    cardLogo.style.opacity = '0';
    cardLogo.style.transition = 'opacity 0.3s ease-in-out';
    cardLogo.style.pointerEvents = 'none';

    if (cardInput && cardInput.parentNode) {
      cardInput.parentNode.style.position = 'relative';
      cardInput.parentNode.appendChild(cardLogo);
    }

    function updateCardLogo(value) {
      const digits = value.replace(/\D/g, '');
      if (digits.startsWith('4')) {
        cardLogo.src = '/bioskop_kita/assets/img/visa.png';
        cardLogo.style.opacity = '1';
      } else if (/^(5[1-5]|2[2-7])/.test(digits)) {
        cardLogo.src = '/bioskop_kita/assets/img/mastercard.png';
        cardLogo.style.opacity = '1';
      } else {
        cardLogo.style.opacity = '0';
      }
    }

    // LOGO BANK & E-WALLET
    const bankLogos = {
      'BCA': '/bioskop_kita/assets/img/banks/bca.png',
      'BRI': '/bioskop_kita/assets/img/banks/bri.png',
      'BNI': '/bioskop_kita/assets/img/banks/bni.png',
      'Mandiri': '/bioskop_kita/assets/img/banks/mandiri.png',
      'CIMB Niaga': '/bioskop_kita/assets/img/banks/cimb.png',
      'BTN': '/bioskop_kita/assets/img/banks/btn.png'
    };

    const ewalletLogos = {
      'GoPay': '/bioskop_kita/assets/img/ewallet/gopay.png',
      'OVO': '/bioskop_kita/assets/img/ewallet/ovo.png',
      'DANA': '/bioskop_kita/assets/img/ewallet/dana.png',
      'ShopeePay': '/bioskop_kita/assets/img/ewallet/shopeepay.png'
    };

    if (bankInput && bankLogo) {
      bankInput.addEventListener('change', function() {
        const src = bankLogos[this.value] || '';
        if (src) {
          bankLogo.src = src;
          bankLogo.style.opacity = '1';
        } else {
          bankLogo.style.opacity = '0';
        }
        validateAll();
      });
    }

    if (ewalletInput && ewalletLogo) {
      ewalletInput.addEventListener('change', function() {
        const src = ewalletLogos[this.value] || '';
        if (src) {
          ewalletLogo.src = src;
          ewalletLogo.style.opacity = '1';
        } else {
          ewalletLogo.style.opacity = '0';
        }
        validateAll();
      });
    }

    // NAVBAR highlight (opsional, kalau masih dipakai)
    document.querySelectorAll('nav .nav-links a').forEach(a => {
      a.addEventListener('click', function(){
        document.querySelectorAll('nav .nav-links a').forEach(x => x.classList.remove('nav-selected'));
        this.classList.add('nav-selected');
      });
    });

    // SUBFORM handling
    function updateSubforms(){
      const v = metode.value;
      [kartuFields, bankFields, instanFields, ewalletFields].forEach(el => el && el.classList.add('hidden'));
      if (v === 'Kartu') kartuFields.classList.remove('hidden');
      else if (v === 'Bank Virtual Account') bankFields.classList.remove('hidden');
      else if (v === 'Pembayaran Instan') instanFields.classList.remove('hidden');
      else if (v === 'E-wallet') ewalletFields.classList.remove('hidden');
      validateAll();
    }
    metode && metode.addEventListener('change', updateSubforms);

    // VALIDATION
    function isCardValid(){
      if (!cardInput) return false;
      const numRaw = cardInput.value.replace(/\s+/g,'');
      const cvv = cvvInput.value;
      const exp = expInput.value;
      if (!/^\d{13,19}$/.test(numRaw)) return false;
      if (!/^\d{2}\/\d{2}$/.test(exp)) return false;
      const month = parseInt(exp.split('/')[0], 10);
      if (!(month >= 1 && month <= 12)) return false;
      if (!/^\d{3}$/.test(cvv)) return false;
      return true;
    }

    function isBankValid(){ return bankInput && bankInput.value.trim() !== ''; }
    function isInstanValid(){ return instanInput && instanInput.value.trim() !== ''; }
    function isEwalletValid(){
      const ew = ewalletInput && ewalletInput.value.trim() !== '';
      const ph = ewalletPhone && /^\d{10,14}$/.test(ewalletPhone.value.replace(/\s+/g,'')) ;
      return ew && ph;
    }

    function validateAll(){
      const sel = metode.value;
      let ok = false;
      if (!sel) ok = false;
      else if (sel === 'Kartu') ok = isCardValid();
      else if (sel === 'Bank Virtual Account') ok = isBankValid();
      else if (sel === 'Pembayaran Instan') ok = isInstanValid();
      else if (sel === 'E-wallet') ok = isEwalletValid();

      if (ok) {
        submitBtn.removeAttribute('disabled');
        submitBtn.classList.remove('disabled');
      } else {
        submitBtn.setAttribute('disabled','disabled');
        submitBtn.classList.add('disabled');
      }
    }

    // FORMAT INPUT
    if (cardInput) {
      cardInput.addEventListener('input', (e) => {
        let digits = e.target.value.replace(/\D/g, '').slice(0,19);
        let parts = [];
        for (let i=0;i<digits.length;i+=4) parts.push(digits.substr(i,4));
        e.target.value = parts.join(' ');
        updateCardLogo(e.target.value);
        validateAll();
      });
    }

    if (expInput) {
      expInput.addEventListener('input', (e) => {
        let v = e.target.value.replace(/\D/g,'').slice(0,4);
        if (v.length >= 3) v = v.slice(0,2) + '/' + v.slice(2);
        e.target.value = v;
        validateAll();
      });
    }

    if (cvvInput) cvvInput.addEventListener('input', (e) => {
      e.target.value = e.target.value.replace(/\D/g,'').slice(0,3);
      validateAll();
    });

    if (ewalletPhone) ewalletPhone.addEventListener('input', (e) => {
      e.target.value = e.target.value.replace(/\D/g,'').slice(0,14);
      validateAll();
    });

    ['input','change','keyup'].forEach(evt=>{
      document.querySelectorAll('#paymentForm input, #paymentForm select').forEach(el=>{
        el.addEventListener(evt, validateAll);
      });
    });

    // init awal
    updateSubforms();
    validateAll();

    paymentForm && paymentForm.addEventListener('submit', function(e){
      if (submitBtn.hasAttribute('disabled')) {
        e.preventDefault();
        alert('Form belum lengkap. Lengkapi detail pembayaran sebelum melanjutkan.');
      }
    });
  })();
  </script>
</body>
</html>
