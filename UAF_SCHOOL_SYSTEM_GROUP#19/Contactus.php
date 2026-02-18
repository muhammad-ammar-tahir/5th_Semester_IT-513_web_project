<?php
$pageTitle = "Contact Us";

session_start();

?>

<?php
require_once __DIR__ . '/includes/header.php';
?>

<!-- Alerts for error message  -->
<?php if (!empty($_SESSION['error'])): ?>
    <div class="mx-6 mt-6 mb-6 border border-red-300 bg-red-50 text-red-700 px-4 py-3 rounded">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>



<?php

// if (isset($_SESSION['error'])) {
//     echo "<p style='color:red; font-weight:bold; text-align:center; margin:10px 0;'>
//             " . $_SESSION['error'] . "
//           </p>";
//     unset($_SESSION['error']);
// }

// if (isset($_SESSION['success'])) {
//     echo "<p style='color:green; font-weight:bold; text-align:center; margin:10px 0;'>
//             ".$_SESSION['success']."
//           </p>";
//     unset($_SESSION['success']);
// }

?>


<!-- Contact -->
<section class="  py-16">
    <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">Get In Touch</h2>

    <h3 class="text-center mb-10 italic text-gray-600">We would love to hear from you! Please fill out the form
        below to reach us.</h3>

    <form action="/processing_page/process-contact.php" method="POST" class="bg-white p-4 rounded-lg shadow-md w-full md:w-3xl mx-auto mb-16">

        <fieldset class=" mx-auto rounded-lg border-2 border-l-4 border-blue-600 p-6 shadow-md  ">

            <legend class="border-2 border-blue-600 rounded-xl px-3 py-1 text-2xl font-bold text-black">Contact Form
            </legend>
            <!-- Contact Form -->
            <div class=" p-2 rounded-lg">
                <h3 class="text-xl font-bold mb-6 text-blue-600">Send US a Message</h3>



                <div class="mb-5">
                    <label class="block text-black font-semibold mb-1">Name</label>
                    <input type="text" required placeholder="Enter your name" name="name"
                        class="w-full p-3 rounded-lg border border-gray-300 ">
                </div>

                <div class="mb-5">
                    <label class="block text-black font-semibold mb-1">Email</label>
                    <input type="email" required placeholder="Enter your email" name="email"
                        class="w-full p-3 rounded-lg border border-gray-300 ">
                </div>

                <div class="mb-5">
                    <label class="block text-black font-semibold mb-1">Subject</label>
                    <input type="text" required placeholder="Subject" name="subject"
                        class="w-full p-3 rounded-lg border border-gray-300 ">
                </div>

                <div class="mb-5">
                    <label class="block text-black font-semibold mb-1">Message</label>
                    <textarea rows="5" required placeholder="Type your message here..." name="message"
                        class="w-full p-3 rounded-lg border border-gray-300 "></textarea>
                </div>

                <div>
                    <button type="submit"
                        class="bg-blue-600 text-white w-full md:w-auto font-bold px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                        Send Message
                    </button>
                </div>


            </div>
        </fieldset>

    </form>
    <!-- bg-white p-4 rounded-lg shadow-md w-full md:w-3xl mx-auto mb-16 -->

    <div class="bg-white p-4 rounded-lg shadow-md w-full md:w-3xl mx-auto mb-16">
        <fieldset
            class=" bg-white w-full md:3xl mx-auto border-2 border-l-4 border-blue-600 p-6 rounded-lg shadow-md">
            <legend class="border-2 border-blue-600 rounded-xl px-3 py-1 font-bold text-2xl text-black">Contact
                Information</legend>
            <!-- Contact Information -->
            <!-- Contact Info -->
            <div class="  ">
                <h3 class="text-xl font-bold mb-6 text-blue-600">School Details</h3>

                <h3 class=" font-bold text-black">Address:</h3>
                <p class="text-black mb-2">UAF School Main Campus, Faisalabad, Pakistan.</p>

                <h3 class=" font-bold text-black  mt-4">Phone:</h3>
                <p class="text-black">+92 329 2526060</p>
                <p class="text-black">+92 347 7652734</p>

                <h3 class=" font-bold text-black  mt-4">Email:</h3>
                <p class="text-black">info@uafschool.edu.pk</p>
                <p class="text-black">ammartahir245@gmail.com</p>
            </div>
        </fieldset>

    </div>



</section>

<!-- Footer -->
<?php
require_once __DIR__ . '/includes/footer.php';
?>


