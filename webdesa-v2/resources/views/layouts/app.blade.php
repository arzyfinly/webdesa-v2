<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title data-setting="app_name" data-rightJoin=" Pro | Responsive Bootstrap 5 Admin Dashboard Template">Hope UI Pro |
        Responsive Bootstrap 5 Admin Dashboard Template</title>
    <meta name="description"
        content="Hope UI Pro is a revolutionary Bootstrap Admin Dashboard Template and UI Components Library. The Admin Dashboard Template and UI Component features 8 modules.">
    <meta name="keywords"
        content="premium, admin, dashboard, template, bootstrap 5, clean ui, hope ui, admin dashboard,responsive dashboard, optimized dashboard,">
    <meta name="author" content="Iqonic Design">
    <meta name="DC.title" content="Hope UI Pro | Responsive Bootstrap 5 Admin Dashboard Template">

    <!-- Google Font Api KEY-->
    <meta name="google_font_api" content="AIzaSyBG58yNdAjc20_8jAvLNSVi9E4Xhwjau_k">
    <!-- Config Options -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" href="https://templates.iqonic.design/hope-ui/pro/html/assets/images/favicon.ico" />

    <!-- Library / Plugin Css Build -->


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4D1H8GTEHY"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-4D1H8GTEHY');
        gtag('config', 'UA-148892048-7');
    </script>

    <!-- Hope Ui Design System Css -->
    <link rel="stylesheet" href="{{ asset('admin/css/core/libs.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Flatpickr css -->
    <link rel="stylesheet" href="{{ asset('admin/vendor/flatpickr/dist/flatpickr.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/vendor/sheperd/dist/css/sheperd.css') }}">

    <link rel="stylesheet" href="{{ asset('admin/css/hope-ui.min28b5.css?v=2.0.0') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/pro.min28b5.css?v=2.0.0') }}" />

    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('admin/css/custom.min28b5.css?v=2.0.0') }}" />

    <!-- Dark Css -->
    <link rel="stylesheet" href="{{ asset('admin/css/dark.min28b5.css?v=2.0.0') }}" />

    <!-- Customizer Css -->
    <link rel="stylesheet" href="{{ asset('admin/css/customizer.min28b5.css?v=2.0.0') }}" />

    <!-- RTL Css -->
    <link rel="stylesheet" href="{{ asset('admin/css/rtl.min28b5.css?v=2.0.0') }}" />

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&amp;display=swap" rel="stylesheet">

    @push('styles')
</head>

<body class="  ">
    <!-- loader Start -->
    <div id="loading">
        <div class="loader simple-loader">
            <div class="loader-body">
                <img src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/loader.webp" alt="loader"
                    class="light-loader img-fluid w-25" width="200" height="200">
            </div>
        </div>
    </div>
    <!-- loader END -->
    @include('layouts.partials.sidebar')
    <main class="main-content">
        <div class="position-relative ">
            <!--Nav Start-->
            @include('layouts.nav')
            <!--Nav End-->
        </div>
        <div class="content-inner container-fluid pb-0" id="page_layout">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 gap-3">
                <div class="d-flex flex-column">
                    <h3>{{ $pageName }}</h3>
                    <p class="text-primary mb-0">{{ $smallPageName }}</p>
                </div>
            </div>
            @yield('content')
        </div>
        <!-- Footer Section Start -->
        @include('layouts.footer')
        <!-- Footer Section End -->
    </main>
    <!-- Live Customizer start -->
    <!-- Setting offcanvas start here -->
    @include('layouts.setting')
    <!-- Settings sidebar end here -->

    <a class="btn btn-fixed-end btn-warning btn-icon btn-setting" id="settingbutton" data-bs-toggle="offcanvas"
        data-bs-target="#live-customizer" role="button" aria-controls="live-customizer">
        <svg class="icon-24 animated-rotate" width="24" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M20.8064 7.62361L20.184 6.54352C19.6574 5.6296 18.4905 5.31432 17.5753 5.83872V5.83872C17.1397 6.09534 16.6198 6.16815 16.1305 6.04109C15.6411 5.91402 15.2224 5.59752 14.9666 5.16137C14.8021 4.88415 14.7137 4.56839 14.7103 4.24604V4.24604C14.7251 3.72922 14.5302 3.2284 14.1698 2.85767C13.8094 2.48694 13.3143 2.27786 12.7973 2.27808H11.5433C11.0367 2.27807 10.5511 2.47991 10.1938 2.83895C9.83644 3.19798 9.63693 3.68459 9.63937 4.19112V4.19112C9.62435 5.23693 8.77224 6.07681 7.72632 6.0767C7.40397 6.07336 7.08821 5.98494 6.81099 5.82041V5.82041C5.89582 5.29601 4.72887 5.61129 4.20229 6.52522L3.5341 7.62361C3.00817 8.53639 3.31916 9.70261 4.22975 10.2323V10.2323C4.82166 10.574 5.18629 11.2056 5.18629 11.8891C5.18629 12.5725 4.82166 13.2041 4.22975 13.5458V13.5458C3.32031 14.0719 3.00898 15.2353 3.5341 16.1454V16.1454L4.16568 17.2346C4.4124 17.6798 4.82636 18.0083 5.31595 18.1474C5.80554 18.2866 6.3304 18.2249 6.77438 17.976V17.976C7.21084 17.7213 7.73094 17.6516 8.2191 17.7822C8.70725 17.9128 9.12299 18.233 9.37392 18.6717C9.53845 18.9489 9.62686 19.2646 9.63021 19.587V19.587C9.63021 20.6435 10.4867 21.5 11.5433 21.5H12.7973C13.8502 21.5001 14.7053 20.6491 14.7103 19.5962V19.5962C14.7079 19.088 14.9086 18.6 15.2679 18.2407C15.6272 17.8814 16.1152 17.6807 16.6233 17.6831C16.9449 17.6917 17.2594 17.7798 17.5387 17.9394V17.9394C18.4515 18.4653 19.6177 18.1544 20.1474 17.2438V17.2438L20.8064 16.1454C21.0615 15.7075 21.1315 15.186 21.001 14.6964C20.8704 14.2067 20.55 13.7894 20.1108 13.5367V13.5367C19.6715 13.284 19.3511 12.8666 19.2206 12.3769C19.09 11.8873 19.16 11.3658 19.4151 10.928C19.581 10.6383 19.8211 10.3982 20.1108 10.2323V10.2323C21.0159 9.70289 21.3262 8.54349 20.8064 7.63277V7.63277V7.62361Z"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <circle cx="12.1747" cy="11.8891" r="2.63616" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round"></circle>
        </svg>
    </a>

    <!-- Live Customizer end -->
    <!-- Wrapper End-->
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="#" autocomplete="off">
                        <h3 class="text-center">Sign In</h3>
                        <p class="text-center">Sign in to stay connected</p>
                        <div class="form-group">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control mb-0" placeholder="Enter email"
                                autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control mb-0" placeholder="Enter password"
                                autocomplete="off">
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="form-check d-inline-block mt-2 pt-1">
                                <input type="checkbox" class="form-check-input" id="customCheck11">
                                <label class="form-check-label" for="customCheck11">Remember Me</label>
                            </div>
                            <a href="#">Forget password</a>
                        </div>
                        <div class="text-center pb-3">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Sign in</button>
                        </div>
                        <p class="text-center">Or sign in with other accounts?</p>
                        <div class="d-flex justify-content-center">
                            <ul class="list-group list-group-horizontal list-group-flush">
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/fb.svg"
                                            alt="fb" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/gm.svg"
                                            alt="gm" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/im.svg"
                                            alt="im" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/li.svg"
                                            alt="li" loading="lazy"></a>
                                </li>
                            </ul>
                        </div>
                        <p class="text-center">Don't have account?<a href="#"> Click here to sign up.</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="staticBackdrop1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdrop1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="#">
                        <h3 class="text-center">Sign Up</h3>
                        <p class="text-center">Create your Hope UI account</p>
                        <div class="d-flex justify-content-between">
                            <div class="form-group me-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control mb-0" placeholder="Enter First Name"
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control mb-0" placeholder="Enter Last Name"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="form-group me-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control mb-0" placeholder="Enter Email"
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone No.</label>
                                <input type="tel" class="form-control mb-0" placeholder="Enter Phone Number"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="form-group me-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control mb-0" placeholder="Enter Password"
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control mb-0" placeholder="Enter Confirm Password"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="text-center pb-3">
                            <input type="checkbox" class="form-check-input" id="customCheck112">
                            <label class="form-check-label" for="customCheck112">I agree with the terms of use</label>
                        </div>
                        <div class="text-center pb-3">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Sign in</button>
                        </div>
                        <p class="text-center">Or sign in with other accounts?</p>
                        <div class="d-flex justify-content-center">
                            <ul class="list-group list-group-horizontal list-group-flush">
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/fb.svg"
                                            alt="fb" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/gm.svg"
                                            alt="gm" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/im.svg"
                                            alt="im" loading="lazy"></a>
                                </li>
                                <li class="list-group-item border-0 pb-0">
                                    <a href="#"><img
                                            src="https://templates.iqonic.design/hope-ui/pro/html/assets/images/brands/li.svg"
                                            alt="li" loading="lazy"></a>
                                </li>
                            </ul>
                        </div>
                        <p class="text-center">Already have an Account<a href="#">Sign in</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Library Bundle Script -->
    <script src="admin/js/core/libs.min.js"></script>
    <!-- Plugin Scripts -->
    <!-- Tour plugin Start -->
    <script src="admin/vendor/sheperd/dist/js/sheperd.min.js"></script>
    <script src="admin/js/plugins/tour.js" defer></script>


    <!-- Flatpickr Script -->
    <script src="admin/vendor/flatpickr/dist/flatpickr.min.js"></script>
    <script src="admin/js/plugins/flatpickr.js" defer></script>



    <!-- Slider-tab Script -->
    <script src="admin/js/plugins/slider-tabs.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Select2 Script -->
    <script src="admin/js/plugins/select2.js" defer></script>







    <!-- Lodash Utility -->
    <script src="{{ asset('admin/vendor/lodash/lodash.min.js') }}"></script>
    <!-- Utilities Functions -->
    <script src="{{ asset('admin/js/iqonic-script/utility.min.js') }}"></script>
    <!-- Settings Script -->
    <script src="{{ asset('admin/js/iqonic-script/setting.min.js') }}"></script>
    <!-- Settings Init Script -->
    <script src="{{ asset('admin/js/setting-init.js') }}"></script>
    <!-- External Library Bundle Script -->
    <script src="{{ asset('admin/js/core/external.min.js') }}"></script>
    <!-- Widgetchart Script -->
    <script src="{{ asset('admin/js/charts/widgetcharts28b5.js?v=2.0.0') }}" defer></script>
    <!-- Dashboard Script -->
    <script src="{{ asset('admin/js/charts/dashboard28b5.js?v=2.0.0') }}" defer></script>
    <!-- Hopeui Script -->
    <script src="{{ asset('admin/js/hope-ui28b5.js?v=2.0.0') }}" defer></script>
    <script src="{{ asset('admin/js/hope-uipro28b5.js?v=2.0.0') }}" defer></script>
    <script src="{{ asset('admin/js/sidebar28b5.js?v=2.0.0') }}" defer></script>

    {{-- <script>
        $(document).ready(function() {
            $.get('/sidebar-menu', function(menus) {
                let html = '';
                menus.forEach(menu => {
                    if (menu.children.length > 0) {
                        html += `
                            <li class="nav-item">
                                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#collapse-${menu.title.replace(/\s+/g, '')}" role="button" aria-expanded="false">
                                    ${menu.icon ?? ''}<span>${menu.title}</span>
                                </a>
                                <div class="collapse" id="collapse-${menu.title.replace(/\s+/g, '')}">
                                    <ul class="nav flex-column ms-3">
                                        ${menu.children.map(child => `
                                                <li class="nav-item">
                                                    <a class="nav-link" href="${route(child.route)}">
                                                        ${child.icon ?? ''}<span>${child.title}</span>
                                                    </a>
                                                </li>
                                            `).join('')}
                                    </ul>
                                </div>
                            </li>
                        `;
                    } else {
                        html += `
                            <li class="nav-item">
                                <a class="nav-link" href="${route(menu.route)}">
                                    ${menu.icon ?? ''}<span>${menu.title}</span>
                                </a>
                            </li>
                        `;
                    }
                });

                $('#sidebar-menu').html(html);
            });
        });

        // Helper route resolver
        function route(name) {
            return window.routes?.[name] ?? '#';
        }
    </script> --}}

    <script>
        // function reloadSidebar() {
        //     fetch('{{ route('sidebar.partial') }}')
        //         .then(response => response.text())
        //         .then(html => {
        //             const sidebar = document.getElementById('first-tour');
        //             if (sidebar) {
        //                 sidebar.innerHTML = html;

        //                 const path = window.location.pathname;

        //                 // Reset semua state
        //                 document.querySelectorAll('#first-tour .nav-link').forEach(link => {
        //                     link.classList.remove('active');
        //                 });
        //                 document.querySelectorAll('#first-tour .collapse').forEach(drop => {
        //                     drop.classList.remove('show');
        //                 });

        //                 // Highlight yang aktif
        //                 document.querySelectorAll('#first-tour .nav-link').forEach(link => {
        //                     const url = link.getAttribute('href');
        //                     if (url && path.startsWith(new URL(url, window.location.origin).pathname)) {
        //                         link.classList.add('active');

        //                         // Cek jika link ini ada di dalam dropdown
        //                         const collapseElement = link.closest('.collapse');
        //                         if (collapseElement) {
        //                             collapseElement.classList.add('show');

        //                             // Juga aktifkan link parent-nya jika ada
        //                             const parentToggle = document.querySelector(
        //                                 `[href="#${collapseElement.id}"]`);
        //                             if (parentToggle) {
        //                                 parentToggle.classList.add('active');
        //                             }
        //                         }
        //                     }
        //                 });
        //             }
        //         })
        //         .catch(error => {
        //             console.error('Gagal memuat ulang sidebar:', error);
        //         });
        // }

        // reloadSidebar();



        function reloadSidebar() {
            fetch('{{ route('sidebar.partial') }}')
                .then(response => response.text())
                .then(html => {
                    const sidebar = document.getElementById('first-tour');
                    if (sidebar) {
                        sidebar.innerHTML = html;

                        const path = window.location.pathname;

                        // Reset semua state
                        document.querySelectorAll('#first-tour .nav-link').forEach(link => {
                            link.classList.remove('active');
                        });
                        document.querySelectorAll('#first-tour .collapse').forEach(drop => {
                            drop.classList.remove('show');
                        });

                        // Highlight yang aktif
                        document.querySelectorAll('#first-tour .nav-link').forEach(link => {
                            const url = link.getAttribute('href');
                            if (url && path.startsWith(new URL(url, window.location.origin).pathname)) {
                                link.classList.add('active');

                                // Buka dropdown parent jika ada
                                const collapseElement = link.closest('.collapse');
                                if (collapseElement) {
                                    collapseElement.classList.add('show');

                                    const parentToggle = document.querySelector(
                                        `[href="#${collapseElement.id}"]`);
                                    if (parentToggle) {
                                        parentToggle.classList.add('active');
                                    }
                                }
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Gagal memuat ulang sidebar:', error);
                });
        }

        // // Jalankan sekali saat load

        // // Dengarkan perubahan dari tab lain
        // window.addEventListener('storage', function(event) {
        //     if (event.key === 'sidebarNeedsReload') {
        //         reloadSidebar();
        //     }
        // });


        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
    </script>

</body>

<!-- Mirrored from templates.iqonic.design/hope-ui/pro/html/dashboard/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 10 Oct 2022 04:16:33 GMT -->

</html>
