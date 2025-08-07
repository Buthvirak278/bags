<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign In / Create Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Roboto Mono', monospace;
    }
  </style>
</head>
<body class="bg-white text-black min-h-screen flex flex-col items-center p-6">

  <header id="adminHeader" class="w-full flex justify-end px-6 py-4 border-b border-black hidden">
    <button onclick="toggleAdminPanel()" class="text-2xl hover:text-gray-700">
      <i class="fas fa-user-circle"></i>
    </button>
  </header>

  <div id="adminPanel" class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg transform translate-x-full transition-transform duration-300 z-50 p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-lg font-bold">Admin Profile</h2>
      <button onclick="toggleAdminPanel()" class="text-gray-500 hover:text-black text-xl">&times;</button>
    </div>
    <p class="mb-4"><strong>Username:</strong> Virakbuth</p>
    <p class="mb-4"><strong>Role:</strong> Administrator</p>
    <button onclick="logoutAdmin()" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 w-full">Logout</button>
  </div>

  <div class="relative w-full mb-12 px-4" style="height: 3.5rem;">
    <div class="flex items-center justify-center h-full relative">
      <h1 class="text-base text-center absolute left-1/2 transform -translate-x-1/2">Sign In / Create Account</h1>
    </div>
  </div>

  <main class="flex flex-col md:flex-row gap-12 max-w-6xl w-full justify-center">

    <section class="border border-black max-w-md w-full p-10 flex flex-col items-center">
      <h2 class="text-center text-lg mb-8">Sign In</h2>
      <form id="loginForm" class="w-full flex flex-col gap-6">
        <input id="loginEmail" type="email" placeholder="Email Address*" required class="border border-black px-4 py-3" />
        <input id="loginPassword" type="password" placeholder="Password*" required class="border border-black px-4 py-3" />
        <button type="submit" class="bg-black text-white font-semibold tracking-widest py-3">SIGN IN</button>
      </form>
      <p class="mt-8 text-center text-sm cursor-pointer hover:underline" onclick="showForgot()">Forgot Your Password?</p>
      <div class="mt-6 flex gap-4">
        <!-- Any additional buttons or social login can go here -->
      </div>
    </section>

    <section class="border border-black max-w-md w-full p-10 flex flex-col items-center">
      <h2 class="text-center text-lg mb-8">Create An Account</h2>
      <form id="registerForm" class="w-full flex flex-col gap-6">
        <input id="regName" type="text" placeholder="Full Name*" required class="border border-black px-4 py-3" />
        <input id="regEmail" type="email" placeholder="Email Address*" required class="border border-black px-4 py-3" />
        <input id="regPassword" type="password" placeholder="Password*" required class="border border-black px-4 py-3" />
        <input id="regConfirm" type="password" placeholder="Confirm Password*" required class="border border-black px-4 py-3" />
        <button type="submit" class="border border-black font-bold tracking-widest py-3">CREATE AN ACCOUNT</button>
      </form>
    </section>

  </main>

  <div id="forgotModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-6 hidden">
    <div class="bg-white p-8 max-w-md w-full rounded-lg shadow-lg">
      <h2 class="text-xl mb-6">Reset Password</h2>
      <form id="forgotForm" class="flex flex-col gap-4">
        <input id="forgotEmail" type="email" placeholder="Enter your email" required class="border border-gray-400 px-4 py-2" />
        <div class="flex justify-between">
          <button type="button" onclick="hideForgot()" class="border border-gray-400 px-4 py-2">Cancel</button>
          <button type="submit" class="bg-black text-white px-4 py-2">Reset Password</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
  
  <footer class="w-full mt-20 px-6 py-10 md:px-20 md:py-14 bg-white border-t border-black">
    <div class="flex flex-col md:flex-row md:justify-between items-center gap-6">
      <form class="flex border border-black w-full max-w-sm h-12 items-center px-4 rounded" onsubmit="event.preventDefault(); alert('Subscribed!');">
        <input type="email" placeholder="Subscribe to our newsletter..." required class="flex-grow text-sm text-gray-600 placeholder-gray-400 outline-none bg-transparent" />
        <button type="submit" class="text-black text-xl hover:text-gray-700">
          <i class="fas fa-chevron-right"></i>
        </button>
      </form>
      <div class="flex gap-6 justify-center">
        <label class="flex items-center gap-2 text-xs cursor-pointer">
          <input type="checkbox" class="w-4 h-4 border border-black accent-black" /> Women
        </label>
        <label class="flex items-center gap-2 text-xs cursor-pointer">
          <input type="checkbox" class="w-4 h-4 border border-black accent-black" /> Men
        </label>
        <label class="flex items-center gap-2 text-xs cursor-pointer">
          <input type="checkbox" class="w-4 h-4 border border-black accent-black" /> Both
        </label>
      </div>
      <div class="flex items-center gap-4">
        <span class="font-semibold text-sm">Follow Us</span>
        <a href="#" class="text-2xl hover:text-gray-600"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="text-2xl hover:text-gray-600"><i class="fab fa-instagram"></i></a>
        <a href="#" class="text-2xl hover:text-gray-600"><i class="fab fa-tiktok"></i></a>
      </div>
    </div>
    <hr class="border-black my-10" />
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 text-sm">
      <div>
        <h3 class="font-bold text-xs mb-4 uppercase">Shopping With Us</h3>
        <ul class="space-y-2">
          <li><a href="#" class="hover:underline">My Account</a></li>
          <li><a href="#" class="hover:underline">Delivery</a></li>
          <li><a href="#" class="hover:underline">Returns & Refunds</a></li>
          <li><a href="#" class="hover:underline">Size Guide</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-bold text-xs mb-4 uppercase">Customer Care</h3>
        <ul class="space-y-2">
          <li><a href="#" class="hover:underline">Contact Us</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-bold text-xs mb-4 uppercase">About Us</h3>
        <ul class="space-y-2">
          <li><a href="#" class="hover:underline">Careers</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-bold text-xs mb-4 uppercase">Accepted Payment Methods</h3>
        <img src="https://pedroshoes.com.kh/cdn/shop/files/FooterLogos_withBG__x3_1e02407c-6f80-4389-a75d-82e53234bae9_720x.png?v=1644822311" alt="Payments" class="h-6" />
      </div>
    </div>
  </footer>

  <script>
    // Utility functions for users
    function getUsers() {
      return JSON.parse(localStorage.getItem('users') || '[]');
    }

    function saveUsers(users) {
      localStorage.setItem('users', JSON.stringify(users));
    }

    function setLoggedInUser(email) {
      localStorage.setItem('loggedInUser', email);
    }

    // Toggle Admin Panel visibility
    function toggleAdminPanel() {
      const adminPanel = document.getElementById('adminPanel');
      adminPanel.classList.toggle('translate-x-full');
    }

    function logoutAdmin() {
      alert("Admin logged out.");
      toggleAdminPanel();
    }

    // Forgot password modal
    function showForgot() {
      document.getElementById('forgotModal').classList.remove('hidden');
    }

    function hideForgot() {
      document.getElementById('forgotModal').classList.add('hidden');
    }

    // Login form submit
    document.getElementById("loginForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const email = document.getElementById("loginEmail").value.trim().toLowerCase();
      const password = document.getElementById("loginPassword").value;

      const users = getUsers();
      const user = users.find(u => u.email === email);

      if (!user) {
        alert("User not found. Please register first.");
        return;
      }

      if (user.password !== password) {
        alert("Incorrect password.");
        return;
      }

      setLoggedInUser(email);
      alert(`Welcome back, ${user.name}!`);

      // Redirect to homepage
      window.location.href = "indexhome.php";
    });

    // Register form submit
    document.getElementById("registerForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const name = document.getElementById("regName").value.trim();
      const email = document.getElementById("regEmail").value.trim().toLowerCase();
      const password = document.getElementById("regPassword").value;
      const confirm = document.getElementById("regConfirm").value;

      if (password !== confirm) {
        alert("Passwords do not match!");
        return;
      }

      if (password.length < 6) {
        alert("Password should be at least 6 characters long.");
        return;
      }

      let users = getUsers();
      if (users.find(u => u.email === email)) {
        alert("Email is already registered.");
        return;
      }

      users.push({ name, email, password });
      saveUsers(users);

      alert("Account created successfully! You can now sign in.");
      this.reset();
    });

    // Forgot password form submit
    document.getElementById("forgotForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const email = document.getElementById("forgotEmail").value.trim().toLowerCase();
      const users = getUsers();
      const user = users.find(u => u.email === email);

      if (!user) {
        alert("Email not found.");
      } else {
        alert(`Password reset link sent to ${email} (demo).`);
      }
      hideForgot();
    });
  </script>

</body>
</html>
