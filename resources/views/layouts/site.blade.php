<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'FixIT — Bengkel Servis Laptop Terpercaya')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          ink: '#0B1120', surface: '#141B2E', surface2: '#1B2438', hair: '#2A3450',
          amber: '#FF7A45', cyan: '#4CD6E0', mist: '#8C97AE', cloud: '#F4F6FB',
        },
        fontFamily: {
          display: ['"Space Grotesk"', 'sans-serif'],
          body: ['Inter', 'sans-serif'],
          mono: ['"JetBrains Mono"', 'monospace'],
        },
      },
    },
  }
</script>
<style>
  html { scroll-behavior: smooth; }
  body { background-color: #0B1120; }
  .ticket { background: linear-gradient(180deg, #161F35 0%, #121A2C 100%); border: 1px solid #2A3450; position: relative; }
  .ticket::before, .ticket::after { content: ""; position: absolute; width: 22px; height: 22px; background: #0B1120; border-radius: 999px; top: 50%; transform: translateY(-50%); }
  .ticket::before { left: -11px; }
  .ticket::after { right: -11px; }
  .perforation { background-image: repeating-linear-gradient(90deg, #2A3450 0 8px, transparent 8px 16px); height: 1px; }
  .step-dot { transition: all .3s ease; }
  .glow { box-shadow: 0 0 0 4px rgba(76,214,224,0.15), 0 0 14px rgba(76,214,224,0.5); }
  .card-hover { transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease; }
  .card-hover:hover { transform: translateY(-4px); border-color: #FF7A45; box-shadow: 0 12px 30px -12px rgba(255,122,69,0.25); }
  .eyebrow { letter-spacing: .18em; }
  .tab-active { color: #F4F6FB; border-bottom: 2px solid #FF7A45; }
  .tab-inactive { color: #8C97AE; border-bottom: 2px solid transparent; }
  .field:focus { outline: none; border-color: #4CD6E0; box-shadow: 0 0 0 3px rgba(76,214,224,0.15); }
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .card-hover, .step-dot { transition: none; }
  }
  ::selection { background: #FF7A45; color: #0B1120; }
  .focus-ring:focus-visible { outline: 2px solid #4CD6E0; outline-offset: 3px; }
</style>
</head>
<body class="font-body text-cloud antialiased">
  @yield('content')
</body>
</html>
