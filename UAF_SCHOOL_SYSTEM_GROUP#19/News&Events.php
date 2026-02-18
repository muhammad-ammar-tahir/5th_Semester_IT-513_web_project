<?php
$pageTitle = "News & Events";
?>

<?php
require_once __DIR__ . '/includes/header.php';
?>

    <!-- News Section -->
    <section class="container mx-auto py-16">
        <h2 class="text-3xl font-bold text-center text-blue-600 mb-10">Latest News & Events</h2>

        <div class="grid md:grid-cols-3 mx-10 md:mx-30 gap-8">

            <div class="bg-white shadow-md rounded-lg p-4 hover:scale-105 duration-300">
                <img src="/images/annual sport.jpg" class="rounded-lg mb-4">
                <h3 class="text-xl font-bold text-blue-600 mb-2">Annual Sports Day</h3>
                <p class="text-gray-700">Our school successfully hosted the annual sports day with active participation
                    of students.</p>
            </div>

            <div class="bg-white shadow-md rounded-lg p-4 hover:scale-105 duration-300">
                <img src="/images/exhibation.jpg" class="rounded-lg mb-6">
                <h3 class="text-xl font-bold text-blue-600 mb-2">Science Exhibition 2025</h3>
                <p class="text-gray-700">Students presented creative scientific models showcasing innovation and
                    technology.</p>
            </div>

            <div class="bg-white shadow-md rounded-lg p-5 hover:scale-105 duration-300">
                <img src="/images/parentptm.jpg" class="rounded-lg mb-4">
                <h3 class="text-xl font-bold text-blue-600 mb-2">Parent-Teacher Meeting</h3>
                <p class="text-gray-700">A productive meeting held to discuss academic progress and student development.
                </p>
            </div>

        </div>
    </section>

    <!-- Footer -->
   <?php
   require_once __DIR__ . '/includes/footer.php';
   ?>


