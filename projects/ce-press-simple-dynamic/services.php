<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - My Awesome Company (PHP)</title>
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
                <a href="about.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">About</a>
                <a href="services.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium nav-active">Services</a>
                <a href="contact.php" class="text-gray-600 hover:text-cyan-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6">
                <h1 class="text-4xl md:text-5xl font-bold text-center text-gray-800 mb-16">Our Comprehensive Services</h1>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 bg-cyan-100 text-cyan-600 rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Strategic Consulting</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">We provide expert strategic consulting to help you navigate complex business landscapes and achieve your long-term objectives.</p>
                        <a href="contact.php?service=consulting" class="mt-auto text-center bg-cyan-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-cyan-600 transition duration-300">Learn More</a>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 bg-emerald-100 text-emerald-600 rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Web Development</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">Custom web development solutions, from stunning websites to complex web applications, built with the latest technologies.</p>
                        <a href="contact.php?service=webdev" class="mt-auto text-center bg-emerald-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-emerald-600 transition duration-300">Learn More</a>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                         <div class="flex items-center justify-center h-20 w-20 bg-violet-100 text-violet-600 rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Digital Marketing</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">Boost your online presence with our comprehensive digital marketing strategies, including SEO, SMM, and content creation.</p>
                        <a href="contact.php?service=marketing" class="mt-auto text-center bg-violet-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-violet-600 transition duration-300">Learn More</a>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 bg-amber-100 text-amber-600 rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.108 1.204.165.397.505.71.93.78l.894.149c.542.09.94.56.94 1.11v1.093c0 .55-.398 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.93.78-.164.398-.142.854.108 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.78.93l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.149c-.542-.09-.94-.56-.94-1.11v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773c.39-.39.902-.44 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.93l.149-.894z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Managed IT Services</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">Reliable and proactive IT support and management to keep your systems running smoothly and securely.</p>
                        <a href="contact.php?service=itsupport" class="mt-auto text-center bg-amber-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-amber-600 transition duration-300">Learn More</a>
                    </div>

                     <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 bg-rose-100 text-rose-600 rounded-full mb-6 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.355a15.07 15.07 0 01-4.5 0m3.75 2.355a18.083 18.083 0 01-4.5 0M9.75 6.75h4.5M9.75 6.75c0-1.519-1.232-2.75-2.75-2.75S4.25 5.231 4.25 6.75c0 1.519 1.232 2.75 2.75 2.75S9.75 8.269 9.75 6.75zM16.5 9.75a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Training & Workshops</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">Empower your team with our tailored training programs and interactive workshops designed to enhance skills and knowledge.</p>
                        <a href="contact.php?service=training" class="mt-auto text-center bg-rose-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-rose-600 transition duration-300">Learn More</a>
                    </div>
                    
                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 bg-cyan-100 text-cyan-600 rounded-full mb-6 mx-auto">
                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Custom Solutions</h3>
                        <p class="text-gray-600 mb-6 text-center flex-grow">Have a unique challenge? We specialize in developing bespoke solutions tailored precisely to your requirements.</p>
                        <a href="contact.php?service=custom" class="mt-auto text-center bg-cyan-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-cyan-600 transition duration-300">Learn More</a>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-cyan-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Let's Build Something Amazing Together</h2>
                <p class="text-lg text-gray-600 mb-8 max-w-xl mx-auto">Reach out to us to discuss your project ideas and how we can help bring them to life.</p>
                <a href="contact.php" class="bg-cyan-600 text-white font-semibold px-8 py-3 rounded-lg shadow-lg hover:bg-cyan-700 transition duration-300">Get in Touch</a>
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
