<?php
require __DIR__.'/common.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['error'=>'Invalid request'],405);
$data=json_decode(file_get_contents('php://input'),true) ?: [];
if (!hash_equals($_SESSION['booking_csrf'] ?? '', $data['csrf'] ?? '')) json_response(['error'=>'Session expired'],419);
$code=preg_replace('/[^A-Z0-9-]/','',strtoupper($data['booking_code'] ?? ''));
$orderId=trim($data['razorpay_order_id'] ?? ''); $paymentId=trim($data['razorpay_payment_id'] ?? ''); $signature=trim($data['razorpay_signature'] ?? '');
if (!$code || !$orderId || !$paymentId || !$signature) json_response(['error'=>'Payment details are incomplete'],422);
try {
  $q=db()->prepare('SELECT * FROM bookings WHERE booking_code=? AND razorpay_order_id=? LIMIT 1');
  $q->execute([$code,$orderId]); $b=$q->fetch();
  if (!$b) json_response(['error'=>'Booking not found'],404);
  if ($b['payment_status']==='paid') json_response(['ok'=>true,'booking_code'=>$code]);
  $expected=hash_hmac('sha256',$orderId.'|'.$paymentId,cfg()['razorpay_key_secret']);
  if (!hash_equals($expected,$signature)) json_response(['error'=>'Payment signature verification failed'],400);
  // Fetch payment from Razorpay and verify captured status and amount server-side.
  $payment=razorpay_request('GET','/payments/'.rawurlencode($paymentId));
  if (($payment['order_id']??'')!==$orderId || (int)($payment['amount']??0)!==(int)$b['amount_paise'] || ($payment['status']??'')!=='captured') {
    json_response(['error'=>'Payment is not captured or amount does not match'],400);
  }
  $u=db()->prepare("UPDATE bookings SET payment_status='paid',razorpay_payment_id=?,payment_signature=?,paid_at=NOW() WHERE id=? AND payment_status='created'");
  $u->execute([$paymentId,$signature,$b['id']]);
  json_response(['ok'=>true,'booking_code'=>$code]);
} catch(Throwable $e) { error_log('Mahakalika verify error: '.$e->getMessage()); json_response(['error'=>'Payment verification could not be completed. Contact the temple office with your payment reference.'],500); }
