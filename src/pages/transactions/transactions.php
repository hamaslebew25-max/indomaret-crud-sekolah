<?php
$query_get_all_transactions = " SELECT    cashier.name AS cs_name, 
                                          transactions.code AS tx_code,
                                          transactions.date_transaction AS dt_tx,
                                          products.name AS prd_name, quantity, sub_total
                                  FROM transaction_details
                                  JOIN products ON transaction_details.product_id = products.id
                                  JOIN transactions ON transaction_details.transactions_id = transactions.id
                                  JOIN cashier ON transactions.cashier_id = cashier.id";

$result = mysqli_query($conn, $query_get_all_transactions);
?>

<section>
  <div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
      <thead class="text-xs text-gray-700 uppercase bg-gray-200">
        <tr>
          <th scope="col" class="px-6 py-3">
            Cashier name
          </th>
          <th scope="col" class="px-6 py-3">
            Code transaction
          </th>
          <th scope="col" class="px-6 py-3">
            Product
          </th>
          <th scope="col" class="px-6 py-3">
            Quantity
          </th>

          <th scope="col" class="px-6 py-3">
            Subtotal
          </th>

          <th scope="col" class="px-6 py-3">
            Date transaction
          </th>
          <th scope="col" class="px-6 py-3">
            Actions
          </th>
        </tr>
      </thead>
      <tbody>

        <?php while ($c = mysqli_fetch_assoc($result)): ?>
          <tr class="bg-white border-b border-gray-200">
            <th scope="row" class="px-6 py-4">
              <?= $c['cs_name']?>
            </th>

            <td class="px-6 py-4">
              <?= $c['tx_code']?>
            </td>

            <td class="px-6 py-4">
              <?= $c['prd_name']?>
            </td>

            <td class="px-6 py-4">
              <?= $c['quantity']?>
            </td>
            
            <td class="px-6 py-4">
              <?= $c['sub_total']?>
            </td>

            <td class="px-6 py-4">
              <?= $c['dt_tx']?>
            </td>

            <td class="px-6 py-4">
              <div class="space-x-2">
                <button class="text-green-500 hover:underline font-medium text-lg cursor-pointer">UPDATE</button>
                <button class="text-red-500 hover:underline font-medium text-lg cursor-pointer">DELETE</button>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>