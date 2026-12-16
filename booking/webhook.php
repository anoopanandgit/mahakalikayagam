<?php
require __DIR__.'/common.php';
$raw=file_get_contents('php://input');
$signature=$_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$secret=cfg()['razorpay_webhook_secret'];
$expected=hash_hmac('sha256',$raw,$secret);
if (!$secret || $secret==='SET_A_LONG_RANDOM_WEBHOOK_SECRET' || !hash_equals($expected,$signature)) { http_response_code(400); exit('Invalid webhook signature'); }
$event=json_decode($raw,true) ?: [];
if (($event['event']??'')==='payment.captured') {
  $entity=$event['payload']['payment']['entity']??[];
  $orderId=$entity['order_id']??''; $paymentId=$entity['id']??'';
  if ($orderId && $paymentId) {
    $q=db()->prepare("UPDATE bookings SET payment_status='paid',razorpay_payment_id=?,paid_at=COALESCE(paid_at,NOW()) WHERE razorpay_order_id=? AND amount_paise=? AND payment_status<>'paid'");
    $q->execute([$paymentId,$orderId,(int)($entity['amount']??0)]);
  }
}
http_response_code(200); echo 'OK';
