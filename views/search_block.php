<form class="max-w-2xl mx-auto mt-12 px-4" id="food-search-form">

  <!-- <label for="food-input" class="block text-lime-300 font-mono mb-2 text-xl">Search food:</label> -->
  <h2 class="<?= $big_title_styles ?>">Search food</h2>

  <div class="relative">
    <div class="flex gap-4">
        <input 
          type="text" 
          id="food-input" 
          name="food" 
          placeholder="Type a food name..." 
          class="w-full px-4 py-2 bg-neutral-800 text-lime-300 font-mono border-2 border-lime-400 rounded focus:outline-none focus:ring-2 focus:ring-lime-300"
          autocomplete="off"
          autofocus="true"
        />
        <button class="px-4 py-2 bg-lime-400 text-neutral-900 font-mono rounded hover:bg-lime-300 transition">Search</button>
    </div>

    <!-- Suggestion dropdown -->
    <ul id="suggestions" class="absolute z-10 w-full mt-5 bg-neutral-800 border border-lime-400 rounded max-h-60 overflow-y-auto hidden">
      <!-- Dynamically populated via JS -->
    </ul>
  </div>
  
  <!-- <div class="mt-3 flex items-center space-x-4">
    <input 
      type="number" 
      id="quantity" 
      name="quantity" 
      min="1" 
      placeholder="Quantity (g/ml)" 
      class="w-32 px-3 py-2 bg-neutral-800 text-lime-300 font-mono border-2 border-lime-400 rounded focus:outline-none focus:ring-2 focus:ring-lime-300"
    />
    <button type="submit" class="px-4 py-2 bg-lime-400 text-neutral-900 font-mono rounded hover:bg-lime-300 transition">Calculate</button>
  </div> -->
</form>