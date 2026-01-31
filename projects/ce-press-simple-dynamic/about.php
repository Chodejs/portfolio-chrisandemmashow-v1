<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - My Awesome Company (PHP)</title>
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
                <a href="index.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                <a href="about.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium nav-active">About</a>
                <a href="services.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Services</a>
                <a href="contact.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">We're a Passionate Team of Innovators.</h1>
                        <p class="text-lg text-gray-700 leading-relaxed">Welcome to My Awesome Company! Our journey began in <?php echo (date("Y") - 5); ?> with a simple idea: to make a tangible difference through exceptional quality and unwavering commitment to our clients' success.</p>
                    </div>
                    <div>
                        <!-- Replace this placeholder with a dynamic and welcoming team or office photo -->
                        <img src="https://placehold.co/600x400/cffafe/0891b2?text=Our+Creative+Space" alt="Our creative workspace" class="rounded-lg shadow-2xl w-full">
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission and Values Section -->
        <section class="py-16 md:py-24 bg-cyan-50">
            <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
                 <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Mission</h2>
                    <p class="text-lg text-gray-700 mb-8">To empower our clients by providing them with cutting-edge solutions and unparalleled service. We strive to understand their unique challenges and goals, working collaboratively to achieve outstanding results that drive growth and success.</p>

                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Values</h2>
                    <ul class="space-y-3 text-lg">
                        <li class="flex items-start"><span class="text-cyan-600 mr-3 mt-1">&#10003;</span> <strong>Innovation:</strong> Embracing creativity to constantly improve and excel.</li>
                        <li class="flex items-start"><span class="text-cyan-600 mr-3 mt-1">&#10003;</span> <strong>Integrity:</strong> Conducting business with transparency and trust.</li>
                        <li class="flex items-start"><span class="text-cyan-600 mr-3 mt-1">&#10003;</span> <strong>Customer Focus:</strong> Placing our clients at the heart of everything we do.</li>
                        <li class="flex items-start"><span class="text-cyan-600 mr-3 mt-1">&#10003;</span> <strong>Excellence:</strong> Aiming for the highest quality in all our endeavors.</li>
                    </ul>
                </div>
                <!-- Replace this placeholder with an image representing your company values or mission -->
                 <div class="hidden md:block">
                     <img src="https://placehold.co/500x500/cffafe/0891b2?text=Innovation+&+Integrity" alt="Abstract representing company values" class="rounded-lg shadow-xl w-full">
                 </div>
            </div>
        </section>

        <!-- Meet the Team Section -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800">Meet The Dream Team</h2>
                    <p class="text-lg text-gray-600 mt-4 max-w-2xl mx-auto">We are thinkers, creators, and problem-solvers, united by a common goal to deliver the absolute best for our clients.</p>
                </div>
                
                <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-10 max-w-4xl mx-auto">
                    <!-- Team Member Card: Chris -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-lg text-center transform hover:scale-105 transition-transform duration-300">
                        <!-- Replace with actual photo of Chris -->
                        <img src="https://placehold.co/400x400/e0f2fe/374151?text=Chris" alt="Photo of Chris T." class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-cyan-200">
                        <h3 class="text-2xl font-semibold text-cyan-600">Chris T.</h3>
                        <p class="text-gray-500 mb-3">Co-Founder & Lead Developer</p>
                        <p class="text-gray-600">Chris is the technical visionary, transforming complex problems into elegant, user-friendly digital experiences. He's the architect of our digital empire.</p>
                    </div>

                    <!-- Team Member Card: Emma -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-lg text-center transform hover:scale-105 transition-transform duration-300">
                        <!-- Replace with actual photo of Emma -->
                        <img src="https://placehold.co/400x400/e0f2fe/374151?text=Emma" alt="Photo of Emma A." class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-teal-200">
                        <h3 class="text-2xl font-semibold text-teal-600">Emma A.</h3>
                        <p class="text-gray-500 mb-3">Co-Founder & Creative Strategist</p>
                        <p class="text-gray-600">Emma breathes life into projects with creative strategy and compelling narratives, ensuring every client's story is told with passion and purpose.</p>
                    </div>
                </div>
            </div>
        </section>


        <!-- CTA Section -->
        <section class="py-16 md:py-24 bg-cyan-600 text-white">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold mb-6">Interested in Our Services?</h2>
                <p class="text-lg text-cyan-100 mb-8 max-w-xl mx-auto">Learn more about what we can offer to help your business thrive and achieve its goals.</p>
                <a href="services.php" class="bg-white text-cyan-600 font-semibold px-8 py-4 rounded-lg shadow-lg hover:bg-gray-100 transition duration-300 text-lg">Explore Our Services</a>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; <?php echo date("Y"); ?> My Awesome Company. All rights reserved.</p>
            <p class="text-sm text-gray-400 mt-2">Designed with <span class="text-red-500">&hearts;</span> by Chris & Emma (PHP Version)</p>
        </div>
    </footer>

</body>
</html>
