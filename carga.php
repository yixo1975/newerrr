<?php
$title = htmlspecialchars($_GET['title'] ?? 'Verificando tu teléfono', ENT_QUOTES);
$subtitle = htmlspecialchars($_GET['subtitle'] ?? 'Estamos confirmando que tu teléfono y la app son seguros', ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'accent': '#2CA9E1',
            'background': '#0E2331',
            'on-background': '#FFFFFF',
            'surface': '#0E2331',
            'surface-container-lowest': '#0A1A24',
            'surface-container-low': '#122938',
            'surface-container': '#163142',
            'surface-container-high': '#1D3C50',
            'surface-container-highest': '#24485F',
            'on-surface': '#FFFFFF',
            'on-surface-variant': '#D0E0EA',
            'primary': '#7ED0FF',
            'on-primary': '#00344A',
            'primary-container': '#2CA9E1',
            'on-primary-container': '#002B3D',
            'secondary': '#A6CBE4',
            'on-secondary': '#083448',
            'secondary-container': '#254B60',
            'on-secondary-container': '#D6EEFF',
            'outline': '#8BA6B8',
            'outline-variant': '#28475C',
            'error': '#FFB4AB',
            'on-error': '#690005',
            'error-container': '#93000A',
            'on-error-container': '#FFDAD6',
          },
          fontFamily: {
            'display': ['"Red Hat Text"', 'sans-serif'],
            'headline': ['"Red Hat Text"', 'sans-serif'],
            'title': ['"Red Hat Text"', 'sans-serif'],
            'body': ['"Radio Canada Big"', 'sans-serif'],
            'label': ['"Red Hat Text"', 'sans-serif'],
            'mono': ['"Red Hat Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500&family=Red+Hat+Text:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    @keyframes spin-ring {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    .spinner-ring-anim {
      animation: spin-ring 1.1s linear infinite;
      transform-box: fill-box;
      transform-origin: center;
    }
    @media (prefers-reduced-motion: reduce) {
      .spinner-ring-anim { animation: none; }
    }
  </style>
</head>
<body class="bg-background text-on-surface font-body antialiased">
  <main class="min-h-screen w-full flex flex-col items-center justify-center px-6 py-12">
    <section aria-live="polite" aria-busy="true" class="w-full max-w-md md:max-w-lg flex flex-col items-center text-center gap-6">
      <div role="progressbar" aria-label="<?= $title ?>" class="inline-flex items-center justify-center w-16 h-16 md:w-20 md:h-20">
        <svg class="w-14 h-14 md:w-16 md:h-16 spinner-ring-anim" viewBox="0 0 56 56" fill="none" aria-hidden="true">
          <defs>
            <linearGradient id="ring-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#2CA9E1" stop-opacity="1"></stop>
              <stop offset="65%" stop-color="#2CA9E1" stop-opacity="0.35"></stop>
              <stop offset="100%" stop-color="#2CA9E1" stop-opacity="0.05"></stop>
            </linearGradient>
          </defs>
          <circle cx="28" cy="28" r="23" stroke="url(#ring-gradient)" stroke-width="4" stroke-linecap="round"></circle>
        </svg>
      </div>

      <div class="flex flex-col items-center gap-2">
        <h1 class="font-headline text-xl md:text-2xl font-bold text-on-surface"><?= $title ?></h1>
        <p class="font-body text-sm md:text-base text-on-surface-variant max-w-prose"><?= $subtitle ?></p>
      </div>
    </section>
  </main>
</body>
</html>