<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    window.sspDataTableLanguage = function (itemLabel) {
        return {
            processing: 'Memuat data...',
            search: 'Cari:',
            searchPlaceholder: 'Cari ' + itemLabel + '...',
            lengthMenu: 'Tampilkan _MENU_ ' + itemLabel,
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ ' + itemLabel,
            infoEmpty: 'Menampilkan 0 ' + itemLabel,
            infoFiltered: '(disaring dari _MAX_ total ' + itemLabel + ')',
            zeroRecords: 'Tidak ada ' + itemLabel + ' yang cocok.',
            emptyTable: 'Belum ada ' + itemLabel + '.',
            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        };
    };
</script>
