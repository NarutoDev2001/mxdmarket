<?php
$page_title = 'Contact';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token de sécurité invalide.';
    }
    
    $name = trim($_POST['name'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name)) $errors[] = 'Le nom est requis.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if (empty($subject)) $errors[] = 'Le sujet est requis.';
    if (empty($message)) $errors[] = 'Le message est requis.';
    
    if (empty($errors)) {
        $emailSent = sendContactEmail($name, $email, $subject, $message);
        $success = true;
        setFlashMessage('success', $emailSent
            ? 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.'
            : 'Votre message a bien été reçu. Nous vous répondrons rapidement via votre adresse email.');
        redirect(SITE_URL . '/pages/contact.php');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php">Accueil</a>
            <span>/</span>
            <span>Contact</span>
        </nav>
        <h1>Contactez-nous</h1>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-intro">
            <p>Vous avez une question, une suggestion ou besoin d'aide ? N'hésitez pas à nous contacter. Notre équipe est à votre disposition pour vous répondre dans les meilleurs délais.</p>
        </div>

        <div class="contact-layout">
            <div class="contact-form-wrapper">
                <h2>Envoyez-nous un message</h2>
                
                <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" class="contact-form">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom complet *</label>
                            <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Sujet *</label>
                        <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>

            <div class="contact-info-wrapper">
                <h2>Nos coordonnées</h2>
                
                <div class="contact-info-cards">
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Adresse</h4>
                        <p><?= SITE_ADDRESS ?></p>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Téléphone</h4>
                        <p><a href="tel:<?= rawurlencode(SITE_PHONE) ?>"><?= SITE_PHONE ?></a></p>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Horaires</h4>
                        <p>Lun - Sam : 8h - 20h<br>Dim : 9h - 17h</p>
                    </div>
                </div>

                <div class="social-contact">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
