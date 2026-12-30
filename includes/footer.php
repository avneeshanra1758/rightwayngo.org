    <footer class="site-footer">
        <div class="footer-cta">
            <div class="container footer-cta-inner">
                <div>
                    <p class="eyebrow">One step, one life</p>
                    <h2>Join गौमाता seva today</h2>
                    <p>Donate, volunteer, or register as a Gau Rakshak in your city.</p>
                </div>
                <div class="footer-cta-actions">
                    <?php tax_badge('sm'); ?>
                    <a class="btn btn-cream" href="<?= BASE_URL ?>donate.php">Donate Now</a>
                    <a class="btn btn-outline-light" href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a>
                    <a class="btn btn-outline-light" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode('Namaste, I would like to donate / join Right Way NGO.') ?>" target="_blank" rel="noopener">WhatsApp <?= SITE_PHONE ?></a>
                </div>
            </div>
        </div>

        <div class="footer-main">
            <div class="container footer-grid">
                <div class="footer-brand">
                    <a class="brand brand-footer" href="<?= BASE_URL ?>index.php" aria-label="Right Way NGO">
                        <img src="<?= IMG . SITE_LOGO ?>" alt="Right Way NGO — For a Kinder, Greener Tomorrow" width="260" height="86">
                    </a>
                    <p><?= SITE_NAME ?> (<?= SITE_NAME_HI ?>) is an Indian cow protection NGO. We rescue distressed गौमाता, run गौशाला care, appoint city Gau Rakshak, and carry the same seva into education, healthcare, women empowerment, environment, children, disaster relief and rural development.</p>
                    <p class="footer-tag"><?= SITE_TAGLINE ?> · <?= SITE_TAGLINE_EN ?></p>
                    <p class="tax-chip" style="margin:14px 0;background:rgba(255,255,255,0.06);border-color:rgba(255,107,107,0.35);color:#efe6d4">
                        <?php tax_badge('sm'); ?> Eligible under Section 80G
                    </p>
                    <ul class="footer-nap">
                        <li><a href="tel:<?= SITE_PHONE_TEL ?>">Helpline: <?= SITE_PHONE ?></a></li>
                        <li><a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp: <?= SITE_PHONE ?></a></li>
                        <li><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
                        <li><?= e(SITE_ADDRESS) ?></li>
                        <li><a href="https://<?= SITE_DOMAIN ?>"><?= SITE_DOMAIN ?></a></li>
                    </ul>
                </div>

                <div>
                    <h3>Organisation</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
                        <li><a href="<?= BASE_URL ?>about.php">About Us</a></li>
                        <li><a href="<?= BASE_URL ?>mission.php">Mission &amp; Values</a></li>
                        <li><a href="<?= BASE_URL ?>team.php">Our Team</a></li>
                        <li><a href="<?= BASE_URL ?>impact.php">Impact</a></li>
                        <li><a href="<?= BASE_URL ?>partners.php">Partners</a></li>
                        <li><a href="<?= BASE_URL ?>faq.php">FAQs</a></li>
                        <li><a href="<?= BASE_URL ?>contact.php">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Cow protection</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>gauraksha.php">गौ रक्षा / Cow Protection</a></li>
                        <li><a href="<?= BASE_URL ?>gaushala.php">Gaushala Care</a></li>
                        <li><a href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a></li>
                        <li><a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">How to become a Gau Rakshak</a></li>
                        <li><a href="<?= BASE_URL ?>how-to-donate-gaushala.php">How to donate to a gaushala</a></li>
                        <li><a href="<?= BASE_URL ?>verify-ngo-before-donating.php">Verify an NGO before donating</a></li>
                        <li><a href="<?= BASE_URL ?>guides.php">All guides</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Programs</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>programs.php">All Programs</a></li>
                        <?php foreach (programs() as $program): ?>
                            <li><a href="<?= BASE_URL . e($program['file']) ?>"><?= e($program['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h3>Get involved</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>donate.php">Donate</a></li>
                        <li><a href="<?= BASE_URL ?>volunteer.php">Volunteer</a></li>
                        <li><a href="<?= BASE_URL ?>join.php">Membership</a></li>
                        <li><a href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak Register</a></li>
                        <li><a href="<?= BASE_URL ?>gau-rakshaks.php">Gau Rakshak directory</a></li>
                        <li><a href="<?= BASE_URL ?>events.php">Events</a></li>
                        <li><a href="<?= BASE_URL ?>stories.php">Success Stories</a></li>
                        <li><a href="<?= BASE_URL ?>gallery.php">Gallery</a></li>
                        <li><a href="<?= BASE_URL ?>news.php">News &amp; Updates</a></li>
                    </ul>
                </div>
            </div>

            <div class="container footer-block">
                <h3>Donation packs</h3>
                <p class="footer-note">Choose a purpose, then send details on WhatsApp. Every pack opens the live donate form.</p>
                <div class="footer-packs">
                    <?php foreach (donation_plans() as $plan): ?>
                        <a href="<?= BASE_URL ?>donate.php?amount=<?= (int) $plan['amount'] ?>">₹<?= number_format($plan['amount']) ?> · <?= e($plan['label']) ?></a>
                    <?php endforeach; ?>
                    <a href="<?= BASE_URL ?>donate.php">Custom amount</a>
                </div>
            </div>

            <div class="container footer-block">
                <h3>Seva by state &amp; Union Territory</h3>
                <p class="footer-note">Cow rescue, gaushala donation and Gau Rakshak registration in every state and Union Territory. Open a city from the <a href="<?= BASE_URL ?>locations.php">locations map</a>.</p>
                <div class="footer-link-cloud">
                    <?php foreach (location_states() as $slug => $state): ?>
                        <a href="<?= e(location_state_url($slug)) ?>"><?= e($state['name']) ?></a>
                    <?php endforeach; ?>
                    <a href="<?= BASE_URL ?>locations.php">All cities &amp; states</a>
                </div>
            </div>

            <div class="container footer-seo">
                <h3>How to reach us</h3>
                <p><?= SITE_NAME ?> works across India — cow rescue, gaushala care, Gau Rakshak teams, and community programmes. Find your <a href="<?= BASE_URL ?>locations.php">state or city</a>, <a href="<?= BASE_URL ?>donate.php">donate</a>, or <a href="<?= BASE_URL ?>gau-rakshak.php">register as a Gau Rakshak</a> if you can help with a local rescue. Guides cover <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">gaushala donation</a>, <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">becoming a Gau Rakshak</a>, and <a href="<?= BASE_URL ?>verify-ngo-before-donating.php">checking an NGO</a> before you give. Call or WhatsApp <?= SITE_PHONE ?> for an animal in distress.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>© <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved. <?= SITE_DOMAIN ?></p>
                <div class="footer-legal">
                    <a href="<?= BASE_URL ?>privacy.php">Privacy Policy</a>
                    <a href="<?= BASE_URL ?>terms.php">Terms of Use</a>
                    <a href="<?= BASE_URL ?>faq.php">FAQs</a>
                    <a href="<?= BASE_URL ?>contact.php">Contact</a>
                    <a href="<?= BASE_URL ?>sitemap.php">Sitemap</a>
                    <a href="<?= BASE_URL ?>index.php">Home</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<a class="float-whatsapp" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode('Namaste, I would like to donate / join Right Way NGO.') ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.14-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zm-5.42 7.4h-.004a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37A9.86 9.86 0 012.16 11.9C2.16 6.44 6.6 2 12.05 2a9.82 9.82 0 016.99 2.9 9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.88 9.89zm8.41-18.3A11.82 11.82 0 0012.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.3-1.65a11.88 11.88 0 005.69 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41z"/></svg>
</a>
<a class="float-call" href="tel:<?= SITE_PHONE_TEL ?>" aria-label="Call helpline">
    <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.21c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.21z"/></svg>
</a>

<script src="<?= ASSETS ?>js/main.js?v=4"></script>
</body>
</html>
