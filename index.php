<?php include 'includes/header.php'; ?>
<section class="slider">
    <?php foreach ([
        // [image, heading, text, category]
        ['assets/img/img1.jpg', 'The Holiday Edit', 'Jewelry chosen for gifting and celebrating.', 'all'],
        ['assets/img/img2.png', 'Rings that tell your story', 'Solitaires, halos and stacking sets.', 'rings'],
        ['assets/img/img3.jpg', 'Evenings in gold', 'Necklaces and earrings for festive nights.', 'necklaces']
    ] as $i => $s): ?>
        <div class="slide <?= $i ? '' : 'on' ?>" style="background-image:url('<?= e($s[0]) ?>')">
            <div>
                <p class="eye">Christmas 2026</p>
                <h1><?= e($s[1]) ?></h1>
                <p><?= e($s[2]) ?></p>
                <a class="btn" href="#products" data-go="<?= e($s[3]) ?>">Discover</a>
            </div>
        </div>
    <?php endforeach ?>
    <div class="dots"></div>
</section>
<div class="strip"><span>Prices in USD</span><span>30 day returns</span><span>No card details collected</span><span>US
        delivery</span></div>
<section>
    <p class="eye">Shop by category</p>
    <h2>Find your signature</h2>
    <div class="cats">
        <?php foreach ([
            // category => yahan apni image ka naam likhein
            'rings' => 'assets/img/img4.jpg',
            'necklaces' => 'assets/img/img5.jpg',
            'earrings' => 'assets/img/img6.jpg'
        ] as $c => $photo): ?>
            <a href="#products" data-go="<?= $c ?>">
                <img src="<?= e($photo) ?>" alt="<?= ucfirst($c) ?>">
                <span><?= ucfirst($c) ?></span>
            </a>
        <?php endforeach ?>
    </div>
</section>
<?php if ($MAXOFF): ?>
    <section class="mega">
        <p class="eye">Christmas Special Sale</p>
        <h2>Up to <?= $MAXOFF ?>% off</h2>
        <p>Holiday deals on selected rings, necklaces and earrings.</p><a class="btn" href="#products" data-go="sale">Shop
            holiday deals</a>
    </section><?php endif ?>
<section id="products">
    <p class="eye">The collection</p>
    <h2>Nine pieces to love</h2>
    <div class="filters">
        <?php foreach (['all', 'rings', 'necklaces', 'earrings', 'sale'] as $c): ?><button data-f="<?= $c ?>"
                class="<?= $c == 'all' ? 'on' : '' ?>"><?= ucfirst($c) ?></button><?php endforeach ?>
    </div>
    <div class="grid">
        <?php foreach ($PRODUCTS as $id => $p): ?>
            <article data-c="<?= $p[3] . (off($p) ? ' sale' : '') ?>"><?php if (off($p)): ?><span
                        class="badge">-<?= off($p) ?>%</span><?php endif ?>
                <img src="<?= e($p[5]) ?>" alt="<?= e($p[0]) ?>">
                <h3><?= e($p[0]) ?></h3>
                <p><?= e($p[4]) ?></p>
                <p class="price"><?php if (off($p)): ?><s>$<?= $p[1] ?></s> <?php endif ?>$<?= price($p) ?></p>
                <div class="buy"><select aria-label="Size"><?php foreach (SIZES[$p[3]] as $z): ?>
                            <option><?= $z ?></option><?php endforeach ?>
                    </select><button class="btn add" data-id="<?= $id ?>" data-name="<?= e($p[0]) ?>"
                        data-price="<?= price($p) ?>">Add to cart</button></div>
            </article><?php endforeach ?>
    </div>
</section>
<section class="band">
    <p class="eye">Luxeora</p>
    <h2>Gift guide</h2>
    <div class="cols">
        <div>
            <h3>For a partner</h3>
            <p>A solitaire or halo ring, or a pendant she can wear daily. Check ring size discreetly from a ring she
                already owns.</p>
        </div>
        <div>
            <h3>For a best friend</h3>
            <p>Stacking rings or layered chains are easy to mix with what she has.</p>
        </div>
        <div>
            <h3>For family</h3>
            <p>Pearl studs and hoops are gentle, timeless choices for many ages.</p>
        </div>
    </div>
</section>
<section>
    <p class="eye">Luxeora</p>
    <h2>Materials, plainly</h2>
    <div class="cols">
        <div>
            <h3>Gold-tone finish</h3>
            <p>A gold colored finish over a base metal. It is not solid gold.</p>
        </div>
        <div>
            <h3>Crystals</h3>
            <p>Our stones are crystals, not diamonds.</p>
        </div>
        <div>
            <h3>Faux pearls</h3>
            <p>Man-made pearls with a smooth, soft shine.</p>
        </div>
    </div>
</section>
<section class="band">
    <p class="eye">Luxeora</p>
    <h2>Sizing help</h2>
    <div class="cols">
        <div>
            <h3>Rings</h3>
            <p>Measure the inside of a ring that fits and compare: US 6 is about 16.5 mm, US 7 17.3 mm, US 8 18.2 mm, US
                9 19 mm.</p>
        </div>
        <div>
            <h3>Necklaces</h3>
            <p>16 inches sits near the collarbone, 18 inches just below it and 20 inches lower on the chest.</p>
        </div>
        <div>
            <h3>Sensitive skin</h3>
            <p>If you react to certain metals, email us about the base metal before ordering.</p>
        </div>
    </div>
</section>
<section id="pricing">
    <p class="eye">Transparent</p>
    <h2>Pricing</h2>
    <div class="scroll">
        <table>
            <tr>
                <th>Piece</th>
                <th>Category</th>
                <th>Price</th>
            </tr>
            <?php foreach ($PRODUCTS as $p): ?>
                <tr>
                    <td><?= e($p[0]) ?></td>
                    <td><?= ucfirst($p[3]) ?></td>
                    <td>$<?= price($p) ?></td>
                </tr><?php endforeach ?>
        </table>
    </div>
    <p class="center">Shipping and tax are confirmed before you pay.</p>
</section>
<section class="band">
    <p class="eye">Luxeora</p>
    <h2>Care for your jewelry</h2>
    <div class="cols">
        <div>
            <h3>Keep it dry</h3>
            <p>Remove pieces before swimming, showering or exercise.</p>
        </div>
        <div>
            <h3>Perfume first</h3>
            <p>Apply lotion and fragrance, let them settle, then wear your jewelry.</p>
        </div>
        <div>
            <h3>Store apart</h3>
            <p>Wipe with a soft cloth and keep each piece in its own pouch.</p>
        </div>
    </div>
</section>
<section>
    <p class="eye">Luxeora</p>
    <h2>How ordering works</h2>
    <div class="cols">
        <div>
            <h3>Choose</h3>
            <p>Add pieces and sizes to your bag.</p>
        </div>
        <div>
            <h3>Request</h3>
            <p>Send your name, email and US address. No payment is taken here.</p>
        </div>
        <div>
            <h3>Confirm</h3>
            <p>We email stock, total and delivery estimate before you pay.</p>
        </div>
    </div>
</section>
<?php include 'includes/popup.php';
include 'includes/footer.php'; ?>