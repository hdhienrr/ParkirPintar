// Isi yang bisa digeser ke samping (denah dan tabel laporan): menandai sisi yang masih ada isinya.
// Gradasinya digambar CSS lewat kelas ada-kiri dan ada-kanan pada pembungkus .geser.
(function () {
    'use strict';

    for (const bungkus of document.querySelectorAll('.geser')) {
        const gulir = bungkus.firstElementChild;
        const petunjuk = bungkus.parentElement.querySelector('.petunjuk-geser');

        const periksa = () => {
            const sisa = gulir.scrollWidth - gulir.clientWidth;
            // Toleransi 1px: posisi geser bisa pecahan, dan di iPhone bisa melewati ujung sesaat.
            bungkus.classList.toggle('ada-kiri', sisa > 1 && gulir.scrollLeft > 1);
            bungkus.classList.toggle('ada-kanan', sisa > 1 && gulir.scrollLeft < sisa - 1);
            if (petunjuk) petunjuk.hidden = sisa <= 1;
        };

        gulir.addEventListener('scroll', periksa, { passive: true });
        const pengamat = new ResizeObserver(periksa);
        pengamat.observe(gulir);
        pengamat.observe(gulir.firstElementChild);
        periksa();
    }
})();
