<?php require 'config.php'; $title='Your cart | Luxeora'; $msg=''; $ok=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $mail=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL); $lines=''; $total=0;
 foreach((array)json_decode($_POST['cart']??'[]',true) as $i){
  $p=$PRODUCTS[(int)($i['id']??0)]??null; if(!$p) continue;
  $q=max(1,min(10,(int)($i['qty']??1))); $z=in_array($i['size']??'',SIZES[$p[3]])?$i['size']:SIZES[$p[3]][0];
  $total+=price($p)*$q; $lines.="$q x {$p[0]} ($z) $".price($p)*$q."\n";
 }
 $n=trim($_POST['name']??''); $a=trim($_POST['addr']??'');
 if($mail&&$lines&&$n&&$a){
  $ok=mail(EMAIL,'New order request',"$n\n$mail\n$a\n\n{$lines}Subtotal: $$total",'From: '.EMAIL."\r\nReply-To: $mail");
  $msg=$ok?'Request sent. We will email your final total.':'Sending failed. Please email your order to '.EMAIL;
 } else $msg='Add an item and fill in every field.';
}
include 'includes/header.php'; ?>
<section class="narrow"><h2>Your cart</h2><?php if($msg): ?><p class="note"><?= e($msg) ?></p><?php endif ?>
<?php if($ok): ?><div data-clear></div><?php else: ?><div id="items"></div><p class="price">Subtotal: $<span id="total">0.00</span></p>
<form method="post"><input type="hidden" name="cart" id="cartdata"><input name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Email" required><textarea name="addr" placeholder="US shipping address" required></textarea>
<label><input type="checkbox" required> I agree to the <a href="terms.php">Terms</a>, <a href="refund.php">Refund Policy</a> and <a href="privacy.php">Privacy Policy</a>.</label><button class="btn">Send order request</button></form><p>No payment is taken on this website.</p><?php endif ?></section>
<?php include 'includes/footer.php'; ?>
