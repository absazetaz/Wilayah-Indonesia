import { animate, inView, hover } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (!reducedMotion && window.gsap && window.ScrollTrigger && window.Lenis) {
    gsap.registerPlugin(ScrollTrigger);
    const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener("click", (event) => {
            const target = link.getAttribute("href");
            if (target && target.length > 1) {
                event.preventDefault();
                lenis.scrollTo(target);
            }
        });
    });
}

function pecahJudul(element) {
    if (element.dataset.sudahDipecah === "true") return;
    const parser = new DOMParser();
    const doc = parser.parseFromString(`<div>${element.innerHTML}</div>`, "text/html");
    const root = doc.body.firstElementChild;

    function proses(node) {
        if (node.nodeType === Node.TEXT_NODE) {
            const fragment = document.createDocumentFragment();
            const kata = node.textContent.trim().split(/\s+/).filter(Boolean);
            kata.forEach((item, index) => {
                const wrapper = document.createElement("span");
                wrapper.className = "kata";
                wrapper.innerHTML = `<span class="kata__isi">${item}</span>`;
                fragment.appendChild(wrapper);
                if (index < kata.length - 1) fragment.append(" ");
            });
            node.replaceWith(fragment);
        } else if (node.nodeType === Node.ELEMENT_NODE) {
            Array.from(node.childNodes).forEach(proses);
        }
    }

    Array.from(root.childNodes).forEach(proses);
    element.replaceChildren(...root.childNodes);
    element.dataset.sudahDipecah = "true";
}

function animasiJudul() {
    document.querySelectorAll("[data-split-title]").forEach((element) => {
        pecahJudul(element);
        if (reducedMotion || !window.gsap || !window.ScrollTrigger) return;
        const isi = element.querySelectorAll(".kata__isi");
        gsap.fromTo(isi,
            { yPercent: 110, opacity: 0 },
            {
                yPercent: 0,
                opacity: 1,
                stagger: 0.06,
                duration: 0.8,
                ease: "power3.out",
                scrollTrigger: { trigger: element, start: "top 85%", once: true }
            }
        );
    });
}

function animasiKartu() {
    const cards = [...document.querySelectorAll("[data-card]")];
    cards.forEach((card, index) => {
        if (card.dataset.animasiDihidupkan === "true") return;
        card.dataset.animasiDihidupkan = "true";
        if (reducedMotion) {
            card.style.opacity = "1";
            return;
        }

        inView(card, () => {
            animate(card, { opacity: [0, 1], y: [32, 0] }, {
                duration: 0.65,
                delay: (index % 3) * 0.08,
                easing: "ease-out"
            });
        }, { margin: "0px 0px -10% 0px" });

        hover(card, (element) => {
            animate(element, { y: -6 }, { duration: 0.25 });
            return () => animate(element, { y: 0 }, { duration: 0.25 });
        });
    });
}

window.segarkanAnimasi = function () {
    animasiJudul();
    animasiKartu();
    if (!reducedMotion && window.ScrollTrigger) {
        ScrollTrigger.refresh();
    }
};

window.segarkanAnimasi();
