// Skrip khusus halaman kabupaten.
(function () {
    const grid = document.getElementById("kab-grid");
    if (!grid) return;

    const kartu = Array.from(grid.querySelectorAll(".kab-kartu"));
    const inputCari = document.getElementById("kab-cari");
    const kosong = document.getElementById("kab-kosong");
    const tombolReset = document.getElementById("kab-reset");
    const tombolJenis = Array.from(document.querySelectorAll(".kab-segmen__tombol"));

    const state = { cari: "", jenis: "semua" };

    function render() {
        // Titik pada kode diabaikan: "32.73" dan "3273" sama-sama cocok.
        const kata = state.cari.trim().toLowerCase();
        const tanpaTitik = kata.replace(/\./g, "");
        const angka = /^\d+$/.test(tanpaTitik) ? tanpaTitik : "";
        let tampil = 0;

        kartu.forEach((el) => {
            const cocokJenis = state.jenis === "semua" || el.dataset.jenis === state.jenis;
            const cocokCari =
                kata === "" ||
                el.dataset.nama.includes(kata) ||
                (angka !== "" && el.dataset.kode.startsWith(angka));
            const lolos = cocokJenis && cocokCari;
            el.hidden = !lolos;
            if (lolos) tampil++;
        });

        const adaHasil = tampil > 0;
        grid.hidden = !adaHasil;
        kosong.hidden = adaHasil;

        if (typeof window.segarkanAnimasi === "function") {
            window.segarkanAnimasi();
        }
    }

    function aturTombolAktif() {
        tombolJenis.forEach((tombol) => {
            const aktif = tombol.dataset.jenis === state.jenis;
            tombol.classList.toggle("is-aktif", aktif);
            tombol.setAttribute("aria-pressed", aktif ? "true" : "false");
        });
    }

    inputCari.addEventListener("input", () => {
        state.cari = inputCari.value;
        render();
    });

    tombolJenis.forEach((tombol) => {
        tombol.addEventListener("click", () => {
            state.jenis = tombol.dataset.jenis;
            aturTombolAktif();
            render();
        });
    });

    tombolReset.addEventListener("click", () => {
        state.cari = "";
        state.jenis = "semua";
        inputCari.value = "";
        aturTombolAktif();
        render();
        inputCari.focus();
    });
})();