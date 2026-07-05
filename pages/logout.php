<?php
require_once __DIR__ . '/../includes/functions.php';
logoutUser();
setFlashMessage('success', 'Vous avez été déconnecté avec succès.');
redirect(SITE_URL . '/index.php');
