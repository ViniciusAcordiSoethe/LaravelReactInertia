<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <icont rel="icon" href="favicon.ico" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name') }}</title>
  @viteReactRefresh
  @vite('resources/js/app.jsx')
</head>
<body class="antialiased">
  @inertia
</body>
</html>