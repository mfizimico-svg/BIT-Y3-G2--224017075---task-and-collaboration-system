<?php
declare(strict_types=1);

// Redirect root URL to public front-controller
header('Location: /collaboration-system/public/', true, 302);
exit;
