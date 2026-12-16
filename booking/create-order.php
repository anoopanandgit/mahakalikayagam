<?php
require __DIR__.'/common.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['error'=>'Invalid request'],405);
if (!hash_equals($_SESSION['booking_csrf'] ?? '', $_POST['csrf'] ?? '')) json_response(['error'=>'Session expired. Refresh and try again.'],419);
$slug=preg_replace('/[^a-z0-9-]/','',strtolower($_POST['homam'] ?? ''));
$item=homam($slug);
if (!$item) json_response(['error'=>'Invalid homam selection'],422);
$amount=(int)$item['amount'];
if ($amount<1) json_response(['error'=>'ഈ ഹോമത്തിന്റെ തുക ഇതുവരെ സ്ഥിരീകരിച്ചിട്ടില്ല.'],422);
if (!razorpay_ready()) json_response(['error'=>'Payment gateway is not configured yet.'],503);
$name=trim($_POST['name'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $email=trim($_POST['email'] ?? '');
if (mb_strlen($name)<2 || mb_strlen($phone)<8 || !filter_var($email,FILTER_VALIDATE_EMAIL)) json_response(['error'=>'പേര്, ഫോൺ നമ്പർ, ശരിയായ ഇമെയിൽ എന്നിവ നൽകുക.'],422);
$amountPaise=$amount*100;
try {
  $code=booking_id();
  $order=razorpay_request('POST','/orders',['amount'=>$amountPaise,'currency'=>cfg()['currency'],'receipt'=>$code,'notes'=>['booking_code'=>$code,'homam'=>$item['name']]]);
  $stmt=db()->prepare('INSERT INTO bookings (booking_code,homam_slug,homam_name,amount_paise,currency,devotee_name,phone,email,address,nakshatra,sankalpam,razorpay_order_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
  $stmt->execute([$code,$slug,$item['name'],$amountPaise,cfg()['currency'],$name,$phone,$email,trim($_POST['address']??''),trim($_POST['nakshatra']??''),trim($_POST['sankalpam']??''),$order['id']]);
  json_response(['key_id'=>cfg()['razorpay_key_id'],'amount'=>$order['amount'],'currency'=>$order['currency'],'order_id'=>$order['id'],'booking_code'=>$code,'homam_name'=>$item['name'],'prefill'=>['name'=>$name,'email'=>$email,'contact'=>$phone]]);
} catch(Throwable $e) { error_log('Mahakalika order error: '.$e->getMessage()); json_response(['error'=>'ബുക്കിംഗ് ആരംഭിക്കാനായില്ല. ദയവായി പിന്നീട് ശ്രമിക്കുക.'],500); }
