<script>

    async function getProducts (value) {
        const res = await fetch(`../public/index.php?action=getproducts&search=${encodeURIComponent(value)}`);
        const data = await res.json();
        // const filtered = data.products.filter(x => x.product_name.includes(value))
        console.log(data)
        renderSuggestions(data);
    }

    // ====================================================================================

    function renderSuggestions (arr) {
        if (document.querySelector('#suggestions li')) {
            document.querySelector('#suggestions').innerHTML = '';
            document.querySelector('#suggestions').classList.add('hidden');
        }
        if (!arr.foods) return;
        const suggestions = arr.foods.map(x => `
<li class="bg-neutral-900 text-lime-300 border-l-2 border-lime-400 p-3 rounded mb-2 font-mono shadow-sm hover:bg-neutral-800 cursor-pointer relative" data-init-quantity="${x.serving_weight_grams}">
  <h3 class="text-lg font-bold mb-1">${x.food_name.toUpperCase()}</h3>
  <div class="text-sm grid grid-cols-2 gap-2">
    <div class="product-kcal">Calories: <span class="font-semibold" data-value="${x.nf_calories}">${x.nf_calories}</span></div>
    <div class="product-sodium">Sodium: <span class="font-semibold" data-value="${x.nf_sodium ?? 0}">${x.nf_sodium ?? 0}</span></div>
    <div class="product-fats">Fats: <span class="font-semibold" data-value="${x.nf_total_fat}">${x.nf_total_fat}</span></div>
    <div class="product-sugars">Sugars: <span class="font-semibold" data-value="${x.nf_sugars ?? 0}">${x.nf_sugars ?? 0}</span></div>
    <div class="product-carbs">Carbs: <span class="font-semibold" data-value="${x.nf_total_carbohydrate}">${x.nf_total_carbohydrate}</span></div>
    <div class="product-chol">Cholesterol: <span class="font-semibold" data-value="${x.nf_cholesterol ?? 0}">${x.nf_cholesterol ?? 0}</span></div>
    <div class="product-protein">Protein: <span class="font-semibold" data-value="${x.nf_protein}">${x.nf_protein}</span></div>
  </div>
  <div class="absolute top-[10px] right-[10px] max-w-[150px] flex flex-col gap-1 items-end quantity-input-box">
    <div class="text-[14px]">Quantity in g</div>
    <input class="bg-[black] text-white max-w-[60px] text-center" type="number" min="0" value="${x.serving_weight_grams}">
    <div class="w-[100px] h-[80px] mt-2">
        <img class="w-full h-full object-contain" src="${x.photo.thumb}">
    </div>
  </div>
</li>
        `).join();
        document.querySelector('#suggestions').insertAdjacentHTML('beforeend', suggestions);
        document.querySelector('#suggestions').classList.remove('hidden');
        reactToQuantityChange();
    }

    // ====================================================================================

    function reactToQuantityChange() {
        const input = document.querySelector('.quantity-input-box input');
        if (!input) return;
        input.removeEventListener('input', recalcValues);
        input.addEventListener('input', recalcValues);
    }

    function recalcValues(e) {
        const el = e.target.closest('li[data-init-quantity]');
        const initQuantity = +el.dataset.initQuantity;
        // grab elements
        const elKcal = el.querySelector('.product-kcal span');
        const elSodium = el.querySelector('.product-sodium span');
        const elFats = el.querySelector('.product-fats span');
        const elSugars = el.querySelector('.product-sugars span');
        const elCarbs = el.querySelector('.product-carbs span');
        const elChol = el.querySelector('.product-chol span');
        const elProtein = el.querySelector('.product-protein span');
        // grab their content
        const initKcal = +elKcal.dataset.value;
        const initSodium = +elSodium.dataset.value;
        const initFats = +elFats.dataset.value;
        const initSugars = +elSugars.dataset.value;
        const initCarbs = +elCarbs.dataset.value;
        const initChol = +elChol.dataset.value;
        const initProtein = +elProtein.dataset.value;
        // grab new quantity
        const newQuantity = +e.target.value;
        if (!newQuantity || !initQuantity) return;
        // calc new val
        elKcal.textContent = ((initKcal / initQuantity) * newQuantity).toFixed(2);
        elSodium.textContent = ((initSodium / initQuantity) * newQuantity).toFixed(2);
        elFats.textContent = ((initFats / initQuantity) * newQuantity).toFixed(2);
        elSugars.textContent = ((initSugars / initQuantity) * newQuantity).toFixed(2);
        elCarbs.textContent = ((initCarbs / initQuantity) * newQuantity).toFixed(2);
        elChol.textContent = ((initChol / initQuantity) * newQuantity).toFixed(2);
        elProtein.textContent = ((initProtein / initQuantity) * newQuantity).toFixed(2);
    }

    // ====================================================================================
    
    if (document.querySelector('#food-input')) {
        const element = document.querySelector('form');
        element.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('> Search food...');
            const inputText = document.querySelector('#food-input').value.trim();
            if (inputText.length > 1) {
                getProducts(inputText);
            }
        })
    }

</script>