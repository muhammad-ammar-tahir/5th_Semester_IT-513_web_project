<?php

?>
<!-- navigation.php file -->


<!-- Navbar -->
    
<nav id="navMenu"
        class="hidden md:block absolute md:static top-20 left-0 w-full md:w-auto bg-white shadow-md md:shadow-none z-40">

        <ul class="flex flex-col md:flex-row md:items-center gap-6 md:gap-10 text-black font-bold p-6 md:p-0">

                <li><a href="/index.php"
                                class="hover:bg-black hover:text-white p-3 rounded duration-300 hover:scale-110 block">Home</a>
                </li>

                <li><a href="/Aboutus.php"
                                class="hover:bg-black hover:text-white p-3 rounded duration-300 hover:scale-110 block">About
                                Us</a></li>

                <li><a href="/Admission.php"
                                class="hover:bg-black hover:text-white p-3 rounded duration-300 hover:scale-110 block">Admission</a>
                </li>

                <li><a href="/News&Events.php"
                                class="hover:bg-black hover:text-white p-3 rounded duration-300 hover:scale-110 block">News
                                &
                                Events</a></li>

                <li><a href="/Contactus.php"
                                class="hover:bg-black hover:text-white p-3 rounded duration-300 hover:scale-110 block">Contact
                                Us</a></li>

                <!-- SignUp Button (Visible on Mobile inside menu) -->
                <li class="md:hidden">
                        <a href="/login.php">
                                <button id="login" name="login"
                                        class="bg-blue-500 text-white font-bold p-3 rounded-2xl duration-300 hover:scale-110 w-full">
                                        Login
                                </button>
                        </a>
                </li>

        </ul>
</nav>

