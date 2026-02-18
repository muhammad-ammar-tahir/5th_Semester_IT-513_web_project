<!Doctype html>
<html lang="en">

<!-- login.php -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login page</title>

    <link rel="stylesheet" href="/styles/output.css" />
    <meta name="description"
        content="Admin login page styled with Tailwind CSS. Professional, responsive, and accessible." />
</head>

<body class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">


    <!-- Right: Form -->
    <section class="p-8 bg-white rounded-2xl shadow-lg w-full max-w-lg">
        <div class="max-w-md mx-auto">

            <?php

            session_start();

            if (isset($_SESSION['error'])) {
                echo "<p class='mb-4 text-sm text-red-600 text-center'>" . $_SESSION['error'] . "</p>";
                unset($_SESSION['error']);
            }
            ?>


            <div class="flex flex-col items-center justify-center  mb-6">
                <h3 class="text-2xl pb-2 font-bold text-slate-900">Login page</h3>
                <p class="text-sm text-slate-500">Enter your credentials to continue</p>
            </div>



            <form class="space-y-6" action="/processing_page/process-login.php" method="POST" novalidate>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                    <div class="mt-2">
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="block w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm placeholder-slate-400 shadow-sm "
                            placeholder="mailaddress@yourdomain.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <div class="mt-2 relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="block w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm placeholder-slate-400 shadow-sm "
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember"
                            class="h-4 w-4 rounded border-slate-300 accent-blue-600 focus:ring-blue-600">
                        <span>Remember me</span>
                    </label>

                    <div>
                        <a href="#" class="text-indigo-600 hover:underline">Forgot password?</a>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center rounded-lg px-4 py-3 text-sm font-semibold shadow-md bg-blue-500 text-white hover:bg-blue-600 hover:cursor-pointer">
                        <!-- lock icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5 8a3 3 0 116 0v1h1a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4a2 2 0 012-2h1V8zm2 1V8a3 3 0 116 0v1H7z"
                                clip-rule="evenodd" />
                        </svg>
                        Login
                    </button>
                </div>

                <div class="text-center text-xs text-slate-600">
                    By signing in you agree to our <a href="#" class="text-blue-500 hover:underline">Terms</a> and <a
                        href="#" class="text-blue-500 hover:underline">Privacy Policy</a>.
                </div>
            </form>

            <div class="mt-6 border-t pt-6 text-center text-sm text-slate-500">
                <p>Not an admin? <a href="/Admission.php" class="text-indigo-600 hover:underline">Sign in as user</a></p>
            </div>

            <footer class="mt-8 text-xs text-slate-500 text-center">
                © <span id="year">2025</span> UAF School System All rights reserved.
            </footer>
        </div>
    </section>

    <script>
        // small progressive enhancement: set year automatically (no Tailwind requirement)
        try {
            document.getElementById('year').textContent = new Date().getFullYear();
        } catch (e) {}
    </script>


</body>

</html>

