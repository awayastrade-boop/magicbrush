<?php // includes/footer.php ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">

            <div class="footer-col">
                <div class="footer-brand">
                    <img src="assets/img/logo-VosSC8x9.png" alt="Magic Brush Logo">
                    <span class="footer-brand-text">Magic Brush</span>
                </div>
                <p>Des brosses de toilettage premium pour choyer vos compagnons à quatre pattes. Qualité, douceur et efficacité.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram"><i class="ph-fill ph-instagram-logo"></i></a>
                    <a href="#" aria-label="Facebook"><i class="ph-fill ph-facebook-logo"></i></a>
                    <a href="#" aria-label="TikTok"><i class="ph-fill ph-tiktok-logo"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Boutique</h4>
                <ul class="footer-links">
                    <li><a href="catalogue.php?espece=chien">Pour Chiens</a></li>
                    <li><a href="catalogue.php?espece=chat">Pour Chats</a></li>
                    <li><a href="catalogue.php">Tous les produits</a></li>
                    <li><a href="#">Promotions</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Informations</h4>
                <ul class="footer-links">
                    <li><a href="#">À propos de nous</a></li>
                    <li><a href="#">Conseils toilettage</a></li>
                    <li><a href="#">Livraison & Retours</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact</h4>
                <ul class="footer-links">
                    <li><a href="mailto:hello@magicbrush.com"><i class="ph ph-envelope" style="margin-right:6px;"></i>hello@magicbrush.com</a></li>
                    <li><a href="tel:+33123456789"><i class="ph ph-phone" style="margin-right:6px;"></i>+33 1 23 45 67 89</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© <?= date('Y') ?> Magic Brush. Tous droits réservés. Fait avec <span style="background:linear-gradient(135deg,#5BBFAD,#F07C5A);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">♥</span> pour vos animaux.</p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
<script src="assets/js/panier.js"></script>
<script>
// Glassmorphism scroll
const header = document.getElementById('siteHeader');
window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 40);
});

// Mobile menu
const mobileBtn = document.getElementById('mobileMenuBtn');
const navLinks = document.getElementById('navLinks');
if (mobileBtn) {
    mobileBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}

// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); }
    });
}, { threshold: 0.15 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>
