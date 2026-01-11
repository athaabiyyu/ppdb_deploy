<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PPDB - Penerimaan Peserta Didik Baru">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { 
            scrollbar-gutter: stable;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        
        /* Hero Image Styling */
        .hero-section {
            width: 100%;
            overflow: hidden;
            background: linear-gradient(135deg, #31694E 0%, #4a9b6f 100%);
        }

        .hero-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (min-width: 768px) {
            .hero-section {
                min-height: 95vh;
                max-height: 100vh;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: 300px;
            }
        }

        /* Placeholder shimmer untuk loading state */
        .hero-placeholder {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>

    {{-- Preload hero image untuk performance --}}
    @if(isset($heroImage) && $heroImage && $heroImage->image_path)
        <link rel="preload" as="image" href="{{ asset($heroImage->image_path) }}" fetchpriority="high">
    @endif

    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    
    {{-- Load Tailwind CSS asynchronously dengan fallback --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Defer Tailwind loading
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://cdn.tailwindcss.com';
        link.media = 'print';
        link.onload = function() {
            this.media = 'all';
        };
        document.head.appendChild(link);
    </script>
    
    <link rel="icon" type="image/png" href="{{ asset('assets/logo_yayasan_64.png') }}" fetchpriority="low">
    
    <title>@yield('title', 'PPDB - Penerimaan Peserta Didik Baru')</title>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    @if (!isset($noNavbar) || !$noNavbar)
        @include('components.navbar_user')
    @endif

    @yield('content')

    @include('components.footer_user')

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Mobile dropdown toggle
        document.querySelectorAll('.mobile-dropdown-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.target);
                const icon = btn.querySelector('svg');
                if (target) {
                    target.classList.toggle('hidden');
                    if (icon) {
                        icon.style.transform = target.classList.contains('hidden') ? 'rotate(0)' : 'rotate(180deg)';
                    }
                }
            });
        });

        // Close mobile menu ketika klik di luar
        document.addEventListener('click', (e) => {
            if (mobileMenu && !e.target.closest('nav')) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Lazy loading untuk images yang bukan hero
        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            if ('loading' in img) {
                // Browser support native lazy loading
            } else {
                // Fallback untuk browser yang tidak support
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            obs.unobserve(img);
                        }
                    });
                });
                observer.observe(img);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>