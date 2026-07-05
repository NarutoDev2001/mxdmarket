    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <img src="<?= SITE_URL ?>/assets/images/logo.jpg" alt="<?= SITE_NAME ?>">
                    </div>
                    <p class="footer-description">
                        Mxd Market est votre boutique en ligne de confiance pour les produits de bien-être et de beauté au Sénégal. Qualité, efficacité et livraison rapide.
                    </p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/senegalshop.36560945?igsh=MXIycnJrd21rbmtkdw%3D%3D&utm_source=qr" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/message/SC4WZUNQKZTVO1" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.tiktok.com/@univer2211?_r=1&_t=ZS-97mafrI9FUG" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Liens Rapides</h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/index.php">Accueil</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/shop.php">Boutique</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/about.php">À propos</a></li>
                        <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Catégories</h4>
                    <ul>
                        <?php 
                        $footer_categories = getCategories();
                        foreach ($footer_categories as $cat): ?>
                        <li><a href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> <?= SITE_ADDRESS ?></li>
                        <li><i class="fas fa-phone"></i> <a href="tel:<?= rawurlencode(SITE_PHONE) ?>"><?= SITE_PHONE ?></a></li>
                        <li><i class="fas fa-envelope"></i> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
                    </ul>
                    <div class="payment-methods">
                        <h5>Moyens de paiement</h5>
                        <div class="payment-icons">
                            <span class="payment-badge wave">Wave</span>
                            <span class="payment-badge om">Orange Money</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
                <p>Livraison rapide partout au Sénégal</p>
            </div>
        </div>
    </footer>

    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
