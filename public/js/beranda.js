const periode = document.getElementById('periode');
const pesan = document.getElementById('pesan-beranda');

const rupiah = (angka) => 'Rp ' + Number(angka).toLocaleString('id-ID');

function isiKartu(id, teks) {
    document.getElementById(id).textContent = teks;
}

let grafik = null;

function gambarGrafik(ringkasan) {
    if (grafik) grafik.destroy();   // hapus grafik bulan sebelumnya

    grafik = new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: ['Pemasukan', 'Pengeluaran'],
            datasets: [{
                data: [ringkasan.pemasukan, ringkasan.pengeluaran],
                backgroundColor: ['#16a34a', '#dc2626'],
            }],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });
}

async function muatBeranda() {
    const [tahun, bulan] = periode.value.split('-');
    if (!bulan) return;

    pesan.textContent = '';
    ['pemasukan', 'pengeluaran', 'saldo'].forEach((id) => isiKartu(id, '...'));

    try {
        const jawaban = await fetch(`/api/beranda?bulan=${Number(bulan)}&tahun=${tahun}`);
        const hasil = await jawaban.json();

        if (!jawaban.ok) throw new Error(hasil.pesan);

        isiKartu('pemasukan', rupiah(hasil.ringkasan.pemasukan));
        isiKartu('pengeluaran', rupiah(hasil.ringkasan.pengeluaran));
        isiKartu('saldo', rupiah(hasil.ringkasan.saldo));
        gambarGrafik(hasil.ringkasan);
    } catch (error) {
        ['pemasukan', 'pengeluaran', 'saldo'].forEach((id) => isiKartu(id, '-'));
        pesan.textContent = 'Gagal memuat data.';
    }
}

const hariIni = new Date();
periode.value = `${hariIni.getFullYear()}-${String(hariIni.getMonth() + 1).padStart(2, '0')}`;

periode.addEventListener('change', muatBeranda);
muatBeranda();