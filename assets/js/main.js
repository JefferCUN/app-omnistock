document.addEventListener('DOMContentLoaded', function() {
    // Lógica para new_sale.php
    const btnAdd = document.getElementById('btn_add_product');
    if (btnAdd) {
        const productSelector = document.getElementById('product_selector');
        const qtySelector = document.getElementById('qty_selector');
        const saleBody = document.getElementById('sale_body');
        const grandTotalEl = document.getElementById('grand_total');
        
        let grandTotal = 0;

        function updateGrandTotal() {
            grandTotal = 0;
            document.querySelectorAll('.row-subtotal').forEach(el => {
                grandTotal += parseFloat(el.dataset.value);
            });
            grandTotalEl.textContent = '$' + grandTotal.toFixed(2);
        }

        btnAdd.addEventListener('click', function() {
            const option = productSelector.options[productSelector.selectedIndex];
            if (!option.value) {
                alert("Seleccione un producto");
                return;
            }
            
            const id = option.value;
            const name = option.dataset.name;
            const price = parseFloat(option.dataset.price);
            const stock = parseInt(option.dataset.stock);
            const qty = parseInt(qtySelector.value);
            
            if (qty > stock) {
                alert("La cantidad (" + qty + ") supera el stock disponible (" + stock + ")");
                return;
            }
            if (qty <= 0) return;

            // Comprobar si ya existe en la tabla (opcional: sumar, por ahora evitamos duplicados o simplemente agregamos fila)
            // Para simplificar, agregamos fila siempre o podríamos sumar si ya existe. Vamos a agregar la fila.
            
            const subtotal = price * qty;
            
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    ${name}
                    <input type="hidden" name="product_id[]" value="${id}">
                </td>
                <td>$${price.toFixed(2)}</td>
                <td>
                    <input type="number" name="quantity[]" value="${qty}" class="form-control" style="width: 80px; padding: 0.2rem;" readonly>
                </td>
                <td class="row-subtotal" data-value="${subtotal}" style="font-weight:600;">$${subtotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-remove-row" style="padding: 0.25rem 0.5rem;">
                        <i class="ph ph-trash"></i>
                    </button>
                </td>
            `;
            
            saleBody.appendChild(tr);
            
            // Restablecer selector
            productSelector.value = '';
            qtySelector.value = 1;
            
            updateGrandTotal();
        });

        // Eliminar fila
        saleBody.addEventListener('click', function(e) {
            if (e.target.closest('.btn-remove-row')) {
                const tr = e.target.closest('tr');
                tr.remove();
                updateGrandTotal();
            }
        });
        
        // Validación antes de submit
        document.getElementById('saleForm').addEventListener('submit', function(e) {
            if (saleBody.children.length === 0) {
                e.preventDefault();
                alert("Debe agregar al menos un producto a la venta.");
            }
        });
    }
});
