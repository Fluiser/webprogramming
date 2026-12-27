if ("serviceWorker" in navigator) {
    window.addEventListener("load", () => {
        navigator.serviceWorker.register("./service-worker.js");
    });
}

let deferredPrompt = null;
const installBanner = document.getElementById("installBanner");
const installBtn = document.getElementById("installBtn");
const closeInstallBtn = document.getElementById("closeInstallBtn");

if (installBanner && !localStorage.getItem("pwaPromptDismissed")) {
    installBanner.classList.remove("install-banner--hidden");
}

window.addEventListener("beforeinstallprompt", (event) => {
    event.preventDefault();
    deferredPrompt = event;
    if (installBanner && !localStorage.getItem("pwaPromptDismissed")) {
        installBanner.classList.remove("install-banner--hidden");
    }
});

if (installBtn) {
    installBtn.addEventListener("click", async () => {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
        }
        if (installBanner) {
            installBanner.classList.add("install-banner--hidden");
        }
    });
}

if (closeInstallBtn) {
    closeInstallBtn.addEventListener("click", () => {
        localStorage.setItem("pwaPromptDismissed", "1");
        if (installBanner) {
            installBanner.classList.add("install-banner--hidden");
        }
    });
}