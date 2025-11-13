<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page</title>
    <link href="<?php echo BASEURL; ?>/src/css/output.css" rel="stylesheet">
</head>

<body class="bg-white h-screen">
    <section>
        <div
            class="lg:flex lg:justify-between items-center px-6 mx-auto md:h-screen lg:py-0">
            <div class="flex justify-center">
                <img src="<?php echo BASEURL ?>/src/asset/image/LoginImages.jpg" alt="Images" class="w-1/2" />
            </div>

            <div
                class="w-full bg-white rounded-lg shadow mr-10 md:mt-0 p-5">
                <?php if (isset($error)): ?>
                    <div class="bg-red-600 text-white w-full p-3 rounded-2xl text-center my-5">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <div class="mt-3 space-y-4 md:space-y-6 sm:p-8">
                    <h1
                        class="text-xl font-semibold text-center leading-tight tracking-tight text-gray-900 mb-5 md:text-2xl">
                        Login
                    </h1>

                    <form id="loginForm" action="<?php echo BASEURL ?>/sign-in/action" method="POST" class="space-y-4 md:space-y-6">
                        <div>
                            <label
                                for="email"
                                class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                                placeholder="name@company.com"
                                required />
                        </div>

                        <div class="relative">
                            <label
                                for="password"
                                class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                                required />
                        </div>

                        <button
                            type="submit"
                            class="w-full text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>