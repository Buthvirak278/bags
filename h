  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-10">
    <?php 
      $products = [
        ["index1.php", "https://www.sprayground.com/cdn/shop/files/file_2269f40f-b160-48fd-a271-29d974dd3302.png?v=1749485750", "ABEARICAN SUCCESS DLXR BACKPACK", 70.00],
        ["index2.php", "https://www.sprayground.com/cdn/shop/files/file_e8576cba-223e-4e69-b47c-6ef5c4adeb0b.png?v=1748981735", "DIABLO SAVINGS ACCOUNT DLXSV BACKPACK", 80.00],
        ["index3.php", "https://www.sprayground.com/cdn/shop/files/file_ad8419ca-531f-42e3-b98b-4d5d3574ad2b.png?v=1752257992", "STEALTH FANG BACKPACK", 100.00],
        ["index4.php", "https://www.sprayground.com/cdn/shop/files/file_253b4df6-1e2b-46e0-8bdd-77209b60af4d.png?v=1748981979", "PARALLEL UNIVERSE BEAR SHARK DLXR BACKPACK", 70.00],
        ["index5.php", "https://www.sprayground.com/cdn/shop/files/file_8be8356f-bd8a-4a6d-a679-432d9749869a.png?v=1748981759", "HYPESHARK DLX BACKPACK", 120.00],
        ["index6.php", "https://www.sprayground.com/cdn/shop/files/file_bd7ebb0e-1ec7-4b31-9b99-9a337e88bf43.png?v=1748981895", "GUMMY SPRAY DLXR BACKPACK", 65.00],
      ];
      foreach ($products as $product) {
          echo "<div class='border p-2 relative'>
                  <a href='{$product[0]}'>
                    <img src='{$product[1]}' alt='{$product[2]}' class='w-full object-cover mb-2 transition-transform duration-300 hover:scale-105'>
                    <div class='absolute top-2 left-2 bg-black text-white text-xs px-2 py-1 rounded'>MEN</div>
                    <h3 class='font-bold text-center'>{$product[2]}</h3>
                    <p class='text-center text-gray-600'>\$" . number_format($product[3], 2) . "</p>
                  </a>
                </div>";
      }
    ?>
</div>
