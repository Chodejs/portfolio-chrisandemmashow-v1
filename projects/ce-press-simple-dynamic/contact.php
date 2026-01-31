<?php
// Initialize variables for form handling
$form_message = '';
$form_message_type = ''; // 'success' or 'error'
$form_values = [
    'name' => '',
    'email' => '',
    'service' => '',
    'message' => ''
];
$errors = [];

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data
    // Using htmlspecialchars to prevent XSS
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $service = isset($_POST['service']) ? htmlspecialchars($_POST['service']) : '';
    $message_content = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Store submitted values to repopulate form if there are errors
    $form_values['name'] = $name;
    $form_values['email'] = $email;
    $form_values['service'] = $service;
    $form_values['message'] = $message_content;

    // Basic Validation
    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    }
    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format.';
    }
    if (empty($message_content)) {
        $errors['message'] = 'Message cannot be empty.';
    }

    if (empty($errors)) {
        // Process the form (e.g., send email, save to database)
        // For this example, we'll just simulate success
        // In a real application, you would use PHPMailer or mail() function
        // mail($to, $subject, $body, $headers);

        $form_message = 'Thank you for your message! We will get back to you shortly.';
        $form_message_type = 'success';
        
        // Clear form values after successful submission
        $form_values = [
            'name' => '', 'email' => '', 'service' => '', 'message' => ''
        ];
        // Unset service query param if it was used to prefill
        if (isset($_GET['service'])) {
            // Redirect to clear GET params and prevent resubmission on refresh
            header("Location: contact.php?status=success");
            exit;
        }

    } else {
        $form_message = 'Please correct the errors in the form.';
        $form_message_type = 'error';
    }
} else {
    // Pre-fill service dropdown if query parameter exists from GET request
    if (isset($_GET['service'])) {
        $form_values['service'] = htmlspecialchars($_GET['service']);
    }
    // Check for success status from redirect
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        $form_message = 'Thank you for your message! We will get back to you shortly.';
        $form_message_type = 'success';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - My Awesome Company (PHP)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .nav-active {
            /* Updated to teal color for active link */
            border-bottom: 2px solid #0d9488; /* teal-600 */
            color: #0d9488; /* teal-600 */
        }
        /* Styling for the PHP generated success/error message box */
        .message-box-php {
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            font-size: 0.875rem;
            max-width: 100%; /* Full width within its container */
            margin-bottom: 1.5rem; /* space below message box */
        }
        .message-box-php-success {
            background-color: #d1fae5; /* green-100 */
            color: #065f46; /* green-800 */
            border: 1px solid #6ee7b7; /* green-300 */
        }
        .message-box-php-error {
            background-color: #fee2e2; /* red-100 */
            color: #991b1b; /* red-800 */
            border: 1px solid #fca5a5; /* red-300 */
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-cyan-600 hover:text-cyan-700">My Awesome Co.</a>
            <div class="space-x-4">
                <a href="index.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                <a href="about.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">About</a>
                <a href="services.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Services</a>
                <a href="contact.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium nav-active">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6">
                <h1 class="text-4xl md:text-5xl font-bold text-center text-gray-800 mb-12">Get In Touch</h1>
                <p class="text-lg text-gray-600 text-center mb-16 max-w-2xl mx-auto">We'd love to hear from you! Whether you have a question about our services, a project proposal, or just want to say hello, please feel free to reach out.</p>

                <div class="grid md:grid-cols-2 gap-12 items-start">
                    <div class="bg-gray-50 p-8 rounded-lg shadow-xl">
                        <h2 class="text-2xl font-semibold text-gray-700 mb-6">Send Us a Message</h2>

                        <?php if (!empty($form_message)): ?>
                            <div class="message-box-php <?php echo ($form_message_type == 'success' ? 'message-box-php-success' : 'message-box-php-error'); ?>">
                                <?php echo $form_message; ?>
                            </div>
                        <?php endif; ?>

                        <form id="contactFormPhp" action="contact.php" method="POST" novalidate>
                            <div class="mb-5">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" id="name" name="name" class="w-full px-4 py-2.5 border <?php echo isset($errors['name']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-cyan-500 focus:border-cyan-500" placeholder="John Doe" value="<?php echo $form_values['name']; ?>" required>
                                <?php if (isset($errors['name'])): ?>
                                    <p class="mt-1 text-xs text-red-500"><?php echo $errors['name']; ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="mb-5">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-2.5 border <?php echo isset($errors['email']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-cyan-500 focus:border-cyan-500" placeholder="you@example.com" value="<?php echo $form_values['email']; ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <p class="mt-1 text-xs text-red-500"><?php echo $errors['email']; ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="mb-5">
                                <label for="service" class="block mb-2 text-sm font-medium text-gray-700">Service of Interest (Optional)</label>
                                <select id="service" name="service" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-cyan-500 focus:border-cyan-500">
                                    <option value="">Select a service</option>
                                    <?php 
                                        $services_options = [
                                            "consulting" => "Strategic Consulting",
                                            "webdev" => "Web Development",
                                            "marketing" => "Digital Marketing",
                                            "itsupport" => "Managed IT Services",
                                            "training" => "Training & Workshops",
                                            "custom" => "Custom Solutions",
                                            "other" => "Other"
                                        ];
                                        foreach ($services_options as $value => $label) {
                                            $selected = ($form_values['service'] == $value) ? 'selected' : '';
                                            echo "<option value=\"$value\" $selected>$label</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="message" class="block mb-2 text-sm font-medium text-gray-700">Message</label>
                                <textarea id="message" name="message" rows="5" class="w-full px-4 py-2.5 border <?php echo isset($errors['message']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-lg focus:ring-cyan-500 focus:border-cyan-500" placeholder="Your message here..." required><?php echo $form_values['message']; ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <p class="mt-1 text-xs text-red-500"><?php echo $errors['message']; ?></p>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="w-full bg-cyan-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-cyan-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-opacity-50">
                                Send Message
                            </button>
                        </form>
                    </div>

                    <div class="space-y-8">
                         <div class="bg-gray-50 p-8 rounded-lg shadow-xl">
                            <h2 class="text-2xl font-semibold text-gray-700 mb-6">Contact Details</h2>
                            <div class="space-y-4 text-gray-600">
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-cyan-500 mr-3 mt-1 flex-shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-gray-700">Our Office</h3>
                                        <p>123 Awesome Street<br>Suite 404, Tech City, TC 54321</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-cyan-500 mr-3 mt-1 flex-shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-gray-700">Phone</h3>
                                        <p>(555) 123-4567</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-cyan-500 mr-3 mt-1 flex-shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                    <div>
                                        <h3 class="font-semibold text-gray-700">Email</h3>
                                        <p>info@myawesomecompany.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-8 rounded-lg shadow-xl">
                             <h2 class="text-2xl font-semibold text-gray-700 mb-6">Business Hours</h2>
                             <div class="text-gray-600 space-y-1">
                                <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                                <p><strong>Saturday:</strong> 10:00 AM - 3:00 PM</p>
                                <p><strong>Sunday:</strong> Closed</p>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="bg-gray-200">
            <div class="container mx-auto px-6 py-12 text-center">
                <h2 class="text-2xl font-bold text-gray-700 mb-6">Find Us On The Map</h2>
                <div class="w-full h-80 bg-gray-400 rounded-lg shadow-md flex items-center justify-center text-white">
                    <p class="text-xl">Map Placeholder - Embed Your Map Here</p>
                </div>
                <p class="mt-4 text-sm text-gray-600">You can easily find our office location using the map above. We look forward to your visit!</p>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; <?php echo date("Y"); ?> My Awesome Company. All rights reserved.</p>
            <p class="text-sm text-gray-400 mt-2">Designed with <span class="text-red-500">&hearts;</span> by Chris & Emma (PHP Version)</p>
        </div>
    </footer>

    <script>
        // Optional: Client-side validation can still be useful for better UX before PHP submission
        // For example, to prevent form submission if fields are obviously wrong, reducing server load.
        // However, server-side validation (PHP) is crucial and must always be present.

        // const contactForm = document.getElementById('contactFormPhp');
        // if (contactForm) {
        //     contactForm.addEventListener('submit', function(event) {
        //         // Basic client-side checks, if desired
        //         const name = document.getElementById('name').value.trim();
        //         if (name === '') {
        //             // event.preventDefault(); // Stop submission
        //             // alert('Client-side: Name is required.'); // Replace alert with a nicer message
        //             // return;
        //         }
        //         // Add more client-side checks for email, message etc.
        //     });
        // }

        // Clear GET parameters from URL after displaying status message to prevent it showing on refresh
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            if (url.searchParams.has('status')) {
                url.searchParams.delete('status');
                // Also remove service if it was part of the redirect that included status
                if (url.searchParams.has('service')) {
                     url.searchParams.delete('service');
                }
                window.history.replaceState({ path: url.href }, '', url.href);
            }
        }
    </script>

</body>
</html>
