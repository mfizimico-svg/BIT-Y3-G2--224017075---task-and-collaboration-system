<?php
use App\Support\View;

$base    = View::base();
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($base !== '' && str_starts_with($reqPath, $base)) {
    $reqPath = substr($reqPath, strlen($base));
}
$reqPath    = rtrim($reqPath, '/') ?: '/';
$isAuthPage = in_array($reqPath, ['/login', '/register'], true);
?>
</main>

<?php if (!$isAuthPage): ?>
<footer class="site-footer">
    <div class="container footer-inner">
        <span><strong>TaskFlow</strong> &mdash; Task &amp; Project Collaboration System</span>
        <span>Built by MFIZI MICO MICO (224017075) &bull; Vanilla PHP + PDO + MySQL</span>
    </div>
</footer>
<?php endif; ?>

<script src="<?= View::e($base) ?>/assets/app.js"></script>
</body>
</html>
