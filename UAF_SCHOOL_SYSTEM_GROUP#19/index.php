<?php 
$pageTitle = "Home";
?>   

<?php 
require_once __DIR__ . '/includes/header.php';
?>
    <!-- HERO SECTION -->
    <section class=" py-15">
        <div class="max-w-6xl px-8 grid md:grid-cols-2 items-center gap-10">

            <div class="bg-white rounded-3xl p-10">
                <h1 class="text-2xl md:text-4xl font-extrabold text-blue-600 leading-tight">
                    Welcome to UAF School
                </h1>
                <p class="mt-4 text-gray-600 text-lg">
                <ul>
                    <li>A place where education meets excellence. Our mission is to develop confident,
                        creative, and responsible students who achieve their full potential.
                    </li>
                    <li>At UAF School, we offer a holistic learning experience with state-of-the-art facilities,
                        experienced faculty, and a vibrant community.
                    </li>
                    <li>
                        Join us to embark on a journey of knowledge, growth, and success.
                    </li>
                </ul>
                </p>

                <div class="mt-6 flex gap-4">
                    <a href="Admission.php"
                        class="bg-blue-600 hover:bg-blue-700 hover:scale-105 duration-300 text-white px-6 py-3 rounded-lg font-semibold">
                        Apply Now
                    </a>
                    <a href="Aboutus.php"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold">
                        Learn More
                    </a>
                </div>
            </div>

            <div class="">
                <img src="/images/school1.png" alt="School Image" class="rounded-xl shadow-xl border-1 hover:scale-110 duration-500">
            </div>

        </div>
    </section>

    <!-- Features -->
    <section class="container mx-auto py-16">
        <h3 class="text-3xl font-bold text-center mb-10 text-gray-800">Why Choose Us?</h3>

        <div class="grid md:grid-cols-3 mx-10 md:mx-[10%] gap-8">
            <div class="bg-white shadow-md p-4 rounded-lg hover:scale-105 duration-300">
                <img src="/images/Teachers.jpg" alt="" class="rounded-lg mb-4  ">
                <h4 class="text-xl font-bold mb-2 text-blue-600">Experienced Teachers</h4>
                <p class="text-gray-600">Highly qualified faculty providing excellent education.</p>
            </div>

            <div class="bg-white shadow-md p-4 rounded-lg hover:scale-105 duration-300">
                <img src="/images/class rooms.jpg" alt="" class="rounded-lg mb-4 ">
                <h4 class="text-xl font-bold mb-2 text-blue-600">Modern Classrooms</h4>
                <p class="text-gray-600">Smart rooms equipped with digital learning tools.</p>
            </div>

            <div class="bg-white shadow-md p-4 rounded-lg hover:scale-105 duration-300 ">
                <img src="/images/sports.jpg" alt="" class="rounded-lg my-4 ">
                <h4 class="text-xl font-bold mb-2 text-blue-600">Sports & Activities</h4>
                <p class="text-gray-600">Focus on sports, creativity, and extra-curricular excellence.</p>
            </div>
        </div>
    </section>

   

<?php 
require_once __DIR__ . '/includes/footer.php';
?>

