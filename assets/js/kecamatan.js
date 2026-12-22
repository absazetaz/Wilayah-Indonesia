const tabButtons = [...document.querySelectorAll("[data-tab]")];
const panels = {
    kecamatan: document.getElementById("panel-kecamatan"),
    kelurahan: document.getElementById("panel-kelurahan")
};

function pilihTab(tab) {
    tabButtons.forEach((button) => {
        const aktif = button.dataset.tab === tab;
        button.classList.toggle("is-active", aktif);
        button.setAttribute("aria-selected", String(aktif));
    });

    Object.entries(panels).forEach(([nama, panel]) => {
        if (panel) panel.hidden = nama !== tab;
    });

    if (typeof window.segarkanAnimasi === "function") {
        window.segarkanAnimasi();
    }
}

tabButtons.forEach((button) => {
    button.addEventListener("click", () => pilihTab(button.dataset.tab));
});

const breadcrumbVillage = document.querySelector("[data-breadcrumb-village]");
const villageRows = [...document.querySelectorAll("[data-village-row]")];

function aktifkanBaris(baris) {
    villageRows.forEach((item) => item.classList.toggle("is-active", item === baris));
    if (breadcrumbVillage) breadcrumbVillage.textContent = baris.dataset.villageName || "";
}

villageRows.forEach((baris) => {
    baris.addEventListener("click", (event) => {
        if (event.target.closest("[data-copy-code]")) return;
        aktifkanBaris(baris);
    });

    baris.addEventListener("keydown", (event) => {
        if (event.target.closest("[data-copy-code]")) return;
        if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            aktifkanBaris(baris);
        }
    });
});

async function salinTeks(teks) {
    if (navigator.clipboard && typeof navigator.clipboard.writeText === "function") {
        try {
            await navigator.clipboard.writeText(teks);
            return true;
        } catch (error) {
            // Continue with the legacy copy method when clipboard permissions are unavailable.
        }
    }

    const textarea = document.createElement("textarea");
    textarea.value = teks;
    textarea.setAttribute("readonly", "");
    textarea.style.position = "fixed";
    textarea.style.opacity = "0";
    document.body.appendChild(textarea);
    textarea.select();

    let berhasil = false;
    try {
        berhasil = document.execCommand("copy");
    } finally {
        textarea.remove();
    }
    return berhasil;
}

document.querySelectorAll("[data-copy-code]").forEach((button) => {
    button.addEventListener("click", async (event) => {
        event.stopPropagation();
        const label = button.querySelector("span");
        const labelAwal = "Salin Kode";
        const berhasil = await salinTeks(button.dataset.copyCode || "");
        if (label) label.textContent = berhasil ? "Tersalin" : "Gagal Menyalin";
        window.setTimeout(() => {
            if (label) label.textContent = labelAwal;
        }, 1500);
    });
});
