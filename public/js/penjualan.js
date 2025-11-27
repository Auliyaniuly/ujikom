document.addEventListener('DOMContentLoaded', function () {
    const subtotalInput = document.getElementById('subtotal');
    const totalHargaHidden = document.getElementById('total_harga');
    const diskonInput = document.getElementById('diskon');
    const totalInput = document.getElementById('total');
    const uangMasukInput = document.getElementById('uang_masuk');
    const kembalianInput = document.getElementById('kembalian');

    function updateTotal() {
        let subtotal = 0;

        document.querySelectorAll('.barang-checkbox').forEach(cb => {
            const id = cb.dataset.id;
            const qtyInput = document.querySelector(`.barang-qty[data-id="${id}"]`);
            const qtyHidden = document.querySelector(`.qty-hidden[data-id="${id}"]`);
            const hiddenId = document.querySelector(`.hidden-id[data-id="${id}"]`);

            let qty = parseInt(qtyInput.value) || 1;
            let harga = parseInt(cb.dataset.harga);

            if (cb.checked) {
                subtotal += harga * qty;
                qtyHidden.value = qty;
                hiddenId.disabled = false;
            } else {
                qtyHidden.value = 0;
                hiddenId.disabled = true;
            }
        });

        subtotalInput.value = subtotal;
        totalHargaHidden.value = subtotal;

        let diskon = parseInt(diskonInput.value) || 0;
        if (diskon < 0) diskon = 0;
        if (diskon > 99) diskon = 99;
        diskonInput.value = diskon;

        let total = subtotal - (subtotal * diskon / 100);
        totalInput.value = Math.round(total);

        let uangMasuk = parseInt(uangMasukInput.value) || 0;
        let kembalian = uangMasuk - total;
        kembalianInput.value = kembalian < 0 ? 0 : kembalian;
    }

    // Checkbox change
    document.querySelectorAll('.barang-checkbox').forEach(cb => {
        const id = cb.dataset.id;
        const qtyInput = document.querySelector(`.barang-qty[data-id="${id}"]`);
        cb.addEventListener('change', () => {
            qtyInput.disabled = !cb.checked;
            updateTotal();
        });
    });

    // Qty input
    document.querySelectorAll('.barang-qty').forEach(qty => {
        qty.addEventListener('input', () => {
            if (qty.value < 1) qty.value = 1;
            updateTotal();
        });
    });

    // Diskon & uang masuk
    diskonInput.addEventListener('input', updateTotal);
    uangMasukInput.addEventListener('input', updateTotal);

    updateTotal();

    document.querySelectorAll('.barang-checkbox').forEach(cb => {
    const id = cb.dataset.id;
    const hiddenId = document.querySelector(`.hidden-id[data-id="${id}"]`);
    cb.addEventListener('change', () => {
        if (cb.checked) {
            hiddenId.value = id; // Kirim id barang sebagai integer
        } else {
            hiddenId.value = ""; // Tidak terkirim
        }
        updateTotal();
    });
});

});
