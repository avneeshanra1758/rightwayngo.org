<?php
$pageTitle = 'Partners | Gaushalas, Vets & Community Allies';
$pageDesc = 'Partners of Right Way NGO — gaushalas, veterinarians, gram panchayats, volunteers and donors. CSR with real documents only.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>annadaan.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Partnership</p>
            <h1>Not alone — we walk together</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <article class="value"><h3>Local गौशालाs</h3><p class="muted">Centres that share shelter and a fodder network.</p></article>
            <article class="value"><h3>Veterinarians</h3><p class="muted">Expert support at camps and emergency calls.</p></article>
            <article class="value"><h3>Panchayat & civic bodies</h3><p class="muted">Space, information and community permission.</p></article>
            <article class="value"><h3>Schools</h3><p class="muted">Awareness and value-education sessions.</p></article>
            <article class="value"><h3>Women’s groups</h3><p class="muted">Product and training partnerships.</p></article>
            <article class="value"><h3>Individual donors</h3><p class="muted">Monthly fodder and medical support.</p></article>
        </div>
        <div class="container" style="margin-top:36px">
            <a class="btn btn-saffron" href="<?= BASE_URL ?>contact.php">Contact us to partner</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
