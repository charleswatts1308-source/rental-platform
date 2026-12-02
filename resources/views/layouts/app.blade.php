<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Renters') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Bootstrap CSS - Bootswatch Theme (light/dark based on device preference) -->
    <link id="bootswatch-theme" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/spacelab/bootstrap.min.css" rel="stylesheet">
    <script>
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.getElementById('bootswatch-theme').href =
                'https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/darkly/bootstrap.min.css';
            // Marks the page as running Darkly, so partials.theme-overrides
            // can fix Darkly's low-contrast greys. Only this layout swaps
            // themes; guest and error pages stay Spacelab and never get it.
            document.documentElement.classList.add('theme-dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
            document.getElementById('bootswatch-theme').href = e.matches
                ? 'https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/darkly/bootstrap.min.css'
                : 'https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/spacelab/bootstrap.min.css';
            document.documentElement.classList.toggle('theme-dark', e.matches);
        });
    </script>

    @include('partials.theme-overrides')

    <style>
        /* Fix footer to not overlap content */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;

        }

        main {
            flex: 1;
            margin-bottom: 15rem;
        }

        .footer {
            margin-top: auto;
            padding: 1.5rem 0;
        }

        .footer a:hover {
            color: #ffffff !important;
            transition: color 0.3s ease;
        }

        /* Keep nav links from breaking mid-label on desktop */
        .navbar-nav .nav-link {
            white-space: nowrap;
        }

        /* THE TWO ROWS.

           flex-basis:100% alone does NOT do it. Bootstrap's .navbar-expand
           sets flex-wrap:nowrap on the bar, and .navbar > .container
           inherits that - so there is no second line to drop onto, and the
           link list gets squeezed into a narrow vertical column on the
           right instead. Both of these have to be told to wrap, and the
           list told to stay horizontal once it gets there. */
        .header-bar.navbar,
        .header-bar.navbar > .container {
            flex-wrap: wrap;
        }

        /* Row 2: the links ALWAYS take a line of their own.

           flex-basis alone is not enough - a flex item may shrink to fit
           beside its siblings when there is room, which is why this sat
           on one row on a wide screen and two on a narrow one. 0 0 100%
           forbids the shrink, so the header is two rows at EVERY width,
           which is what was asked for. */
        /* SPECIFICITY IS LOAD-BEARING HERE. Bootstrap sets
           flex-basis:auto via `.navbar-expand .navbar-collapse` - two
           classes. A single-class selector loses to that SILENTLY, which
           is why this header sat on one row at wide widths and two at
           narrow ones. Do not simplify the selector back. */
        .navbar.header-bar .header-nav-row {
            flex: 0 0 100%;
        }

        .header-nav-row .navbar-nav {
            flex-direction: row;
        }

        /* Left-aligned with generous spacing, NOT spread edge to edge: a
           signed-out visitor sees only two links, and space-between
           would strand them in opposite corners. */
        .header-nav-row .navbar-nav {
            flex-wrap: wrap;
            column-gap: 1.5rem;
            row-gap: 0.25rem;
        }

        .header-nav-row .navbar-nav .nav-link {
            padding-left: 0;
            padding-right: 0;
        }

        /* Account button label. Grows with the screen rather than being
           cut to one fixed length everywhere - on a phone the address
           was eating the width the nav itself needed. The full value is
           still in the menu and in the title attribute. */
        .account-email {
            max-width: 7rem;
        }

        @media (min-width: 576px) {
            .account-email {
                max-width: 12rem;
            }
        }

        @media (min-width: 992px) {
            .account-email {
                max-width: 20rem;
            }
        }

        /* Dial down heading sizes */
        h1 {
            font-size: 1.75rem;
        }
        h3 {
            font-size: 1.35rem;
        }

        /* Hide tagline on small screens */
        @media (max-width: 575px) {
            .logo-tagline {
                display: none;
            }
        }

        /* Auth buttons: add border and padding on larger screens only */
        @media (min-width: 576px) {
            .auth-buttons {
                padding-left: 1rem;
                border-left: 1px solid #dee2e6;
            }
        }

        /* Dark mode overrides for header */
        @media (prefers-color-scheme: dark) {
            .header-bar {
                background-color: #222 !important;
            }
            .header-bar a {
                color: #fff !important;
            }
            .logo-text {
                fill: #34d399 !important;
            }
            .logo-tagline {
                fill: #94a3b8 !important;
            }
        }
    </style>

    @include('partials.pwa')
</head>
<body>
    <!-- Header -->
    <header class="sticky-top">
        {{-- PERMANENT TWO-ROW HEADER (Charlie, 5 Oct 2026):

           Logo Renters                              loginname
           Repair Service   Background     Cases
           ------------------------------------------------------

         Row 1 is identity - whose site this is, and who you are signed
         in as. Row 2 is navigation, and it gets the FULL WIDTH.

         This replaces the hamburger entirely. The hamburger was never
         really about having too many links: the brand SVG is a fixed
         200px and cannot shrink, so on a phone it left about 160px for
         everything else. Giving the links their own row gives them the
         whole width instead of the leftovers, which is the actual fix.

         "expand" with no breakpoint keeps .navbar-nav horizontal at
         every size; .header-nav-row then forces it onto its own line.
         There is NO toggler any more - it could never fire. --}}
        <nav class="navbar navbar-expand navbar-light header-bar bg-white border-bottom box-shadow mb-3">
            <div class="container">
                <a href="/" class="navbar-brand d-flex align-items-center text-decoration-none p-0">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="48 0 352 90" width="200" height="45" class="me-2">
                        <!-- Roof/House Icon -->
                        <path d="M 50 45 L 80 20 L 110 45 L 105 45 L 105 70 L 55 70 L 55 45 Z"
                              fill="#10b981" stroke="#10b981" stroke-width="2" stroke-linejoin="round"/>

                        <!-- Door -->
                        <rect x="72" y="55" width="16" height="15" fill="#fff"/>

                        <!-- People dots (representing community) -->
                        <circle cx="65" cy="50" r="3" fill="#fff" opacity="0.9"/>
                        <circle cx="80" cy="48" r="3" fill="#fff" opacity="0.9"/>
                        <circle cx="95" cy="50" r="3" fill="#fff" opacity="0.9"/>

                        <!-- Text -->
                        <text x="130" y="60" font-family="Arial, sans-serif" font-size="48" font-weight="700" fill="#047857" class="logo-text">
                          Renters
                        </text>

                        <!-- Tagline (hidden on small screens) -->
                        <text x="50" y="89" font-family="Arial, sans-serif" font-size="14" fill="#64748b" letter-spacing="5" class="logo-tagline">
                          STRENGTH IN NUMBERS
                        </text>
                    </svg>
                </a>

                @unless(app()->environment('production'))
                    <span class="badge bg-warning text-dark ms-2 align-self-center text-lowercase">{{ request()->getHost() }}</span>
                @endunless

                <!-- Authentication Links - Always Visible -->
                <div class="ms-auto d-flex align-items-center auth-buttons">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary me-1">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
                    @else
                        <div class="dropdown">
                            {{-- The email is truncated by WIDTH, not by a fixed
                                 character count: a narrow screen gets a short
                                 label and a wide one gets the whole address,
                                 instead of every screen being cut to the
                                 phone's budget. The caret sits outside the
                                 truncating span so it is never clipped.

                                 Nothing is lost by shortening it - the full
                                 address is the first line of the menu below,
                                 and the title shows it on hover. That matters
                                 because this button is the only thing telling
                                 a user WHICH account they are signed into. --}}
                            <a class="btn btn-outline-secondary dropdown-toggle small text-lowercase fw-normal d-inline-flex align-items-center"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                               title="{{ Auth::user()->email }}">
                                <span class="account-email text-truncate">{{ Auth::user()->email }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                {{-- Full, unshortened, and allowed to wrap: this
                                     is where "am I in the right account?" gets
                                     answered. --}}
                                <li><h6 class="dropdown-header text-break">{{ Auth::user()->email }}</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>

                <div class="navbar-collapse collapse header-nav-row" id="navbarSupportedContent">
                    <ul class="navbar-nav flex-grow-1">
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="{{ route('repair-service') }}">Repair Service</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-dark" href="{{ route('prs-scale') }}">Background</a>
                        </li>

                        {{-- Members pages: signed-in users only (Charlie, 26 Nov
                             2026). The routes need auth, so the tab shows @auth.
                             27 Nov: the Members dropdown became one "Dashboard"
                             link to the member dashboard (/members), which lists
                             Outcomes under Documents.
                             2 Dec (#97): Dashboard dropped — it mixed function
                             (raise a case, which lives in Cases) with content.
                             Each reading page now gets its own link; move them
                             under a "Guides" dropdown only if the bar fills. --}}
                        @auth
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="{{ route('members.outcomes') }}">Outcomes</a>
                        </li>
                        @endauth

                        {{-- Signed-in area. Guarded by @auth: it sits behind
                             auth+verified, so showing it to a guest only produced a
                             bounce to the login page with no explanation.

                             ONE item since 4 Oct 2026. Dashboard and Properties
                             both went: Dashboard showed the same cases in a second
                             frame, and Properties was a list of addresses whose two
                             controls now live on each property heading inside Cases.
                             The property registry is still at /properties and is
                             still linked from the create-case form. --}}
                        @auth
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="{{ route('cases.index') }}">Cases</a>
                        </li>
                        @endauth

                        @if(Auth::user()?->is_admin)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-dark" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Admin
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.users') }}">Users</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.page-views') }}">Page Views</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.contact-messages') }}">Contact Messages</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.templates.index') }}">Letter Templates</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Settings</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.cases.index') }}">Case Oversight</a></li>
                            </ul>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    {{-- Breadcrumbs — DELIBERATELY INERT, not abandoned. Nothing in the
         application supplies $breadcrumbs, so this block never renders.
         Breadcrumbs were considered and ruled against (4 Oct 2026): the site
         is two levels deep, and a trail would mostly tell people they are one
         click from where they started. Kept rather than deleted because that
         judgement depends on the site staying shallow, which may change.
         To switch it on, pass $breadcrumbs from a view or controller as
         [['text' => '...', 'url' => '...'], ...] — "Home" is prepended here
         and points at the dashboard, so check that is still the right root
         before relying on it. --}}
    @if(isset($breadcrumbs))
        <div class="container">
            <nav aria-label="breadcrumb" class="mt-3 mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cases.index') }}">Home</a></li>
                    @foreach($breadcrumbs as $index => $breadcrumb)
                        @if($loop->last)
                            <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['text'] }}</li>
                        @else
                            <li class="breadcrumb-item">
                                @if(isset($breadcrumb['url']))
                                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['text'] }}</a>
                                @else
                                    {{ $breadcrumb['text'] }}
                                @endif
                            </li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
    @endif

    <!-- Main Content -->
    <div class="container">
        <main role="main" class="pb-3">
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark text-light mt-5">
        <div class="container py-3">
            <div class="row align-items-center">
                <!-- Quick Links -->
                <div class="col-md-6 mb-2 mb-md-0">
                    <ul class="list-unstyled mb-0 d-flex flex-wrap gap-3">
                        <li><a href="/about" class="text-light text-decoration-none text-nowrap">About Us</a></li>
                        <li><a href="{{ route('contact.create') }}" class="text-light text-decoration-none text-nowrap">Contact Us</a></li>
                        <li><a href="/privacy" class="text-light text-decoration-none text-nowrap">Privacy Policy</a></li>
                        <li><a href="/cookies" class="text-light text-decoration-none text-nowrap">Cookies</a></li>
                        <li><a href="{{ route('landlords') }}" class="text-light text-decoration-none text-nowrap">Landlords</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-6 mb-2 mb-md-0 text-md-end">
                    <div class="d-flex gap-3 justify-content-md-end">
                        <a href="https://facebook.com" target="_blank" class="text-light" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                            </svg>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="text-light" aria-label="Twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.875 11.633Z" />
                            </svg>
                        </a>
                        <a href="https://linkedin.com" target="_blank" class="text-light" aria-label="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                            </svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" class="text-light" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-light my-2 opacity-25" />

            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-light small mb-0">
                        &copy; {{ date('Y') }} Renters. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

    {{-- #71 — every POST form on every page, so a double-click cannot
         send twice. The server-side one-time token is the real guard;
         this stops the user ever reaching it. --}}
    @include('partials.submit-once')

    {{-- #64 — show/hide on every password field, from one place. Nine of
         them across six views; six separate edits is how the sixth gets
         missed. --}}
    @include('partials.password-reveal')
</body>
</html>
