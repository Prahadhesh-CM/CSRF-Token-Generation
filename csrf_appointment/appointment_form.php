<?php
session_start();

// Ensure token exists, if not redirect to index to generate it
if (empty($_SESSION['csrf_token'])) {
    header("Location: index.php");
    exit();
}
echo $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container">
                <div class="columns is-centered">
                    <div class="column is-6-tablet is-5-desktop">
                        <div class="card glass-card animate-fade-in">
                            <div class="card-content">
                                <div class="has-text-centered mb-5">
                                    <h1 class="title is-3 has-text-dark font-heading">Book Appointment</h1>
                                    <p class="subtitle is-6 has-text-grey">Please fill in the details below</p>
                                </div>
                                
                                <form action="process_appointment.php" method="POST">
                                    <!-- CSRF Token -->
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    
                                    <div class="field">
                                        <label class="label">Patient Name</label>
                                        <div class="control has-icons-left">
                                            <input class="input is-rounded" type="text" id="patient_name" name="patient_name" placeholder="John Doe" required>
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="field">
                                        <label class="label">Email Address</label>
                                        <div class="control has-icons-left">
                                            <input class="input is-rounded" type="email" id="patient_email" name="patient_email" placeholder="hello@example.com" required>
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="field">
                                        <label class="label">Mobile Number</label>
                                        <div class="control has-icons-left">
                                            <input class="input is-rounded" type="tel" id="patient_mobile" name="patient_mobile" placeholder="+1 234 567 8900" required>
                                            <span class="icon is-small is-left">
                                                <i class="fas fa-phone"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="columns">
                                        <div class="column">
                                            <div class="field">
                                                <label class="label">Date</label>
                                                <div class="control has-icons-left">
                                                    <input class="input is-rounded" type="date" id="appointment_date" name="appointment_date" required>
                                                    <span class="icon is-small is-left">
                                                        <i class="fas fa-calendar"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="column">
                                            <div class="field">
                                                <label class="label">Time</label>
                                                <div class="control has-icons-left">
                                                    <input class="input is-rounded" type="time" id="appointment_time" name="appointment_time" required>
                                                    <span class="icon is-small is-left">
                                                        <i class="fas fa-clock"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="field">
                                        <label class="label">Reason for Visit</label>
                                        <div class="control">
                                            <textarea class="textarea is-rounded" id="reason" name="reason" rows="3" placeholder="Briefly describe your symptoms..." required></textarea>
                                        </div>
                                    </div>

                                    <button type="submit" class="button is-primary is-rounded is-fullwidth mt-4 hover-elevate">
                                        <span>Confirm Booking</span>
                                    </button>
                                </form>

                                <div class="has-text-centered mt-4">
                                    <a href="index.php" class="is-size-7 has-text-grey hover-text-primary">
                                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
                                        <span>Back to Home</span>
                                    </a>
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
