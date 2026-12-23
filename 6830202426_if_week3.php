//php if
<?php
$total = 800;

if ($total >= 500) {
    echo "good";
}
?>

//PHP If Operators
<?php
$age = 20;
$isMember = true;
$hasCoupon = false;
$paymentMethod = "promptpay";

if ($age >= 18 && ($isMember || $hasCoupon)) {
    echo "คุณสามารถใช้สิทธิ์โปรโมชันพิเศษได้<br>";
}

if ($paymentMethod === "promptpay") {
    echo "ชำระเงินด้วย PromptPay";
}
?>

//PHP If...Else
<?php
$total = 750;

if ($total >= 1000) {
    echo "ระดับยอดซื้อ: VIP";
} elseif ($total >= 500) {
    echo "ระดับยอดซื้อ: ทั่วไป";
} else {
    echo "ซื้อเพิ่มอีก " . (500 - $total) . " บาท เพื่อรับสิทธิ์ส่งฟรี";
}
?>

//PHP Shorthand if
<?php
$total = 600;
$hasCoupon = true;

if ($hasCoupon) echo "มีการใช้คูปองส่วนลด<br>";

$shipping = ($total >= 500) ? 0 : 40;
echo "ค่าจัดส่ง: {$shipping} บาท";
?>

//PHP Nested if
<?php
$total = 1200;
$isMember = true;
$discount = 0;

if ($isMember) {
    if ($total >= 1000) {
        $discount = 20;
    } else {
        $discount = 10;
    }
    echo "คุณเป็นสมาชิก ได้รับส่วนลด {$discount}%";
} else {
    echo "สมัครสมาชิกวันนี้เพื่อรับส่วนลดเพิ่ม";
}
?>

