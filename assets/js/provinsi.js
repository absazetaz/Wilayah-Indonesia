(function () {
    const grid = document.getElementById("prov-grid");
    if (!grid) return;

    const kartu = Array.from(grid.querySelectorAll(".prov-kartu"));
    const inputCari = document.getElementById("prov-cari");
    const selectUrut = document.getElementById("prov-urut");
    const labelJumlah = document.getElementById("prov-jumlah");
    const kosong = document.getElementById("prov-kosong");
    const judulKosong = document.getElementById("prov-kosong-judul");
    const tombolReset = document.getElementById("prov-reset");
    const chips = Array.from(document.querySelectorAll(".prov-chip"));

    const state = { cari: "", gugus: "semua", urut: "kode" };

    function render() {
        const kata = state.cari.trim().toLowerCase();
        let tampil = 0;

        kartu.forEach((el) => {
            const cocokGugus = state.gugus === "semua" || el.dataset.gugus === state.gugus;
            const cocokCari = kata === "" || el.dataset.nama.includes(kata) || el.dataset.kode.startsWith(kata);
            const lolos = cocokGugus && cocokCari;
            el.hidden = !lolos;
            if (lolos) tampil++;
        });

        const urut = kartu.slice().sort((a, b) =>
            state.urut === "nama"
                ? a.dataset.nama.localeCompare(b.dataset.nama, "id")
                : a.dataset.kode.localeCompare(b.dataset.kode, undefined, { numeric: true })
        );
        urut.forEach((el) => grid.appendChild(el));

        labelJumlah.textContent = String(tampil);

        const adaHasil = tampil > 0;
        grid.hidden = !adaHasil;
        kosong.hidden = adaHasil;
        if (!adaHasil) {
            judulKosong.textContent = kata
                ? "Wilayah tidak ditemukan untuk pencarian ‘" + state.cari.trim() + "’"
                : "Wilayah tidak ditemukan untuk filter ini";
        }

        if (typeof window.segarkanAnimasi === "function") {
            window.segarkanAnimasi();
        }
    }

    function aturChipAktif() {
        chips.forEach((chip) => {
            const aktif = chip.dataset.gugus === state.gugus;
            chip.classList.toggle("is-aktif", aktif);
            chip.setAttribute("aria-pressed", aktif ? "true" : "false");
        });
    }

    inputCari.addEventListener("input", () => {
        state.cari = inputCari.value;
        render();
    });

    chips.forEach((chip) => {
        chip.addEventListener("click", () => {
            state.gugus = chip.dataset.gugus;
            aturChipAktif();
            render();
        });
    });

    selectUrut.addEventListener("change", () => {
        state.urut = selectUrut.value;
        render();
    });

    tombolReset.addEventListener("click", () => {
        state.cari = "";
        state.gugus = "semua";
        inputCari.value = "";
        aturChipAktif();
        render();
        inputCari.focus();
    });

    document.addEventListener("keydown", (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
            event.preventDefault();
            inputCari.focus();
            inputCari.select();
        }
    });
})();