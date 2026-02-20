(function(){
    const state = { products: [], divisions: [], categories: [] };

    function fetchAll(urls){
        if (urls.productsUrl) fetch(urls.productsUrl).then(r=>r.json()).then(d=>state.products=d).catch(()=>{});
        if (urls.divisionsUrl) fetch(urls.divisionsUrl).then(r=>r.json()).then(d=>state.divisions=d).catch(()=>{});
        if (urls.categoriesUrl) fetch(urls.categoriesUrl).then(r=>r.json()).then(d=>state.categories=d).catch(()=>{});
    }

    function attachDivisionAutocompleteTo(inputSelector, idSelector, suggestionsSelector){
        const input = document.querySelector(inputSelector);
        const hid = document.querySelector(idSelector);
        const box = document.querySelector(suggestionsSelector);
        if (!input) return;
        input.addEventListener('input', function(){
            const q = this.value.toLowerCase().trim();
            box.innerHTML = '';
            if (!q) { box.classList.add('hidden'); if(hid) hid.value=''; return; }
            const matches = (state.divisions||[]).filter(d => (d.code||d.name||'').toLowerCase().includes(q));
            matches.forEach(m => {
                const div = document.createElement('div');
                div.className = 'px-2 py-1 hover:bg-gray-100 cursor-pointer';
                div.textContent = (m.code? (m.code+' - ') : '') + m.name;
                div.dataset.id = m.id; div.dataset.name = m.name;
                div.addEventListener('click', function(){ input.value = this.dataset.name; if(hid) hid.value = this.dataset.id; box.classList.add('hidden'); });
                box.appendChild(div);
            });
            box.classList.toggle('hidden', matches.length===0);
        });
        input.addEventListener('blur', function(){ setTimeout(()=> box.classList.add('hidden'), 150); });
    }

    function attachCategoryAutocompleteTo(inputSelector, idSelector, suggestionsSelector){
        const input = document.querySelector(inputSelector);
        const hid = document.querySelector(idSelector);
        const box = document.querySelector(suggestionsSelector);
        if (!input) return;
        input.addEventListener('input', function(){
            const q = this.value.toLowerCase().trim();
            box.innerHTML = '';
            if (!q) { box.classList.add('hidden'); if(hid) hid.value=''; return; }
            const matches = (state.categories||[]).filter(c => (c.code||c.name||'').toLowerCase().includes(q));
            matches.forEach(m => {
                const div = document.createElement('div');
                div.className = 'px-2 py-1 hover:bg-gray-100 cursor-pointer';
                div.textContent = (m.code? (m.code+' - ') : '') + m.name;
                div.dataset.id = m.id; div.dataset.name = m.name;
                div.addEventListener('click', function(){ input.value = this.dataset.name; if(hid) hid.value = this.dataset.id; box.classList.add('hidden'); });
                box.appendChild(div);
            });
            box.classList.toggle('hidden', matches.length===0);
        });
        input.addEventListener('blur', function(){ setTimeout(()=> box.classList.add('hidden'), 150); });
    }

    function attachProductAutocompleteTo(inputEl){
        if (!inputEl) return;
        const input = inputEl;
        const row = input.closest('.item-row');
        const suggestions = row.querySelector('.product-suggestions');
        const idx = input.dataset.index || 0;
        const hidId = row.querySelector('input[name="items['+idx+'][product_id]"]');
        input.addEventListener('input', function(){
            const q = this.value.toLowerCase().trim();
            suggestions.innerHTML = '';
            if (!q) { suggestions.classList.add('hidden'); return; }
            const matches = (state.products||[]).filter(p => ((p.code||p.name||'').toLowerCase().includes(q)));
            matches.forEach(p => {
                const div = document.createElement('div');
                div.className = 'px-2 py-1 hover:bg-gray-100 cursor-pointer';
                div.textContent = (p.code? (p.code+' - ') : '') + p.name;
                div.dataset.id = p.id; div.dataset.code = p.code; div.dataset.name = p.name;
                div.dataset.unitId = p.unit_id; div.dataset.unitName = p.unit_name;
                div.dataset.currencyId = p.currency_id; div.dataset.currencyName = p.currency_name;
                div.dataset.currencyCode = p.currency_code; div.dataset.currencySymbol = p.currency_symbol;
                div.dataset.currencyRate = p.currency_rate; div.dataset.price = p.price;
                div.addEventListener('click', function(){
                    input.value = this.dataset.code ? (this.dataset.code + ' - ' + this.dataset.name) : this.dataset.name;
                    if (hidId) hidId.value = this.dataset.id;
                    row.querySelector('input[name="items['+idx+'][product_code]"]').value = this.dataset.code || '';
                    row.querySelector('input[name="items['+idx+'][product_name]"]').value = this.dataset.name || '';
                    row.querySelector('input[name="items['+idx+'][unit_id]"]').value = this.dataset.unitId || '';
                    row.querySelector('input[name="items['+idx+'][unit_name]"]').value = this.dataset.unitName || '';
                    row.querySelector('input[name="items['+idx+'][currency_id]"]').value = this.dataset.currencyId || '';
                    row.querySelector('input[name="items['+idx+'][currency_name]"]').value = this.dataset.currencyName || '';
                    row.querySelector('input[name="items['+idx+'][currency_code]"]').value = this.dataset.currencyCode || '';
                    row.querySelector('input[name="items['+idx+'][currency_symbol]"]').value = this.dataset.currencySymbol || '';
                    row.querySelector('input[name="items['+idx+'][currency_rate]"]').value = this.dataset.currencyRate || '';
                    row.querySelector('input[name="items['+idx+'][product_price]"]').value = this.dataset.price || '';
                    row.querySelector('.unit-name').textContent = this.dataset.unitName || '';
                    row.querySelector('.price-display').textContent = this.dataset.price || '';
                    row.querySelector('.currency-display').textContent = this.dataset.currencyCode ? (this.dataset.currencyCode + ' ' + (this.dataset.currencySymbol||'')) : '';
                    suggestions.classList.add('hidden');
                });
                suggestions.appendChild(div);
            });
            suggestions.classList.toggle('hidden', matches.length===0);
        });
        input.addEventListener('blur', function(){ setTimeout(()=> suggestions.classList.add('hidden'), 150); });
    }

    function attachProductAutocompleteToExisting(){
        document.querySelectorAll('.product-autocomplete').forEach((inp, idx)=>{ inp.dataset.index = idx; attachProductAutocompleteTo(inp); });
    }

    function init(config){
        fetchAll(config.urls || {});
        // attach division/category autocompletes if present
        attachDivisionAutocompleteTo('#division-input', '#division-id', '#division-suggestions');
        attachCategoryAutocompleteTo('#category-input', '#category-id', '#category-suggestions');
        // attach to existing product inputs after slight delay to allow products to load
        const wait = setInterval(()=>{
            if (state.products && state.products.length>=0) {
                attachProductAutocompleteToExisting();
                clearInterval(wait);
            }
        },100);
        // add / remove row handlers (cloning last row, reindexing, and attaching autocomplete)
        function reindexRows(){
            const tbody = document.getElementById('items-tbody');
            if (!tbody) return;
            tbody.querySelectorAll('.item-row').forEach((row, i)=>{
                // update row number cell
                const numberCell = row.querySelector('td:first-child');
                if (numberCell) numberCell.textContent = (i+1);
                // update product input dataset index
                const prod = row.querySelector('.product-autocomplete');
                if (prod) prod.dataset.index = i;
                // update all name attributes like items[<n>][...]
                row.querySelectorAll('[name]').forEach(inp=>{
                    inp.name = inp.name.replace(/items\[\d+\]/, 'items['+i+']');
                });
            });
        }

        function addNewRow(){
            const tbody = document.getElementById('items-tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('.item-row');
            const last = rows[rows.length-1];
            if (!last) return;
            const clone = last.cloneNode(true);
            // clear values in clone
            clone.querySelectorAll('input[type="text"], input[type="hidden"], input[type="date"], input[type="number"]').forEach(inp=>{
                // preserve hidden product fields structure but clear values
                inp.value = '';
            });
            // set default quantity if present
            const qtyInp = clone.querySelector('.input-qty'); if (qtyInp) qtyInp.value = 1;
            // clear visible displays
            const unitName = clone.querySelector('.unit-name'); if (unitName) unitName.textContent = '';
            const priceDisplay = clone.querySelector('.price-display'); if (priceDisplay) priceDisplay.textContent = '';
            const currencyDisplay = clone.querySelector('.currency-display'); if (currencyDisplay) currencyDisplay.textContent = '';
            // clear product input text
            const prodInput = clone.querySelector('.product-autocomplete'); if (prodInput) prodInput.value = '';
            tbody.appendChild(clone);
            reindexRows();
            // attach autocomplete to the new product input
            const newProd = clone.querySelector('.product-autocomplete');
            if (newProd) attachProductAutocompleteTo(newProd);
            // ensure remove buttons work
        }

        function removeRow(row){
            const tbody = document.getElementById('items-tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('.item-row');
            if (rows.length<=1) return; // keep at least one row
            row.remove();
            reindexRows();
        }

        // delegate click for add and remove buttons
        document.addEventListener('click', function(e){
            const addBtn = e.target.closest('.add-row');
            if (addBtn) { e.preventDefault(); addNewRow(); return; }
            const remBtn = e.target.closest('.remove-row');
            if (remBtn) { e.preventDefault(); const row = remBtn.closest('.item-row'); if (row) removeRow(row); }
        });
    }

    window.PRAutocomplete = { init };
})();
