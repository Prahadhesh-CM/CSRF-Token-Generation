<?php
session_start();

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Appointment System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container has-text-centered">
                <div class="columns is-centered">
                    <div class="column is-5-tablet is-4-desktop">
                        <div class="card glass-card animate-fade-up">
                            <div class="card-content">
                                <div class="mb-5">
                                    <span class="icon is-large has-text-primary">
                                        <i class="fas fa-heartbeat fa-3x"></i>
                                    </span>
                                </div>
                                <h1 class="title is-3 has-text-dark font-heading">
                                    Welcome to the Clinic
                                </h1>
                                <p class="subtitle is-6 has-text-grey mb-6">
                                    Securely book your appointment with us today. Experience premium healthcare management.
                                </p>
                                <a href="appointment_form.php" class="button is-primary is-medium is-rounded is-fullwidth hover-elevate">
                                    <span>Book Appointment</span>
                                    <span class="icon is-small">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </a>
                                
                                <div class="mt-5 is-size-7 has-text-grey-light">
                                    <span class="icon-text">
                                        <span class="icon">
                                            <i class="fas fa-shield-alt"></i>
                                        </span>
                                        <span>Secure Session Active</span>
                                    </span>
                                    <div class="is-hidden">Token: <?php echo substr($_SESSION['csrf_token'], 0, 10) . '...'; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
