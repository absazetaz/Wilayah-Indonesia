const tabSimulator = [...document.querySelectorAll("[data-simulator-tab]")];
const panelSimulator = [...document.querySelectorAll("[data-simulator-panel]")];

document.querySelectorAll("h1, h2").forEach((judul) => {
    judul.setAttribute("data-split-title", "");
});

if (typeof window.segarkanAnimasi === "function") {
    window.segarkanAnimasi();
}

function pilihTabSimulator(namaTab) {
    tabSimulator.forEach((tab) => {
        const aktif = tab.dataset.simulatorTab === namaTab;
        tab.classList.toggle("is-active", aktif);
        tab.setAttribute("aria-selected", aktif ? "true" : "false");
    });

    panelSimulator.forEach((panel) => {
        panel.hidden = panel.dataset.simulatorPanel !== namaTab;
    });

    document.querySelectorAll("[data-simulator-panel='empty'] h2").forEach((judul) => {
        judul.setAttribute("data-split-title", "");
    });

    if (typeof window.segarkanAnimasi === "function") {
        window.segarkanAnimasi();
    }
}

tabSimulator.forEach((tab) => {
    tab.addEventListener("click", () => {
        pilihTabSimulator(tab.dataset.simulatorTab);
    });
});
