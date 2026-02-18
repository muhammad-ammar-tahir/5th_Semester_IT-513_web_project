<?php
// contact-success.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<section class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-br from-green-50 via-white to-green-100 px-4">
    <div class="bg-white p-10 rounded-2xl shadow-xl max-w-lg w-full border border-green-200">
        
        <!-- Success Icon -->
        <div class="flex justify-center mb-4">
            <div class="bg-green-100 p-4 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.778 7.778a1 1 0 01-1.414 0L3.293 10.95a1 1 0 011.414-1.414l3.102 3.102 7.071-7.071a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <!-- Message -->
        <h2 class="text-3xl font-semibold text-green-700 text-center mb-2">
            Message Sent Successfully!
        </h2>
        <p class="text-gray-600 text-center mb-6 leading-relaxed">
            Thank you for contacting us. We’ve received your message and our team 
            will get back to you shortly.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            
            <!-- Send another message -->
            <a href="../../Contactus.php" 
               class="w-full sm:w-auto text-center bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                Send Another Message
            </a>

            <!-- Go home -->
            <a href="../../index.php" 
               class="w-full sm:w-auto text-center bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                Back to Home
            </a>

        </div>
    </div>
</section>

<?php   
require_once __DIR__ . '/../../includes/footer.php';
?>


