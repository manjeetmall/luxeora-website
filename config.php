<?php
const STORE = 'Luxeora';
const EMAIL = 'support@luxeora.com';
const ADDRESS = '1 Apple Park Way, Cupertino, CA 95014, USA';                  
$SALE = true;                       
$PRODUCTS = [
    1 => ['Aurora Solitaire Ring', 120, 24, 'rings', 'Gold-tone band with a single clear crystal.', 'assets/img/img7.jpg'],
    2 => ['Celeste Stacking Ring Set', 65, 39, 'rings', 'Three slim gold-tone bands to wear together or apart.', 'assets/img/img8.jpg'],
    3 => ['Regal Halo Ring', 85, 0, 'rings', 'Center stone circled by small clear crystals.', 'assets/img/img9.jpg'],
    4 => ['Luna Pendant Necklace', 75, 45, 'necklaces', 'Crescent pendant on a fine gold-tone chain.', 'assets/img/img10.jpg'],
    5 => ['Pearl Grace Necklace', 95, 0, 'necklaces', 'Faux pearl strand with a classic clasp.', 'assets/img/img12.jpg'],
    6 => ['Starlight Layered Necklace', 80, 56, 'necklaces', 'Two delicate chains with tiny star charms.', 'assets/img/img13.jpg'],
    7 => ['Golden Hoop Earrings', 48, 0, 'earrings', 'Polished gold-tone hoops for every day.', 'assets/img/img14.jpg'],
    8 => ['Crystal Drop Earrings', 70, 35, 'earrings', 'Sparkling drops for evenings and parties.', 'assets/img/img15.jpg'],
    9 => ['Ivory Pearl Studs', 38, 0, 'earrings', 'Simple faux pearl studs that suit any outfit.', 'assets/img/img16.jpg'],
];
const SIZES = ['rings' => ['US 6', 'US 7', 'US 8', 'US 9'], 'necklaces' => ['16 in', '18 in', '20 in'], 'earrings' => ['One size']];
// assets/img mein p1.jpg / banner1.jpg jaisi file dalein (jpg, jpeg, png, webp)
function img($n)
{
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $x)
        if (is_file(__DIR__ . "/assets/img/$n.$x"))
            return "assets/img/$n.$x";
    return "assets/img/$n.svg";
}
function price($p)
{
    global $SALE;
    return ($SALE && $p[2]) ? $p[2] : $p[1];
}
function off($p)
{
    return round(100 - price($p) / $p[1] * 100);
}
$MAXOFF = max(array_map('off', $PRODUCTS));
function e($s)
{
    return htmlspecialchars($s, ENT_QUOTES);
}
