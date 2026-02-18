<?php
//Admission.php
session_start();

$pageTitle = "Admission";

?>

<?php
require_once __DIR__ . '/includes/header.php';
?>

<!-- Alerts  for error message -->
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

<!-- Admission Form -->
<section class="  py-16">
    <h2 class="text-3xl font-bold text-center text-blue-600 mb-8 text-shadow-black">UAF Admission Form</h2>

    <form action="/processing_page/process-admission.php" method="POST" class="bg-white p-4 rounded-lg shadow-md w-full md:w-3xl mx-auto mb-16">

        <!-- ACCOUNT INFORMATION -->
        <fieldset class="border-2 border-l-4 border-blue-600 p-6 rounded-xl shadow-sm bg-white">

            <legend class=" border-2 border-blue-600 rounded-xl px-3 text-2xl font-bold text-black">Account
                Information</legend>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">

                <div>
                    <label for="username" class="block text-black font-medium mb-1">Username</label>
                    <input type="text" id="username" name="username" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full  "
                        placeholder="Enter username">
                </div>

                <div>
                    <label for="email" class="block text-black font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full  "
                        placeholder="Enter email">
                </div>

                <div>
                    <label for="password" class="block text-black font-medium mb-1">Password</label>
                    <input type="password" id="password" name="password" required minlength="8"
                        class="border border-gray-300 rounded-lg p-2.5 w-full  "
                        placeholder="Enter password">
                </div>

                <div>
                    <label for="confirm_password" class="block text-black font-medium mb-1">Confirm
                        Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        class="border border-gray-300 rounded-lg p-2.5 w-full  "
                        placeholder="Confirm password">
                </div>

            </div>
        </fieldset>

        <!-- PERSONAL INFORMATION -->
        <fieldset class="border-2 border-l-4 border-blue-600 p-6 mt-12 rounded-xl shadow-sm bg-white">
            <legend class="border-2 border-blue-600 rounded-xl px-3 text-2xl font-bold text-black">
                Personal Information
            </legend>

            <!-- Grid: 2 Columns -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">

                <!-- Student Name -->
                <div>
                    <label class="block text-black font-medium mb-1">Student Name</label>
                    <input type="text" name="student_name" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="Enter student name">
                </div>

                <!-- Father Name -->
                <div>
                    <label class="block text-black font-medium mb-1">Father Name</label>
                    <input type="text" name="father_name" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="Enter father name">
                </div>

                <!-- Age -->
                <div>
                    <label class="block text-black font-medium mb-1">Age</label>
                    <input type="number" name="age" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="Enter age">
                </div>

                <!-- ID or BFORM number -->
                <div>
                    <label class="block text-black font-medium mb-1">B_Form No</label>
                    <input type="text" name="B_Form" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="Enter B_Form or ID card number">
                </div>

                <!-- Contact Number -->
                <div>
                    <label class="block text-black font-medium mb-1">Contact Number</label>
                    <input type="tel" name="contact_number" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="03XX-XXXXXXX">
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-black font-medium mb-1">Gender</label>
                    <select name="gender" required class="border border-gray-300 rounded-lg p-2.5 w-full bg-white ">
                        <option>Select gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>

                <!-- Class -->
                <div>
                    <label class="block text-black font-medium mb-1">Class</label>
                    <select name="class" required class="border border-gray-300 rounded-lg p-2.5 w-full bg-white ">
                        <option>Select class</option>
                        <option>Class 1</option>
                        <option>Class 2</option>
                        <option>Class 3</option>
                        <option>Class 4</option>
                        <option>Class 5</option>
                        <option>Class 6</option>
                        <option>Class 7</option>
                        <option>Class 8</option>
                        <option>Class 9</option>
                        <option>Class 10</option>
                    </select>
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-black font-medium mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" required class="border border-gray-300 rounded-lg p-2.5 w-full ">
                </div>

                <!-- Address (Full Width) -->
                <div class="md:col-span-2">
                    <label class="block text-black font-medium mb-1">Address</label>
                    <textarea rows="3" name="address" required class="border border-gray-300 rounded-lg p-2.5 w-full "
                        placeholder="Enter address"></textarea>
                </div>

            </div>


        </fieldset>

        <!-- ---------------- FORM BUTTONS ---------------- -->
        <div class="flex flex-col md:flex-row justify-between mt-6 gap-4">

            <!-- ============== SM SCREEN ONLY ============== -->
            <div class="flex flex-col w-full md:hidden gap-3">

                <!-- Row 1: Submit 40% + space 40% + Print 20% -->
                <div class="flex w-full items-center">

                    <!-- Submit 40% -->
                    <button type="submit"
                        class="bg-blue-600 text-white font-bold px-3 py-3 rounded-lg shadow hover:bg-blue-700 w-[30%]">
                        Submit
                    </button>

                    <!-- Middle empty space 40% -->
                    <div class="w-[55%]"></div>

                    <!-- Print 20% -->
                    <button type="button" onclick="window.print()"
                        class="bg-gray-600 text-white font-bold px-2 py-2 rounded-lg shadow hover:bg-gray-700 w-[15%] text-sm">
                        Print
                    </button>

                </div>

                <!-- Row 2: Clear Form 40% width -->
                <button type="reset"
                    class="bg-red-600 text-white font-bold px-3 py-3 rounded-lg shadow hover:bg-red-700 w-[30%]">
                    Clear Form
                </button>

            </div>

            <!-- ============== MD AND ABOVE (YOUR ORIGINAL) ============== -->
            <div class="hidden md:flex flex-row justify-between w-full items-center gap-8">

                <div class="flex flex-row gap-8 items-center">
                    <button type="submit"
                        class="bg-blue-600 text-white font-bold px-4 py-3 rounded-lg shadow hover:bg-blue-700">
                        Submit
                    </button>

                    <button type="reset"
                        class="bg-red-600 text-white font-bold px-4 py-3 rounded-lg shadow hover:bg-red-700">
                        Clear Form
                    </button>
                </div>

                <button type="button" onclick="window.print()"
                    class="bg-gray-600 text-white px-3 py-2 rounded-md shadow hover:bg-gray-700 text-sm">
                    Print Form
                </button>

            </div>

        </div>

    </form>
</section>

<!-- Footer -->
<?php
require_once __DIR__ . '/includes/footer.php';
?>


