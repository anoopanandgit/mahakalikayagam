<?php
require __DIR__ . '/common.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['homam'] ?? ''));
$item = homam($slug);
if (!$item) {
  http_response_code(404);
  page_head('ഹോമം കണ്ടെത്താനായില്ല');
  echo '<main class="shell"><h1>ഹോമം കണ്ടെത്താനായില്ല</h1><a href="../index.html#rituals">തിരികെ പോകുക</a></main>';
  page_foot();
  exit;
}
$_SESSION['booking_csrf'] = bin2hex(random_bytes(24));
$amount = (int)$item['amount'];
page_head('ഹോമം ബുക്കിംഗ് · ' . $item['name']);
?>
<header class="top"><a href="../index.html" class="brand">ॐ <span>മഹാകാളികായാഗം 2027</span></a><span>ഓൺലൈൻ ബുക്കിംഗ്</span></header>
<main class="shell">
  <a class="back" href="../index.html#rituals">← പൂജകളും ഹോമങ്ങളും</a>
  <section class="booking-grid">
    <div class="intro">
      <p class="eyebrow">പൗർണമിക്കാവ് · 2027 മേയ് 11–20</p>
      <h1>ബുക്കിംഗ്</h1>
      <p class="muted">ദേവീസന്നിധിയിൽ സമർപ്പിക്കുന്ന നിങ്ങളുടെ വഴിപാട് ബുക്കിംഗ് വിവരങ്ങൾ ഇവിടെ നൽകാം.</p>
      <div class="homam-card"><small>തിരഞ്ഞെടുത്ത ഹോമം / പൂജ</small>
        <h2><?= h($item['name']) ?></h2>
        <div class="amount"><?= $amount > 0 ? '₹' . number_format($amount, 2) : 'തുക സ്ഥിരീകരിച്ചിട്ടില്ല' ?></div>
        <p>പൗർണമിക്കാവ് ശ്രീ ബാലത്രിപുരസുന്ദരി ദേവി ക്ഷേത്രം</p>
      </div>
      <!-- <div class="secure-note">🔒 സുരക്ഷിത പേയ്‌മെന്റ് · Razorpay</div> --><br>
        <div class="homam-card payment-qr-card">
        <img class="poojaqr" src="../assets/pooja_qr.png" alt="Payment QR code">
        <p>പേയ്‌മെന്റ് പൂർത്തിയാക്കുന്നതിനായി നൽകിയിരിക്കുന്ന QR Code ഉപയോഗിക്കുക.</p>
       <!-- <p style="text-align: center;font-size: 1.1em;"><small> </small><b> vyapar.177023368815@hdfcbank</b></p> -->
       </div>
    </div>
    <form class="form-card" id="bookingForm" method="POST" action="pay.php" enctype="multipart/form-data">
      <h2>ഭക്തജനങ്ങളുടെ വിവരങ്ങൾ</h2>
      <input type="hidden" name="homam" value="<?= h($slug) ?>">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['booking_csrf']) ?>">
      <label>പേര് <b>*</b>
      <input name="name" required maxlength="180" autocomplete="name" placeholder="പൂർണ്ണ പേര്"></label>
      <div class="two">
        <label>മൊബൈൽ നമ്പർ <b>*</b>
        <input name="phone" required maxlength="30" inputmode="tel" autocomplete="tel" placeholder="+91"></label><label>ഇമെയിൽ <b>*</b>
        <input name="email" type="email" required maxlength="190" autocomplete="email" placeholder="name@example.com"></label></div>
      <label>നക്ഷത്രം<input name="nakshatra" maxlength="100" placeholder="നക്ഷത്രം (ഐച്ഛികം)"></label>
      <label>വിലാസം<textarea name="address" rows="2" maxlength="1500" placeholder="വിലാസം"></textarea>
    </label>
      <label>സങ്കൽപ്പം / പ്രത്യേക നിർദ്ദേശം<textarea name="sankalpam" rows="3" maxlength="1500" placeholder="ഐച്ഛികം"></textarea>
    </label>
      <?php if ($amount <= 0): ?><div class="notice">ഈ ഹോമത്തിന്റെ തുക ക്ഷേത്രം സ്ഥിരീകരിച്ച ശേഷം ബുക്കിംഗ് തുറക്കുന്നതാണ്. ദയവായി പിന്നീട് സന്ദർശിക്കുക.</div><?php endif; ?>
      <!-- <button class="pay-button" type="submit" <?= ($amount <= 0 || !razorpay_ready()) ? 'disabled' : '' ?>><?= $amount > 0 ? 'Razorpay വഴി പണമടയ്ക്കുക' : 'ബുക്കിംഗ് ഉടൻ ലഭ്യമാകും' ?> <span>→</span></button> -->
       <!-- <div class="homam-card payment-qr-card" >
        <img class="poojaqr" src="../assets/pooja_qr.png" alt="Payment QR code">
        <p>പേയ്‌മെന്റ് പൂർത്തിയാക്കുന്നതിനായി നൽകിയിരിക്കുന്ന QR Code ഉപയോഗിക്കുക.</p>
       <p style="text-align: center;font-size: 1.1em;"><small> </small><b> vyapar.177023368815@hdfcbank</b></p>
       </div><br> -->
       <label for="">പണമടച്ചതിന്റെ സ്ക്രീൻഷോട്ട് ദയവായി അപ്‌ലോഡ് ചെയ്യുക.
       <input type="file" name="payment" id=""  required accept="image/*"></label>
      <input type="text" name="amt" value="<?php echo $amount ?>" hidden>
      <input type="text" name="homam_pooja" value="<?php echo $item['name'] ?>"  hidden>
      <button class="pay-button" name="pay" type="submit">Submit</button>
      <?php if (!razorpay_ready()): ?>
        <!-- <p class="hint">പേയ്‌മെന്റ് സ്വീകരിക്കുന്നതിന് മുമ്പ് സൈറ്റിൽ Razorpay Key ID, Key Secret എന്നിവ സജ്ജമാക്കണം.</p> -->
        <?php endif; ?>
      <!-- <p class="terms">പണമടയ്ക്കുന്നതിലൂടെ നൽകിയ വിവരങ്ങൾ ശരിയാണെന്ന് നിങ്ങൾ സ്ഥിരീകരിക്കുന്നു. ബുക്കിംഗ് വിജയകരമാകുന്നത് പേയ്‌മെന്റ് സെർവറിൽ സ്ഥിരീകരിച്ചതിന് ശേഷമാണ്.</p> -->
      <!-- <div id="formMessage" role="status"></div> -->
    </form>
  </section>
</main>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  // const form = document.getElementById('bookingForm'),
  //   msg = document.getElementById('formMessage');
  // form.addEventListener('submit', async e => {
  //   e.preventDefault();
  //   const btn = form.querySelector('button');
  //   btn.disabled = true;
  //   btn.textContent = 'വിവരങ്ങൾ പരിശോധിക്കുന്നു…';
  //   msg.textContent = '';
  //   try {
  //     const fd = new FormData(form);
  //     const r = await fetch('create-order.php', {
  //       method: 'POST',
  //       body: fd
  //     });
  //     const data = await r.json();
  //     if (!r.ok) throw new Error(data.error || 'ബുക്കിംഗ് ആരംഭിക്കാൻ കഴിഞ്ഞില്ല');
  //     const options = {
  //       key: data.key_id,
  //       amount: data.amount,
  //       currency: data.currency,
  //       name: 'മഹാകാളികായാഗം 2027',
  //       description: data.homam_name,
  //       order_id: data.order_id,
  //       prefill: data.prefill,
  //       notes: {
  //         booking_code: data.booking_code
  //       },
  //       theme: {
  //         color: '#a66b38'
  //       },
  //       handler: async response => {
  //         const verify = await fetch('verify-payment.php', {
  //           method: 'POST',
  //           headers: {
  //             'Content-Type': 'application/json'
  //           },
  //           body: JSON.stringify({
  //             ...response,
  //             booking_code: data.booking_code,
  //             csrf: fd.get('csrf')
  //           })
  //         });
  //         const result = await verify.json();
  //         if (!verify.ok) throw new Error(result.error || 'പേയ്‌മെന്റ് സ്ഥിരീകരണം പരാജയപ്പെട്ടു');
  //         window.location.href = 'receipt.php?code=' + encodeURIComponent(data.booking_code);
  //       },
  //       modal: {
  //         ondismiss: () => {
  //           btn.disabled = false;
  //           btn.textContent = 'Razorpay വഴി പണമടയ്ക്കുക';
  //         }
  //       }
  //     };
  //     new Razorpay(options).open();
  //   } catch (err) {
  //     msg.textContent = err.message;
  //     btn.disabled = false;
  //     btn.textContent = 'വീണ്ടും ശ്രമിക്കുക';
  //   }
  // });
</script>
<?php page_foot(); ?>