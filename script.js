function confirmHapus(id) {
    if (confirm("PERINGATAN: Apakah Anda yakin ingin menghapus data barang ini dari gudang?")) {
        window.location.href = "hapus.php?id=" + id;
    }
}


document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const requiredInputs = form.querySelectorAll('input[required]');
            let isValid = true;
            
            requiredInputs.forEach(input => {
                if (!input.value) {
                    isValid = false;
                    input.style.borderColor = 'red';
                } else {
                    input.style.borderColor = '#cbd5e0';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Mohon lengkapi data gudang dengan benar.');
            }
        });
    });
});

        function searchTable() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("barangTable");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[1]; 
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        var tdKode = tr[i].getElementsByTagName("td")[0];
                        if (tdKode) {
                            var txtKode = tdKode.textContent || tdKode.innerText;
                            if (txtKode.toUpperCase().indexOf(filter) > -1) tr[i].style.display = "";
                            else tr[i].style.display = "none";
                        }
                    }
                }       
            }
        }