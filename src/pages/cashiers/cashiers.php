<?php
$query_get_all_cashier = "SELECT * FROM cashier";
$result = mysqli_query($conn, $query_get_all_cashier);
?>

<!-- html -->
<section>
  <div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
      <thead class="text-xs text-gray-700 uppercase bg-gray-200">
        <tr>
          <th scope="col" class="px-6 py-3">
            Cashier name
          </th>
          <th scope="col" class="px-6 py-3">
            Actions
          </th>
          <th scope="col" class="px-6 py-3" />
          <th scope="col" class="px-6 py-3" />
        </tr>
      </thead>
      <tbody>
        <?php while($c = mysqli_fetch_assoc($result)): ?>
          <tr class="bg-white border-b border-gray-200">
            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
              <?= $c['name'] ?>
            </th>
            <td class="px-6 py-4">
              <div class="space-x-2">
                <button class="text-green-500 hover:underline font-medium text-lg cursor-pointer">UPDATE</button>
                <button class="text-red-500 hover:underline font-medium text-lg cursor-pointer">DELETE</button>
              </div>
            </td>
            <td class="px-6 py-4" />
            <td class="px-6 py-4" />
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>