<?php 
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Product Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap');
    body {
      font-family: 'Roboto Mono', monospace;
    }
  </style>
</head>
<body class="bg-white text-black">

<header class="flex justify-start items-center px-10 py-6 relative space-x-8">
  <div class="flex flex-col items-center">
    <div class="font-extrabold text-4xl tracking-tight flex items-center">
      Trend
      <span class="relative ml-1">
        Verse
        <span class="block w-3 h-3 rounded-full bg-sky-400 absolute -top-1 -right-3"></span>
      </span>
    </div>
    <div id="current-time" class="text-sm text-gray-600 mt-1"></div>
  </div>

  <nav class="flex items-center space-x-8 ml-8 text-black text-sm font-semibold hidden md:flex">
    <a href="indexhome.php" class="hover:underline">NEW</a>
    <a href="index WOMEN.php" class="hover:underline">WOMEN</a>
    <a href="index MEN.php" class="hover:underline">MEN</a>
    <a href="index23.php" class="hover:underline">INVOICE</a>
  </nav>

<div class="absolute right-10">
  <div class="relative">
    <button class="flex items-center space-x-2 text-sm font-medium focus:outline-none" id="user-menu-button">
      <img id="user-avatar" src="https://i.pravatar.cc/150?img=3" alt="User" class="w-8 h-8 rounded-full border border-gray-300" />
      <span class="hidden md:inline-block">Profile</span>
      <i class="fas fa-chevron-down text-xs ml-1"></i>
    </button>
    
    <div class="absolute right-0 mt-2 w-56 bg-white border rounded-md shadow-lg hidden z-50 p-4" id="user-menu">
      <label for="profile-image-upload" class="block cursor-pointer px-4 py-2 text-sm hover:bg-gray-100">
        Change Profile
      </label>
      <input type="file" id="profile-image-upload" accept="image/*" class="hidden" />
      <a href="login.php" class="block px-4 py-2 text-sm hover:bg-gray-100 text-red-500">Logout</a>
    </div>
  </div>
</div>

<script>

  const userMenuButton = document.getElementById('user-menu-button');
  const userMenu = document.getElementById('user-menu');
  const profileImageUpload = document.getElementById('profile-image-upload');
  const userAvatar = document.getElementById('user-avatar');

  userMenuButton.addEventListener('click', (event) => {
    event.stopPropagation();
    userMenu.classList.toggle('hidden');
  });

  document.addEventListener('click', function (e) {
    if (!userMenuButton.contains(e.target) && !userMenu.contains(e.target)) {
      userMenu.classList.add('hidden');
    }
  });

  profileImageUpload.addEventListener('change', (event) => {
    const file = event.target.files[0];
    if (!file) return;

  
    if (!file.type.startsWith('image/')) {
      alert('Please upload a valid image file.');
      profileImageUpload.value = '';  
      return;
    }

 
    const maxSizeMB = 2;
    if (file.size > maxSizeMB * 1024 * 1024) {
      alert(`Image size should be less than ${maxSizeMB}MB.`);
      profileImageUpload.value = '';  
      return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
      userAvatar.src = e.target.result;
      localStorage.setItem('user-avatar', e.target.result);  
    };
    reader.readAsDataURL(file);
  });

 
  document.addEventListener('DOMContentLoaded', () => {
    const savedAvatar = localStorage.getItem('user-avatar');
    if (savedAvatar) {
      userAvatar.src = savedAvatar;
    }
  });
</script>



</header>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-10 mt-6">
  <?php 
    $products = [
      ["indexW1.php", "https://www.sprayground.com/cdn/shop/files/file_cd189763-51e0-4ccd-aa86-7398362a32de.png?v=1748981993", "BRICK BOTANIST DLXR BACKPACK", 65.00],
      ["indexW2.php", "https://www.sprayground.com/cdn/shop/files/file_289e8cd3-902b-462b-88f1-ac1ee29bdfa8.png?v=1748982083", "CANDY POP DLXR BACKPACK", 80.00],
      ["indexW3.php", "https://www.sprayground.com/cdn/shop/files/file_756b4689-7d4a-42a2-8ec6-e6bbbedc3a65.png?v=1748982091", "ELEGANT BOMBASTIC DLXSV BACKPACK", 90.00],
      ["indexW4.php", "https://www.sprayground.com/cdn/shop/files/file_e30ad884-ab5e-446a-891f-453b0b4b45e7.png?v=1748982225", "ASTROGALAXY DLXSV BACKPACK", 80.00],
      ["indexW5.php", "https://www.sprayground.com/cdn/shop/files/file_1fa05564-fff2-4b28-a5b9-56ea8b614e17.png?v=1748981869", "SHARK CENTRAL PULSE BACKPACK", 80.00],
      ["indexW6.php", "https://www.sprayground.com/cdn/shop/files/file_39db3f87-9f18-4a4e-81f6-6a417d14aa1b.png?v=1748982222", "KITTY KASH: ON THE EDGE DLXR BACKPACK", 70.00],
    ];

    foreach ($products as $product) {
        echo "<div class='border p-2 relative'>
                <a href='{$product[0]}'>
                  <img src='{$product[1]}' alt='{$product[2]}' class='w-full object-cover mb-2 transition-transform duration-300 hover:scale-105'>
                  <div class='absolute top-2 left-2 bg-black text-white text-xs px-2 py-1 rounded'>WOMEN</div>
                  <h3 class='font-bold text-center'>{$product[2]}</h3>
                  <p class='text-center text-gray-600'>\$" . number_format($product[3], 2) . "</p>
                </a>
              </div>";
    }
  ?>
</div>

 
<div id="basketWrapper" class="fixed top-0 right-0 bg-white shadow-lg w-full md:w-[400px] h-full z-50 p-6 hidden">
  <button id="closeBasketBtn" class="text-black font-bold mb-4">Close</button>
  <div id="basketItems" class="overflow-y-auto max-h-[60vh]">
    <div>Your cart is empty!</div>
  </div>
  <div id="totalPrice" class="mt-4 font-bold text-lg">Total: $0.00</div>
</div>

 
<footer class="relative bg-gray-800 pt-20 pb-8 mt-16">
  <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10">
    <img alt="Logo" src="https://www.sprayground.com/cdn/shop/files/SHARKMOUTH-BW-01_95987e90-e1a2-4b37-b301-39bb0d86d625_x200.png?v=1743534751" width="80" height="40" />
  </div>
  <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col sm:flex-row justify-between gap-12 text-white">
    <div class="flex flex-col max-w-xs">
      <h3 class="uppercase font-bold text-sm tracking-widest border-b border-gray-600 pb-2 mb-6">Main Menu</h3>
      <nav class="flex flex-col space-y-3 text-base font-normal">
        <a class="hover:underline" href="index.php">New Arrivals</a>
        <a class="hover:underline" href="index.php">Bags</a>
        <a class="hover:underline" href="index.php">Shop All</a>
      </nav>
    </div>

    <div class="flex flex-col max-w-xs">
      <h3 class="uppercase font-bold text-sm tracking-widest border-b border-gray-600 pb-2 mb-6">Company</h3>
      <nav class="flex flex-col space-y-3 text-base font-normal">
        <a class="hover:underline" href="#">About Us</a>
        <a class="hover:underline" href="#">My Account</a>
        <a class="hover:underline" href="#">Contact Us</a>
        <a class="hover:underline" href="index23.php">Shipping Policy</a>
        <a class="hover:underline" href="#">Privacy Policy</a>
        <a class="hover:underline" href="#">Terms of Service</a>
      </nav>
    </div>

    <div class="flex flex-col max-w-xs">
      <h3 class="uppercase font-bold text-sm tracking-widest border-b border-gray-600 pb-2 mb-6">Newsletter</h3>
      <p class="mb-4 text-base font-normal">First access to NEW DROPS.</p>
      <a href="#" class="mb-6 block text-base font-normal underline tracking-wide">STAY IN THE KNOW!</a>
      <form id="newsletterForm" class="flex" novalidate>
        <input type="email" name="email" placeholder="your-email@example.com" required
          class="flex-grow rounded-l-md border border-gray-600 bg-gray-700 px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-600" />
        <button type="submit" class="bg-gray-700 border border-gray-600 rounded-r-md px-6 font-bold text-white hover:bg-gray-600 transition-colors">
          JOIN
        </button>
      </form>
    </div>
  </div>
  <div class="mt-12 text-center text-gray-400 text-xs tracking-widest">
    © Small-Business® 2025
  </div>
</footer>

<!-- JavaScript -->
<script>
  // Live clock
  function updateTime() {
    const now = new Date();
    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12 || 12;
    hours = hours.toString().padStart(2, '0');
    document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds} ${ampm}`;
  }
  setInterval(updateTime, 1000);
  updateTime();

  // Newsletter form
  document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const emailInput = this.email;
    if (emailInput.checkValidity()) {
      alert('Thank you for subscribing! Use promo code FREE10 to get 10% discount.');
      emailInput.value = '';
    } else {
      emailInput.reportValidity();
    }
  });
</script>

</body>
</html>
