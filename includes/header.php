<?php
$page = $_GET['page'] ?? 'products';
?>

<span class="container-costume flex items-center gap-1 bg-white/30 backdrop-blur-md p-6 rounded-2xl shadow-lg mt-5">
  <i class="text-2xl">
    🌈
  </i>
  <h1 class="font-bold text-white text-2xl tracking-wide text-shadow-md">PERSONAL INDOMARET</h1>
</span>

<section class="container-costume grid grid-cols-3 items-center gap-4 mt-10">
  <!-- cashiers -->
  <a href="?page=cashiers"
    class="bg-white/30 backdrop-blur-md p-6 rounded-2xl shadow-lg transition-all duration-300 hover:shadow-lg hover:shadow-white 
    <?php echo ($page === 'cashiers') ? 'shadow-md shadow-white' : ''; ?>">
    <span class="flex items-center gap-2">
      <i class="text-3xl">👨🏻‍💻</i>
      <h1 class="text-white font-semibold tracking-wide text-2xl text-shadow-md">Cashiers</h1>
    </span>
  </a>

  <!-- products -->
  <a href="?page=products"
    class="bg-white/30 backdrop-blur-md p-6 rounded-2xl shadow-lg transition-all duration-300 hover:shadow-lg hover:shadow-white 
    <?php echo ($page === 'products') ? 'shadow-md shadow-white' : ''; ?>">
    <span class="flex items-center gap-2">
      <i class="text-3xl">💼</i>
      <h1 class="text-white font-semibold tracking-wide text-2xl text-shadow-md">Products</h1>
    </span>
  </a>

  <!-- transactions -->
  <a href="?page=transactions"
    class="bg-white/30 backdrop-blur-md p-6 rounded-2xl shadow-lg transition-all duration-300 hover:shadow-lg hover:shadow-white 
    <?php echo ($page === 'transactions') ? 'shadow-md shadow-white' : ''; ?>">
    <span class="flex items-center gap-2">
      <i class="text-3xl">📠</i>
      <h1 class="text-white font-semibold tracking-wide text-2xl text-shadow-md">Transactions</h1>
    </span>
  </a>
</section>