<?php
include __DIR__ . "../../config/config.php";
$page = $_GET['page'] ?? 'products';

$file = __DIR__ . "/pages/{$page}/{$page}.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --breakpoints-xs: 425px;
    }

    .container-costume {
      @apply w-full max-w-[1200px] mx-auto;
    }

    .bg-gradient {
      @apply bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500
    }

    .bg-content {
      @apply bg-white/30 backdrop-blur-md p-6 rounded-2xl shadow-lg;
    }
    </style>
  <title>indomaret</title>
</head>

<body class="bg-gradient">
  <div class="flex flex-col min-h-screen">
    <?php if (file_exists($file)): ?>
      <?php include "../includes/header.php" ?>
      <main class="flex-1">
        <!--** children **-->
        <div class="container-costume max-h-[500px] overflow-y-auto mt-20 bg-content">
          <?php include $file ?>
        </div>
      </main>
      <?php include "../includes/footer.php" ?>
    <?php else: ?>
      <?php include "../includes/notFound.php" ?>
    <?php endif; ?>
  </div>

  <!-- script-flowbite -->
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>