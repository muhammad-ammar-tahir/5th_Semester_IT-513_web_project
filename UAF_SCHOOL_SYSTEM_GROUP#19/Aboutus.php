<?php
$pageTitle = "About Us";

?>

<?php 
require_once __DIR__ . '/includes/header.php';
?>

    <!-- About Section -->
    <section class="container mx-auto py-16">
        <h2 class="text-4xl font-bold text-center text-blue-600 mb-10">About Our School</h2>

        <p class="text-gray-700 text-lg leading-relaxed text-center max-w-3xl mx-auto">
            UAF School is dedicated to providing a balanced academic environment.
            Since 1998, we have been nurturing young minds with advanced learning programs,
            strong moral values, and a focus on creativity and leadership.
        </p>

        <div class="grid md:grid-cols-2 gap-10 mt-12">
            <div>
                <img src="/images/about2.avif" class=" w-100 h-auto mx-auto rounded-lg shadow-lg hover:scale-105 duration-300"
                    alt="About Us Image">
                

            </div>

            <div>
                <h3 class="text-2xl font-bold text-blue-600 mb-4 mx-3 md:mx-1">Our Mission</h3>
                <p class="text-gray-700 mb-6 mx-3 md:mx-1">
                    To provide high-quality education that develops intellectual, emotional, and physical growth.
                </p>

                <h3 class="text-2xl font-bold text-blue-600 mb-4 mx-3 md:mx-1">Our Vision</h3>
                <p class="text-gray-700 mx-3 md:mx-1">
                    To become one of the top educational institutions known for excellence and innovation.
                </p>
            </div>
        </div>

    </section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

