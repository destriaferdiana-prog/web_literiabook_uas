// Beri label pada setiap sel tabel agar tabel bisa tampil sebagai kartu di layar kecil
(function () {
    function labelTabel() {
        document.querySelectorAll('.table').forEach(function (tbl) {
            var judul = Array.prototype.map.call(tbl.querySelectorAll('thead th'), function (th) {
                return th.textContent.trim();
            });
            tbl.querySelectorAll('tbody tr').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) {
                    if (td.colSpan > 1 || !judul[i]) { return; }
                    td.setAttribute('data-label', judul[i]);
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', labelTabel);
    } else {
        labelTabel();
    }
})();