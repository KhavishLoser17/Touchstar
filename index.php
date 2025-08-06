<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>eCommerce Dashboard | TailAdmin</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Sidebar Toggle Styles */
        .sidebar {
            transition: width 0.3s ease-in-out, transform 0.3s ease-in-out;
            z-index: 9999;
        }

        /* Desktop collapsed state */
        .sidebar.sidebar-hidden {
            width: 80px !important;
        }

        .sidebar.sidebar-hidden .menu-item-text,
        .sidebar.sidebar-hidden .menu-group-title,
        .sidebar.sidebar-hidden .logo img {
            opacity: 0;
            transition: opacity 0.2s ease-in-out;
        }

        /* Keep icons visible when collapsed */
        .sidebar.sidebar-hidden .menu-item-icon {
            display: block;
        }

        /* Mobile styles */
        @media (max-width: 1023px) {
            .sidebar {
                position: fixed;
                transform: translateX(-100%);
                z-index: 9999;
            }
            
            .sidebar:not(.sidebar-hidden) {
                transform: translateX(0);
            }
            
            /* Content area adjustments for mobile */
            .content-area {
                margin-left: 0 !important;
                width: 100%;
            }
        }

        /* Desktop styles */
        @media (min-width: 1024px) {
            .sidebar {
                position: fixed;
                transform: translateX(0);
            }
            
            /* Content area adjustments for desktop */
            .content-area {
                margin-left: 290px;
                transition: margin-left 0.3s ease-in-out;
            }
            
            .sidebar.sidebar-hidden ~ .content-area {
                margin-left: 80px;
            }
        }

        /* Overlay for mobile */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            transition: opacity 0.3s ease-in-out;
        }

        .overlay.hidden {
            display: none;
        }

        /* Menu item adjustments for collapsed state */
        .sidebar.sidebar-hidden .menu-item {
            justify-content: center;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .sidebar.sidebar-hidden .sidebar-header {
            justify-content: center;
        }

        .sidebar.sidebar-hidden .sidebar-header .logo {
            width: 40px;
            height: 40px;
            overflow: hidden;
        }

        /* Smooth transitions for menu items */
        .menu-item {
            transition: all 0.2s ease-in-out;
        }

        .menu-item:hover {
            background-color: rgba(238, 240, 245, 0.94);
            transform: translateX(2px);
        }

        /* Dark mode adjustments */
        .dark .sidebar {
            background-color: #1f2937;
            border-color: #4b5563;
        }

        .dark .overlay {
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Button hover effects */
        #sidebar-toggle {
            transition: all 0.2s ease-in-out;
        }

        #sidebar-toggle:hover {
            background-color: rgba(241, 241, 241, 0.1);
            border-color: rgba(59, 130, 246, 0.3);
        }

        /* Rotate arrow for dropdown */
        .rotate-180 {
            transform: rotate(180deg);
        }

        /* Menu item styles */
        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: white;
            text-decoration: none;
        }

        .menu-item:hover {
            color: #1f2937;
            background-color: #f3f4f6;
        }

        .dark .menu-item {
            color: #9ca3af;
        }

        .dark .menu-item:hover {
            color: #f3f4f6;
            background-color: #374151;
        }

        .menu-item-icon {
            margin-right: 0.75rem;
            width: 1.5rem;
            height: 1.5rem;
            fill: currentColor;
        }

        .menu-item-text {
            transition: opacity 0.2s ease-in-out;
        }

        /* Profile dropdown */
        #profile-dropdown {
            transition: all 0.3s ease;
        }

        /* Custom scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-white-500 dark:bg-gray-900">
    <!-- Preloader -->
    <div id="preloader" class="fixed inset-0 z-50 flex items-center justify-center bg-white dark:bg-gray-900">
        <div class="w-16 h-16 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Page Wrapper -->
    <div class="flex h-screen overflow-hidden">
        <!-- Include Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Overlay for mobile -->
        <div class="overlay hidden lg:hidden"></div>

        <!-- Content Area -->
        <div class="content-area relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
            <!-- Include Header -->
            <?php include 'includes/header.php'; ?>

            <!-- Main Content -->
            <main class="flex-1">
                <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">
                    <!-- Dashboard Content -->
                    <div class="mb-6">
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Welcome to your dashboard</p>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5 mb-6">
                        <!-- Card 1 -->
                        <div class="rounded-sm border border-gray-200 bg-white px-7.5 py-6 shadow-default dark:border-gray-700 dark:bg-gray-800">
                            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/20">
                                <svg class="fill-blue-600 dark:fill-blue-400" width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 0.25C5.06 0.25 0.25 5.06 0.25 11C0.25 16.94 5.06 21.75 11 21.75C16.94 21.75 21.75 16.94 21.75 11C21.75 5.06 16.94 0.25 11 0.25ZM11 19.75C6.17 19.75 2.25 15.83 2.25 11C2.25 6.17 6.17 2.25 11 2.25C15.83 2.25 19.75 6.17 19.75 11C19.75 15.83 15.83 19.75 11 19.75Z" fill=""/>
                                </svg>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <div>
                                    <h4 class="text-title-md font-bold text-gray-900 dark:text-white">$3,456</h4>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</span>
                                </div>
                                <span class="flex items-center gap-1 text-sm font-medium text-green-600 dark:text-green-400">
                                    0.43%
                                    <svg class="fill-current" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="rounded-sm border border-gray-200 bg-white px-7.5 py-6 shadow-default dark:border-gray-700 dark:bg-gray-800">
                            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/20">
                                <svg class="fill-green-600 dark:fill-green-400" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.1063 18.0469L19.3875 3.23126C19.2157 1.71876 17.9438 0.584381 16.3969 0.584381H5.56878C4.05628 0.584381 2.78441 1.71876 2.57816 3.23126L0.859406 18.0469C0.756281 18.9063 1.03128 19.7313 1.61566 20.3844C2.20003 21.0375 2.99066 21.3813 3.85003 21.3813H18.1157C18.975 21.3813 19.7657 21.0031 20.35 20.3844C20.9344 19.7656 21.2094 18.9063 21.1063 18.0469Z" fill=""/>
                                </svg>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <div>
                                    <h4 class="text-title-md font-bold text-gray-900 dark:text-white">$45,2K</h4>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Profit</span>
                                </div>
                                <span class="flex items-center gap-1 text-sm font-medium text-green-600 dark:text-green-400">
                                    4.35%
                                    <svg class="fill-current" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="rounded-sm border border-gray-200 bg-white px-7.5 py-6 shadow-default dark:border-gray-700 dark:bg-gray-800">
                            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900/20">
                                <svg class="fill-yellow-600 dark:fill-yellow-400" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.7531 0.171875H10.2469C9.64062 0.171875 9.10625 0.65625 9.07187 1.26562L8.96875 2.64062C8.3125 2.84375 7.70312 3.125 7.14375 3.4375L6.07812 2.60937C5.59375 2.23437 4.89375 2.30625 4.48437 2.71562L3.46875 3.73125C3.05937 4.14062 2.98437 4.84062 3.35937 5.325L4.1875 6.39062C3.875 6.95 3.59375 7.55937 3.39062 8.21562L2.01562 8.31875C1.40625 8.35312 0.921875 8.8875 0.921875 9.49375V11C0.921875 11.6062 1.40625 12.1406 2.01562 12.175L3.39062 12.2781C3.59375 12.9344 3.875 13.5437 4.1875 14.1031L3.35937 15.1687C2.98437 15.6531 3.05937 16.3531 3.46875 16.7625L4.48437 17.7781C4.89375 18.1875 5.59375 18.2625 6.07812 17.8875L7.14375 17.0594C7.70312 17.3719 8.3125 17.6531 8.96875 17.8562L9.07187 19.2312C9.10625 19.8406 9.64062 20.325 10.2469 20.325H11.7531C12.3594 20.325 12.8937 19.8406 12.9281 19.2312L13.0312 17.8562C13.6875 17.6531 14.2969 17.3719 14.8562 17.0594L15.9219 17.8875C16.4062 18.2625 17.1062 18.1875 17.5156 17.7781L18.5312 16.7625C18.9406 16.3531 19.0156 15.6531 18.6406 15.1687L17.8125 14.1031C18.125 13.5437 18.4062 12.9344 18.6094 12.2781L19.9844 12.175C20.5937 12.1406 21.0781 11.6062 21.0781 11V9.49375C21.0781 8.8875 20.5937 8.35312 19.9844 8.31875L18.6094 8.21562C18.4062 7.55937 18.125 6.95 17.8125 6.39062L18.6406 5.325C19.0156 4.84062 18.9406 4.14062 18.5312 3.73125L17.5156 2.71562C17.1062 2.30625 16.4062 2.23437 15.9219 2.60937L14.8562 3.4375C14.2969 3.125 13.6875 2.84375 13.0312 2.64062L12.9281 1.26562C12.8937 0.65625 12.3594 0.171875 11.7531 0.171875ZM11 6.9375C13.3125 6.9375 15.1875 8.8125 15.1875 11.125C15.1875 13.4375 13.3125 15.3125 11 15.3125C8.6875 15.3125 6.8125 13.4375 6.8125 11.125C6.8125 8.8125 8.6875 6.9375 11 6.9375Z" fill=""/>
                                </svg>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <div>
                                    <h4 class="text-title-md font-bold text-gray-900 dark:text-white">2.450</h4>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Product</span>
                                </div>
                                <span class="flex items-center gap-1 text-sm font-medium text-green-600 dark:text-green-400">
                                    2.59%
                                    <svg class="fill-current" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.35716 2.47737L0.908974 5.82987L5.0443e-07 4.94612L5 0.0848689L10 4.94612L9.09103 5.82987L5.64284 2.47737L5.64284 10.0849L4.35716 10.0849L4.35716 2.47737Z" fill=""/>
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="rounded-sm border border-gray-200 bg-white px-7.5 py-6 shadow-default dark:border-gray-700 dark:bg-gray-800">
                            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/20">
                                <svg class="fill-red-600 dark:fill-red-400" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 1.25C8.27 1.25 6.06 3.46 6.06 6.19V8.25H4.5C3.67 8.25 3 8.92 3 9.75V18.75C3 19.58 3.67 20.25 4.5 20.25H17.5C18.33 20.25 19 19.58 19 18.75V9.75C19 8.92 18.33 8.25 17.5 8.25H15.94V6.19C15.94 3.46 13.73 1.25 11 1.25ZM8.06 6.19C8.06 4.565 9.375 3.25 11 3.25C12.625 3.25 13.94 4.565 13.94 6.19V8.25H8.06V6.19Z" fill=""/>
                                </svg>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <div>
                                    <h4 class="text-title-md font-bold text-gray-900 dark:text-white">3.456</h4>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Users</span>
                                </div>
                                <span class="flex items-center gap-1 text-sm font-medium text-red-600 dark:text-red-400">
                                    -0.95%
                                    <svg class="fill-current" width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.64284 8.69237L9.09102 5.33987L10 6.22362L5 11.0849L0 6.22362L0.908973 5.33987L4.35716 8.69237V1.08487L5.64284 1.08487V8.69237Z" fill=""/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Main Grid -->
                    <div class="grid grid-cols-12 gap-4 md:gap-6 2xl:gap-7.5">
                        <!-- Chart Section -->
                        <div class="col-span-12 xl:col-span-8">
                            <div class="rounded-sm border border-gray-200 bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-gray-700 dark:bg-gray-800 sm:px-7.5 xl:pb-1">
                                <div class="mb-3 justify-between gap-4 sm:flex">
                                    <div>
                                        <h5 class="text-xl font-semibold text-gray-900 dark:text-white">Analytics Overview</h5>
                                    </div>
                                </div>
                                <div>
                                    <div class="h-[310px] flex items-center justify-center bg-gray-50 dark:bg-gray-900 rounded">
                                        <p class="text-gray-500 dark:text-gray-400">Chart Placeholder</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="col-span-12 xl:col-span-4">
                            <div class="rounded-sm border border-gray-200 bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-gray-700 dark:bg-gray-800 sm:px-7.5 xl:pb-1">
                                <h4 class="mb-6 text-xl font-semibold text-gray-900 dark:text-white">Recent Activity</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/20">
                                            <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">JD</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">John Doe</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Made a purchase</p>
                                        </div>
                                        <span class="text-xs text-gray-400">2 min</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/20">
                                            <span class="text-sm font-semibold text-green-600 dark:text-green-400">AS</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">Alice Smith</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Updated profile</p>
                                        </div>
                                        <span class="text-xs text-gray-400">5 min</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900/20">
                                            <span class="text-sm font-semibold text-yellow-600 dark:text-yellow-400">BJ</span>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">Bob Johnson</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Left a review</p>
                                        </div>
                                        <span class="text-xs text-gray-400">10 min</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Enhanced sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Hide preloader
            const preloader = document.getElementById('preloader');
            if (preloader) {
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }

            // Get sidebar and content elements
            const sidebar = document.querySelector('.sidebar');
            const contentArea = document.querySelector('.content-area');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mobileMenuIcon = document.getElementById('mobile-menu-icon');
            const mobileCloseIcon = document.getElementById('mobile-close-icon');
            const overlay = document.querySelector('.overlay');

            // State management
            let sidebarVisible = true;
            let isMobile = window.innerWidth < 1024; // lg breakpoint

            // Check if sidebar should be hidden on mobile by default
            function checkScreenSize() {
                isMobile = window.innerWidth < 1024;
                
                if (isMobile) {
                    // On mobile, sidebar is hidden by default
                    if (!sidebar.classList.contains('sidebar-hidden')) {
                        hideSidebar();
                    }
                    sidebarVisible = false;
                } else {
                    // On desktop, sidebar is visible by default
                    if (sidebar.classList.contains('sidebar-hidden')) {
                        showSidebar();
                    }
                    sidebarVisible = true;
                    if (overlay) overlay.classList.add('hidden');
                }
            }

            // Function to hide sidebar
            function hideSidebar() {
                if (sidebar) {
                    sidebar.classList.add('sidebar-hidden');
                    
                    if (isMobile) {
                        // Mobile: slide out to left
                        sidebar.style.transform = 'translateX(-100%)';
                    } else {
                        // Desktop: collapse to icon only
                        sidebar.style.width = '80px';
                        
                        // Hide text elements
                        const textElements = sidebar.querySelectorAll('.menu-item-text, .menu-group-title, .logo img');
                        textElements.forEach(el => {
                            el.style.opacity = '0';
                        });
                    }
                }
                
                // Update button icons
                if (mobileMenuIcon) mobileMenuIcon.classList.remove('hidden');
                if (mobileCloseIcon) mobileCloseIcon.classList.add('hidden');
                
                // Hide overlay
                if (overlay) {
                    overlay.classList.add('hidden');
                }
                
                sidebarVisible = false;
            }

            // Function to show sidebar
            function showSidebar() {
                if (sidebar) {
                    sidebar.classList.remove('sidebar-hidden');
                    
                    if (isMobile) {
                        // Mobile: slide in from left
                        sidebar.style.transform = 'translateX(0)';
                        // Show overlay on mobile
                        if (overlay) overlay.classList.remove('hidden');
                    } else {
                        // Desktop: expand to full width
                        sidebar.style.width = '290px';
                        
                        // Show text elements with delay
                        setTimeout(() => {
                            const textElements = sidebar.querySelectorAll('.menu-item-text, .menu-group-title, .logo img');
                            textElements.forEach(el => {
                                el.style.opacity = '1';
                            });
                        }, 150);
                    }
                }
                
                // Update button icons
                if (mobileMenuIcon) mobileMenuIcon.classList.add('hidden');
                if (mobileCloseIcon) mobileCloseIcon.classList.remove('hidden');
                
                sidebarVisible = true;
            }

            // Toggle sidebar function
            function toggleSidebar() {
                if (sidebarVisible) {
                    hideSidebar();
                } else {
                    showSidebar();
                }
            }

            // Sidebar toggle button event
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleSidebar();
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (isMobile && sidebarVisible && sidebar && !sidebar.contains(e.target) && e.target !== sidebarToggle && !sidebarToggle.contains(e.target)) {
                    hideSidebar();
                }
            });

            // Handle overlay click
            if (overlay) {
                overlay.addEventListener('click', () => {
                    if (isMobile && sidebarVisible) {
                        hideSidebar();
                    }
                });
            }

            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    checkScreenSize();
                }, 250);
            });

            // Handle escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && isMobile && sidebarVisible) {
                    hideSidebar();
                }
            });

            // Initialize on page load
            checkScreenSize();

            // Auto-hide sidebar on mobile after navigation (optional)
            const menuLinks = sidebar?.querySelectorAll('.menu-item');
            menuLinks?.forEach(link => {
                link.addEventListener('click', () => {
                    if (isMobile && sidebarVisible) {
                        // Small delay to allow navigation to start
                        setTimeout(() => {
                            hideSidebar();
                        }, 100);
                    }
                });
            });

            // Dark Mode Toggle
            const darkModeToggle = document.getElementById('dark-mode-toggle');
            const lightIcon = document.getElementById('light-icon');
            const darkIcon = document.getElementById('dark-icon');

            // Check for saved dark mode preference or use system preference
            if (localStorage.getItem('darkMode') === 'true' || 
                (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                if (lightIcon) lightIcon.classList.add('hidden');
                if (darkIcon) darkIcon.classList.remove('hidden');
            } else {
                document.documentElement.classList.remove('dark');
                if (lightIcon) lightIcon.classList.remove('hidden');
                if (darkIcon) darkIcon.classList.add('hidden');
            }

            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    const isDark = document.documentElement.classList.contains('dark');
                    localStorage.setItem('darkMode', isDark);
                    
                    if (isDark) {
                        if (lightIcon) lightIcon.classList.add('hidden');
                        if (darkIcon) darkIcon.classList.remove('hidden');
                    } else {
                        if (lightIcon) lightIcon.classList.remove('hidden');
                        if (darkIcon) darkIcon.classList.add('hidden');
                    }
                });
            }

            // Profile Dropdown
            const profileBtn = document.getElementById('profile-btn');
            const profileDropdown = document.getElementById('profile-dropdown');
            const profileArrow = document.getElementById('profile-arrow');

            if (profileBtn && profileDropdown) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('hidden');
                    if (profileArrow) profileArrow.classList.toggle('rotate-180');
                });

                document.addEventListener('click', (e) => {
                    if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.add('hidden');
                        if (profileArrow) profileArrow.classList.remove('rotate-180');
                    }
                });
            }

            // Notification Button
            const notificationBtn = document.getElementById('notification-btn');
            const notificationDot = document.getElementById('notification-dot');

            if (notificationBtn && notificationDot) {
                notificationBtn.addEventListener('click', () => {
                    notificationDot.classList.add('hidden');
                });
            }

            // Sign Out Button
            const signoutBtn = document.getElementById('signout-btn');
            if (signoutBtn) {
                signoutBtn.addEventListener('click', () => {
                    if (confirm('Are you sure you want to sign out?')) {
                        // window.location.href = 'logout.php';
                        console.log('Sign out clicked');
                    }
                });
            }

            // Search functionality
            const searchInput = document.getElementById('search-input');
            
            if (searchInput) {
                searchInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        performSearch(searchInput.value);
                    }
                });
                
                document.addEventListener('keydown', (e) => {
                    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                        e.preventDefault();
                        searchInput.focus();
                    }
                });
            }

            function performSearch(query) {
                if (query.trim()) {
                    console.log('Searching for:', query);
                    // window.location.href = `search.php?q=${encodeURIComponent(query)}`;
                }
            }
        });
    </script>
</body>
</html>