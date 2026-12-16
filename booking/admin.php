<?php
require __DIR__.'/common.php';
if (isset($_GET['logout'])) { unset($_SESSION['temple_admin']); header('Location: admin.php'); exit; }
$loginError='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['admin_password'])) {
  if (hash_equals((string)cfg()['admin_password'],(string)$_POST['admin_password']) && cfg()['admin_password']!=='CHANGE_THIS_TO_A_LONG_UNIQUE_PASSWORD') {
    session_regenerate_id(true); $_SESSION['temple_admin']=true; header('Location: admin.php'); exit;
  }
  $loginError='പാസ്‌വേഡ് ശരിയല്ല. അല്ലെങ്കിൽ config.php-ൽ admin password മാറ്റിയിട്ടില്ല.';
}
page_head('ക്ഷേത്ര ബുക്കിംഗ് ഡാഷ്ബോർഡ്');
if (empty($_SESSION['temple_admin'])): ?>
<main class="admin-login"><form method="post" class="form-card"><p class="eyebrow">TEMPLE ADMINISTRATION</p><h1>ബുക്കിംഗ് ഡാഷ്ബോർഡ്</h1><label>അഡ്മിൻ പാസ്‌വേഡ്<input type="password" name="admin_password" required autocomplete="current-password"></label><button class="pay-button">ലോഗിൻ ചെയ്യുക</button><p class="error"><?=h($loginError)?></p></form></main>
<?php else:
$rows=db()->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 500')->fetchAll();
$paid=(int)db()->query("SELECT COUNT(*) FROM bookings WHERE payment_status='paid'")->fetchColumn();
$sum=(int)db()->query("SELECT COALESCE(SUM(amount_paise),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
?>
<header class="top"><a class="brand" href="../index.html">ॐ <span>ക്ഷേത്ര ബുക്കിംഗ് ഡാഷ്ബോർഡ്</span></a><a href="?logout=1">ലോഗ് ഔട്ട്</a></header>
<main class="admin-shell"><div class="admin-title"><div><p class="eyebrow">TEMPLE ADMINISTRATION</p><h1>ബുക്കിംഗ് വിവരങ്ങൾ</h1></div><span><?=count($rows)?> രേഖകൾ</span></div>
<div class="stats"><div><small>വിജയകരമായ പേയ്‌മെന്റുകൾ</small><strong><?=$paid?></strong></div><div><small>ആകെ ലഭിച്ച തുക</small><strong><?=h(inr($sum))?></strong></div><div><small>മൊത്തം ബുക്കിംഗുകൾ</small><strong><?=count($rows)?></strong></div></div>
<div class="table-wrap"><table><thead><tr><th>ബുക്കിംഗ് ID / തീയതി</th><th>ഭക്തന്റെ പേര്</th><th>ഹോമം / പൂജ</th><th>ഫോൺ / ഇമെയിൽ</th><th>തുക</th><th>നില</th><th>രസീത്</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><strong><?=h($r['booking_code'])?></strong><small><?=h(date('d-m-Y H:i',strtotime($r['created_at'])))?></small></td><td><?=h($r['devotee_name'])?><small><?=h($r['address'])?></small></td><td><?=h($r['homam_name'])?><small><?=h($r['nakshatra'])?></small></td><td><?=h($r['phone'])?><small><?=h($r['email'])?></small></td><td><?=h(inr((int)$r['amount_paise']))?></td><td><span class="status <?=h($r['payment_status'])?>"><?=h(strtoupper($r['payment_status']))?></span></td><td><?php if($r['payment_status']==='paid'): ?><a target="_blank" href="receipt.php?code=<?=urlencode($r['booking_code'])?>">രസീത് ↗</a><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">ഇതുവരെ ബുക്കിംഗുകൾ ലഭിച്ചിട്ടില്ല.</td></tr><?php endif; ?>
</tbody></table></div><p class="admin-note">ഈ പട്ടികയിൽ പേയ്‌മെന്റ് വിജയകരമായി സെർവറിൽ സ്ഥിരീകരിച്ച ബുക്കിംഗുകളും പേയ്‌മെന്റ് പൂർത്തിയാകാത്ത ശ്രമങ്ങളും ഉൾപ്പെടുന്നു. പണം ലഭിച്ചതായി കണക്കാക്കേണ്ടത് PAID നിലയിലുള്ള രേഖകൾ മാത്രം.</p>
</main>
<?php endif; page_foot(); ?>
