<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sign In Touchstar</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body
    x-data="{ page: 'comingSoon', loaded: true, darkMode: false, stickyMenu: false, sidebarToggle: false, scrollTop: false }"
    x-init="
      darkMode = JSON.parse(localStorage.getItem('darkMode'));
      $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))
    "
    :class="{ 'dark bg-gray-900': darkMode }"
  >
    <include src="./partials/preloader.html"></include>

    <div class="relative p-6 bg-white z-1 dark:bg-gray-900 sm:p-0">
      <div class="relative flex flex-col justify-center w-full h-screen dark:bg-gray-900 sm:p-0 lg:flex-row">
        
        <!-- Form Section -->
        <div class="flex flex-col flex-1 w-full lg:w-1/2">
          

          <div class="flex flex-col justify-center flex-1 w-full max-w-md mx-auto">
            <div class="mb-5 sm:mb-8">
              <h1 class="mb-2 font-semibold text-gray-800 text-xl sm:text-2xl dark:text-white/90">Sign In</h1>
              <p class="text-sm text-gray-500 dark:text-gray-400">Enter your email and password to sign in!</p>
            </div>

            <!-- Social Buttons -->
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-5 mb-6">
              <!-- Google Button -->
              <button class="inline-flex items-center justify-center gap-3 py-3 text-sm font-normal text-gray-700 bg-gray-100 rounded-lg px-7 hover:bg-gray-200 hover:text-gray-800 dark:bg-white/5 dark:text-white/90 dark:hover:bg-white/10">
                <!-- Google SVG Icon -->
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"> ... </svg>
                Sign in with Google
              </button>

              <!-- X Button -->
              <button class="inline-flex items-center justify-center gap-3 py-3 text-sm font-normal text-gray-700 bg-gray-100 rounded-lg px-7 hover:bg-gray-200 hover:text-gray-800 dark:bg-white/5 dark:text-white/90 dark:hover:bg-white/10">
                <!-- X SVG Icon -->
                <svg width="20" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"> ... </svg>
                Sign in with X
              </button>
            </div>

            <!-- Divider -->
            <div class="relative py-3 sm:py-5">
              <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200 dark:border-gray-800"></div>
              </div>
              <div class="relative flex justify-center text-sm">
                <span class="px-5 py-2 text-gray-400 bg-white dark:bg-gray-900">Or</span>
              </div>
            </div>

            <!-- Sign In Form -->
            <form>
              <div class="space-y-5">
                <!-- Email -->
                <div>
                  <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-400">
                    Email <span class="text-error-500">*</span>
                  </label>
                  <input
                    type="email"
                    name="email"
                    placeholder="info@gmail.com"
                    class="w-full h-11 px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 bg-transparent border border-gray-300 rounded-lg shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                  />
                </div>

                <!-- Password -->
                <div>
                  <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-400">
                    Password <span class="text-error-500">*</span>
                  </label>
                  <div x-data="{ showPassword: false }" class="relative">
                    <input
                      :type="showPassword ? 'text' : 'password'"
                      placeholder="Enter your password"
                      class="w-full h-11 py-2.5 pl-4 pr-11 text-sm text-gray-800 placeholder:text-gray-400 bg-transparent border border-gray-300 rounded-lg shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                    />
                    <span @click="showPassword = !showPassword" class="absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-gray-500 dark:text-gray-400">
                      <!-- Eye Icons -->
                      <svg x-show="!showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"> ... </svg>
                      <svg x-show="showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"> ... </svg>
                    </span>
                  </div>
                </div>

                <!-- Remember Me + Forgot -->
                <div class="flex items-center justify-between">
                  <div x-data="{ checkboxToggle: false }">
                    <label for="checkboxLabelOne" class="flex items-center text-sm font-normal text-gray-700 cursor-pointer dark:text-gray-400">
                      <div class="relative">
                        <input type="checkbox" id="checkboxLabelOne" class="sr-only" @change="checkboxToggle = !checkboxToggle" />
                        <div :class="checkboxToggle ? 'border-brand-500 bg-brand-500' : 'bg-transparent border-gray-300 dark:border-gray-700'" class="mr-3 flex h-5 w-5 items-center justify-center border rounded-md">
                          <span :class="checkboxToggle ? '' : 'opacity-0'">
                            <svg width="14" height="14" fill="none"> ... </svg>
                          </span>
                        </div>
                      </div>
                      Keep me logged in
                    </label>
                  </div>
                  <a href="/reset-password.html" class="text-sm text-brand-500 hover:text-brand-600 dark:text-brand-400">Forgot password?</a>
                </div>

                <!-- Sign In Button -->
                <button class="w-full px-4 py-3 text-sm font-medium text-white bg-brand-500 rounded-lg shadow-theme-xs hover:bg-brand-600">
                  Sign In
                </button>
              </div>
            </form>

            <!-- Sign Up Link -->
            <div class="mt-5 text-center sm:text-left">
              <p class="text-sm font-normal text-gray-700 dark:text-gray-400">
                Don't have an account?
                <a href="/signup.html" class="text-brand-500 hover:text-brand-600 dark:text-brand-400">Sign Up</a>
              </p>
            </div>
          </div>
        </div>

        <!-- Right Side Branding -->
        <div class="relative items-center hidden w-full h-full bg-brand-950 dark:bg-white/5 lg:grid lg:w-1/2">
          <div class="flex items-center justify-center">
            <include src="./partials/common-grid-shape.html"></include>
            <div class="flex flex-col items-center max-w-xs">
              <a href="index.html" class="mb-4 block">
                <img src="./images/logo/auth-logo.svg" alt="Logo" />
              </a>
              <p class="text-center text-gray-400 dark:text-white/60">
                Free and Open-Source Tailwind CSS Admin Dashboard Template
              </p>
            </div>
          </div>
        </div>

        <!-- Dark Mode Toggle -->
        <div class="fixed bottom-6 right-6 z-50 hidden sm:block">
          <button @click.prevent="darkMode = !darkMode" class="inline-flex items-center justify-center w-14 h-14 text-white bg-brand-500 rounded-full hover:bg-brand-600">
            <svg class="hidden fill-current dark:block" width="20" height="20"> ... </svg>
            <svg class="fill-current dark:hidden" width="20" height="20"> ... </svg>
          </button>
        </div>

      </div>
    </div>
  </body>
</html>
