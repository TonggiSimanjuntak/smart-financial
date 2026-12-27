const periode = document.getElementById('periode');
const isi = document.getElementById('isi-riwayat');

function tampilkanPesan(teks) {
    isi.innerHTML = '';
    const sel = isi.insertRow().insertCell();
    sel.colSpan = 6;
    sel.textContent = teks;
}

async function muatRiwayat() {
    const [tahun, bulan] = periode.value.split('-');
    if (!bulan) return;

    tampilkanPesan('Memuat...');

    try {
        const jawaban = await fetch(`/api/riwayat?bulan=${Number(bulan)}&tahun=${tahun}`);
        const hasil = await jawaban.json();

        if (!jawaban.ok) return tampilkanPesan(hasil.pesan);
        if (hasil.data.length === 0) return tampilkanPesan('Belum ada riwayat.');

        isi.innerHTML = '';
        for (const r of hasil.data) {
            const baris = isi.insertRow();
            const kolom = [r.dibuat_pada, r.aksi, r.keterangan_transaksi,
                           r.kolom_diubah, r.nilai_lama, r.nilai_baru];

            for (const nilai of kolom) {
                baris.insertCell().textContent = nilai ?? '-';
            }
        }
    } catch (error) {
        tampilkanPesan('Gagal memuat riwayat.');
    }
}

// Isi otomatis dengan bulan sekarang
const hariIni = new Date();
periode.value = `${hariIni.getFullYear()}-${String(hariIni.getMonth() + 1).padStart(2, '0')}`;

periode.addEventListener('change', muatRiwayat);
muatRiwayat();