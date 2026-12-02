<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h4>🇮🇳 Gov Schemes Portal</h4>
            <p>One-stop portal for all Indian Government welfare schemes and social security programs.</p>
            <p style="margin-top:12px;">Jai Hind 🙏</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="<?= url('') ?>">Home</a>
            <a href="<?= url('schemes.php') ?>">All Schemes</a>
            <a href="<?= url('register.php') ?>">Register</a>
            <a href="<?= url('login.php') ?>">Login</a>
            <a href="<?= url('contact.php') ?>">Contact Us</a>
        </div>
        <div class="footer-col">
            <h4>Categories</h4>
            <a href="<?= url('schemes.php') ?>?cat=Agriculture">Agriculture</a>
            <a href="<?= url('schemes.php') ?>?cat=Health">Health</a>
            <a href="<?= url('schemes.php') ?>?cat=Housing">Housing</a>
            <a href="<?= url('schemes.php') ?>?cat=Education">Education</a>
            <a href="<?= url('schemes.php') ?>?cat=Finance">Finance</a>
        </div>
        <div class="footer-col">
            <h4>Important Links</h4>
            <a href="https://india.gov.in" target="_blank">india.gov.in</a>
            <a href="https://mygov.in" target="_blank">MyGov India</a>
            <a href="https://digitalindia.gov.in" target="_blank">Digital India</a>
            <a href="https://pmjay.gov.in" target="_blank">Ayushman Bharat</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Government Schemes Portal | Government of India | Designed for Digital India Initiative</p>
        <p style="margin-top:6px;">🛡️ Content on this website is published and managed by the concerned Ministry</p>
    </div>
</footer>
<script src="<?= url('assets/js/validate.js') ?>"></script>
</body>
</html>
