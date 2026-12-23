const form = document.getElementById('form-konsultasi');

if (form) {
    const cekGejala = form.querySelectorAll('input[name="gejala[]"]');

    const nilai = (nama) => form.elements[nama].value.trim() || '-';

    function perbarui() {
        document.getElementById('ringkasan-pemilik').textContent =
            `${nilai('nama_pemilik')}, ${nilai('umur_pemilik')}, ${nilai('jk_pemilik')}`;
        document.getElementById('ringkasan-kucing').textContent =
            `${nilai('nama_kucing')}, ${nilai('umur_kucing')}, ${nilai('jk_kucing')}`;

        const daftar = document.getElementById('ringkasan-gejala');
        daftar.innerHTML = '';

        cekGejala.forEach((cek) => {
            const kotak = cek.closest('.gejala').querySelector('.tingkat');
            const radios = kotak.querySelectorAll('input[type="radio"]');
            kotak.style.display = cek.checked ? 'block' : 'none';

            radios.forEach((r) => {
                r.required = cek.checked;          // wajib pilih tingkat jika gejala dicentang
                if (!cek.checked) r.checked = false; // hapus pilihan jika centang dibatalkan
            });

            if (cek.checked) {
                const dipilih = kotak.querySelector('input:checked');
                const li = document.createElement('li');
                li.textContent = `${cek.dataset.nama}: ${dipilih ? dipilih.parentElement.textContent.trim() : 'belum dipilih'}`;
                daftar.appendChild(li);
            }
        });

        if (!daftar.children.length) daftar.innerHTML = '<li>Belum ada gejala</li>';
    }

    form.addEventListener('input', perbarui);
    form.addEventListener('change', perbarui);
    window.addEventListener('pageshow', perbarui); // saat kembali dari halaman hasil

    form.addEventListener('submit', (e) => {
        if (![...cekGejala].some((c) => c.checked)) {
            e.preventDefault();
            alert('Pilih minimal satu gejala.');
        }
    });

    perbarui();
}
