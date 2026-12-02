<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = 'Contact Us';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && strlen($message) >= 20) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name,email,subject,message) VALUES (?,?,?,?)");
        $stmt->execute([$name,$email,$subject,$message]);
        flash('Your message has been sent! We will respond within 2-3 business days.', 'success');
        header("Location: " . url('contact.php'));
        exit();
    }
}

include 'includes/header.php';
?>

<div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);padding:40px 2rem;text-align:center;color:white;">
    <h2 style="font-family:'Noto Serif',serif;font-size:2.2rem;">Contact Us</h2>
    <p style="color:rgba(255,255,255,0.75);margin-top:8px;">We're here to help with your queries</p>
</div>
<div class="tricolor-bar"><span></span><span></span><span></span></div>

<div class="section" style="max-width:1000px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">
        <div class="form-container" style="max-width:100%;margin:0;">
            <h2>📩 Send Message</h2>
            <p class="subtitle">Fill the form and we'll get back to you shortly</p>

            <form id="contactForm" method="POST" novalidate onsubmit="return validateContact(this)">
                <div class="form-group">
                    <label>Your Name <span class="req">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['name']??'') ?>">
                    <div class="error-msg"></div>
                </div>
                <div class="form-group">
                    <label>Email Address <span class="req">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email']??'') ?>">
                    <div class="error-msg"></div>
                </div>
                <div class="form-group">
                    <label>Subject <span class="req">*</span></label>
                    <input type="text" name="subject" class="form-control" placeholder="Brief subject of your query" value="<?= htmlspecialchars($_POST['subject']??'') ?>">
                    <div class="error-msg"></div>
                </div>
                <div class="form-group">
                    <label>Message <span class="req">*</span></label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Describe your query in detail (min 20 characters)..."><?= htmlspecialchars($_POST['message']??'') ?></textarea>
                    <div class="error-msg"></div>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="padding:14px;">📤 Send Message</button>
            </form>
        </div>

        <div>
            <h3 style="font-family:'Noto Serif',serif;color:var(--navy);font-size:1.5rem;margin-bottom:24px;">Get in Touch</h3>
            <?php
            $contacts_info = [
                ['📞','Helpline','1800-111-555 (Toll Free)','Mon-Sat 9AM - 6PM'],
                ['📧','Email','support@govschemes.gov.in','Response within 48 hours'],
                ['🏛️','Office','Ministry of Electronics & IT','Electronics Niketan, New Delhi - 110003'],
                ['🌐','Website','www.govschemes.gov.in','Available 24x7'],
            ];
            foreach ($contacts_info as $ci): ?>
            <div style="display:flex;gap:16px;padding:20px;background:white;border-radius:12px;margin-bottom:16px;box-shadow:var(--shadow);border:1px solid var(--border);">
                <div style="font-size:2rem;width:48px;text-align:center;"><?= $ci[0] ?></div>
                <div>
                    <strong style="color:var(--navy);font-size:0.875rem;"><?= $ci[1] ?></strong>
                    <p style="font-size:1rem;font-weight:700;color:var(--text);margin:4px 0 2px;"><?= $ci[2] ?></p>
                    <p style="font-size:0.8rem;color:var(--muted);"><?= $ci[3] ?></p>
                </div>
            </div>
            <?php endforeach; ?>

            <div style="background:linear-gradient(135deg,var(--navy),#1a3a6e);border-radius:12px;padding:24px;color:white;margin-top:8px;">
                <h4 style="font-family:'Noto Serif',serif;margin-bottom:12px;">🇮🇳 Important Notice</h4>
                <p style="font-size:0.875rem;color:rgba(255,255,255,0.8);line-height:1.7;">Government officials never ask for money to process your scheme application. If anyone demands money in the name of government schemes, please report it to the cybercrime helpline: <strong>1930</strong></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
