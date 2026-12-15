@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        xs: '0 1px 2px 0 rgb(0 0 0 / 0.05)',
                    },
                    spacing: {
                        '4.5': '1.125rem',
                        '5.5': '1.375rem',
                        '15': '3.75rem',
                        '18': '4.5rem',
                    },
                    scale: {
                        '102': '1.02',
                        '103': '1.03',
                    },
                },
            },
        };
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        .editorial-content {
            color: #334155;
            line-height: 1.8;
            font-size: 1.03rem;
        }
        .editorial-content p {
            margin-bottom: 1.15rem;
        }
        .editorial-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }
        .editorial-content h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 1.6rem;
            margin-bottom: 0.6rem;
        }
        .editorial-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.15rem;
        }
        .editorial-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.15rem;
        }
        .editorial-content li {
            margin-bottom: 0.4rem;
        }
        .editorial-content blockquote {
            border-left: 4px solid #2563eb;
            background-color: #eff6ff;
            padding: 1rem 1.25rem;
            margin: 1.5rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-style: italic;
            color: #1e3a8a;
        }
        .editorial-content a {
            color: #2563eb;
            text-decoration: underline;
        }
    </style>
    @if (!empty($includeCharts))
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
    @if (!empty($includePublicNav))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const toggleBtn = document.getElementById('mobile-menu-toggle');
                const mobileMenu = document.getElementById('mobile-menu');
                if (toggleBtn && mobileMenu) {
                    toggleBtn.addEventListener('click', () => {
                        mobileMenu.classList.toggle('hidden');
                    });
                }
            });
        </script>
    @endif
@endif
