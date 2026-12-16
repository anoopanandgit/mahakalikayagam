<?php
require __DIR__.'/common.php';
$code=preg_replace('/[^A-Z0-9-]/','',strtoupper($_GET['code'] ?? ''));
$q=db()->prepare('SELECT * FROM bookings WHERE booking_code=? AND payment_status="paid" LIMIT 1'); $q->execute([$code]); $b=$q->fetch();
if (!$b) { http_response_code(404); page_head('രസീത് ലഭ്യമല്ല'); echo '<main class="shell"><h1>സ്ഥിരീകരിച്ച രസീത് കണ്ടെത്താനായില്ല</h1><p>പേയ്‌മെന്റ് വിജയിച്ചിട്ടുണ്ടെങ്കിൽ കുറച്ച് സമയം കഴിഞ്ഞ് വീണ്ടും ശ്രമിക്കുക.</p><a href="../index.html">ഹോം</a></main>'; page_foot(); exit; }
page_head('പേയ്‌മെന്റ് രസീത് · '.$code);
?>
<main class="receipt-wrap">
 <div class="receipt" id="receipt">
  <div class="receipt-head"><div class="seal">ॐ</div><p><?=h(cfg()['site_name'])?></p><h1>പേയ്‌മെന്റ് രസീത്</h1><small><?=h(cfg()['temple_name'])?></small></div>
  <div class="paid-stamp">PAYMENT SUCCESSFUL</div>
  <div class="receipt-code"><span>ബുക്കിംഗ് നമ്പർ</span><strong><?=h($b['booking_code'])?></strong></div>
  <div class="receipt-row"><span>ഹോമം / പൂജ</span><strong><?=h($b['homam_name'])?></strong></div>
  <div class="receipt-row"><span>ഭക്തന്റെ പേര്</span><strong><?=h($b['devotee_name'])?></strong></div>
  <div class="receipt-row"><span>മൊബൈൽ</span><strong><?=h($b['phone'])?></strong></div>
  <div class="receipt-row"><span>ഇമെയിൽ</span><strong><?=h($b['email'])?></strong></div>
  <?php if($b['nakshatra']): ?><div class="receipt-row"><span>നക്ഷത്രം</span><strong><?=h($b['nakshatra'])?></strong></div><?php endif; ?>
  <div class="receipt-row"><span>പേയ്‌മെന്റ് ഐഡി</span><strong class="small-value"><?=h($b['razorpay_payment_id'])?></strong></div>
  <div class="receipt-row"><span>പേയ്‌മെന്റ് തീയതി</span><strong><?=h(date('d-m-Y h:i A',strtotime($b['paid_at'])))?></strong></div>
  <div class="total"><span>ആകെ അടച്ച തുക</span><strong><?=h(inr((int)$b['amount_paise']))?></strong></div>
  <p class="receipt-note">ഈ രസീത് ഓൺലൈൻ പേയ്‌മെന്റ് വിജയകരമായി സ്ഥിരീകരിച്ചതിന്റെ രേഖയാണ്. ക്ഷേത്രത്തിലെ ആചാരസംബന്ധമായ ക്രമീകരണങ്ങൾക്കായി ബുക്കിംഗ് നമ്പർ സൂക്ഷിക്കുക.</p>
  <div class="receipt-foot">മഹാകാളികായാഗം 2027 · ഭക്തിപൂർവം നന്ദി</div>
 </div>
 <div class="receipt-actions"><button onclick="window.print()">രസീത് പ്രിന്റ് ചെയ്യുക / PDF ആയി സൂക്ഷിക്കുക</button><a href="../index.html">വെബ്സൈറ്റിലേക്ക് മടങ്ങുക</a></div>
</main>
<?php page_foot(); ?>
