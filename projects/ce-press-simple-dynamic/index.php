<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - My Awesome Company (PHP)</title>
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
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-cyan-600 hover:text-cyan-700">My Awesome Co.</a>
            <div class="space-x-4">
                <a href="index.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium nav-active">Home</a>
                <a href="about.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">About</a>
                <a href="services.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Services</a>
                <a href="contact.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="bg-cyan-600 text-white py-20 md:py-32">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Welcome to Our Awesome Company!</h1>
                <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">We provide innovative solutions to solve your most complex challenges. Discover how we can help you succeed.</p>
                <a href="services.php" class="bg-white text-cyan-600 font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">Our Services</a>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Why Choose Us?</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-gray-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center justify-center h-16 w-16 bg-cyan-500 text-white rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-3 text-center">Expert Solutions</h3>
                        <p class="text-gray-600 text-center">Our team of experts delivers top-notch solutions tailored to your specific needs.</p>
                    </div>
                    <div class="bg-gray-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center justify-center h-16 w-16 bg-cyan-500 text-white rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-3 text-center">Innovative Approach</h3>
                        <p class="text-gray-600 text-center">We leverage the latest technologies and creative thinking to drive results.</p>
                    </div>
                    <div class="bg-gray-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center justify-center h-16 w-16 bg-cyan-500 text-white rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.678 48.678 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M4.5 12l3 3m-3-3l-3 3" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-3 text-center">Client Focused</h3>
                        <p class="text-gray-600 text-center">Your success is our priority. We work closely with you to achieve your goals.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-cyan-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Ready to Get Started?</h2>
                <p class="text-lg text-gray-600 mb-8 max-w-xl mx-auto">Let's discuss how we can elevate your business. Contact us today for a free consultation.</p>
                <a href="contact.php" class="bg-cyan-600 text-white font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-cyan-700 transition duration-300">Contact Us</a>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; <?php echo date("Y"); ?> My Awesome Company. All rights reserved.</p>
            <p class="text-sm text-gray-400 mt-2">Designed with <span class="text-red-500">&hearts;</span> by Chris & Emma (PHP Version)</p>
        </div>
    </footer>

    <!-- No specific JS needed for this page other than what Tailwind provides, 
         but you could add PHP-driven dynamic content here or in the body. -->

</body>
</html>
