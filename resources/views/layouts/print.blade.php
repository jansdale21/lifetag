<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @stack('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: letter;
                margin: 0.5in;
            }

            /* Hide print button when printing */
            .no-print {
                display: none !important;
            }
        }

        @media screen {
            .print-actions {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1000;
                display: flex;
                gap: 10px;
            }

            .print-btn {
                padding: 12px 24px;
                background: #2563eb;
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-size: 14px;
                font-weight: 600;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: background 0.2s;
            }

            .print-btn:hover {
                background: #1d4ed8;
            }

            .close-btn {
                padding: 12px 24px;
                background: #6b7280;
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-size: 14px;
                font-weight: 600;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: background 0.2s;
                text-decoration: none;
                display: inline-block;
            }

            .close-btn:hover {
                background: #4b5563;
            }
        }
    </style>
</head>
<body>
    <!-- Print Actions (only visible on screen) -->
    <div class="print-actions no-print">
        <button onclick="window.print()" class="print-btn">
            🖨️ Print
        </button>
        <button onclick="window.close()" class="close-btn">
            ✕ Close
        </button>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @stack('scripts')

    <script>
        // Auto-focus for printing
        window.addEventListener('load', function() {
            // Optional: Auto-print when page loads
            // window.print();
        });

        // Handle keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + P for print
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            // ESC to close
            if (e.key === 'Escape') {
                window.close();
            }
        });
    </script>
</body>
</html>
