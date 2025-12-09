</main>

<footer class="bg-dark text-light py-4 mt-5 footer">
    <div class="container text-center">
        <p class="mb-1"><?= e(get_setting('footer_text', '© ' . date('Y') . ' Şirket Adı. Tüm hakları saklıdır.')) ?></p>
        <small><?= e(get_setting('footer_subtext', 'Profesyonel çözümler için bizimle iletişime geçin.')) ?></small>
    </div>
</footer>

<script src="<?= public_url('assets/lib/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
