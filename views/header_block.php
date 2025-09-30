<header class="bg-neutral-900 text-lime-300 border-b-4 border-lime-400 shadow-lg">
  <div class="max-w-4xl mx-auto flex items-center justify-between px-4 py-3">
    
    <!-- Logo / Title -->
    <h1 class="text-2xl font-mono tracking-wider">PHP Calorie Counter
        <!-- <a href="../public/index.php" class="hover:text-lime-100">PHP Calorie Counter</a> -->
    </h1>

    <!-- Nav -->
    <nav class="space-x-6 text-md font-mono">
      <a href="../public/index.php" class="hover:text-lime-100 hover:underline <?= $page === 'search' ? 'underline' : '' ?>">Search</a>
      <a href="../public/bookmarks.php" class="hover:text-lime-100 hover:underline <?= $page === 'bookmarks' ? 'underline' : '' ?>">Bookmarks</a>
      <!-- <a href="#" class="hover:text-lime-100 hover:underline">Log</a> -->
    </nav>
  </div>
</header>
