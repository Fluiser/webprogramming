function initTimer() {
    const displayEl = document.getElementById("timerDisplay");
    const minInput = document.getElementById("timerMinutes");
    const secInput = document.getElementById("timerSeconds");
    const startBtn = document.getElementById("timerStart");
    const pauseBtn = document.getElementById("timerPause");
    const resetBtn = document.getElementById("timerReset");
    const statusEl = document.getElementById("timerStatus");

    let remainingSeconds = 60;
    let intervalId = null;

    function renderTime() {
        const mins = String(Math.floor(remainingSeconds / 60)).padStart(2, "0");
        const secs = String(remainingSeconds % 60).padStart(2, "0");
        displayEl.textContent = `${mins}:${secs}`;
    }

    function readInputs() {
        const mins = Math.max(0, parseInt(minInput.value, 10) || 0);
        const secs = Math.min(59, Math.max(0, parseInt(secInput.value, 10) || 0));
        remainingSeconds = mins * 60 + secs;
        renderTime();
    }

    function stopInterval() {
        if (intervalId !== null) {
            clearInterval(intervalId);
            intervalId = null;
        }
    }

    startBtn.addEventListener("click", () => {
        if (intervalId !== null) {
            return;
        }
        if (remainingSeconds <= 0) {
            readInputs();
        }
        if (remainingSeconds <= 0) {
            statusEl.textContent = "Укажите время больше 0.";
            return;
        }

        statusEl.textContent = "Таймер запущен.";
        intervalId = setInterval(() => {
            remainingSeconds--;
            renderTime();
            if (remainingSeconds <= 0) {
                stopInterval();
                statusEl.textContent = "Время вышло!";
            }
        }, 1000);
    });

    pauseBtn.addEventListener("click", () => {
        stopInterval();
        statusEl.textContent = "Пауза.";
    });

    resetBtn.addEventListener("click", () => {
        stopInterval();
        readInputs();
        statusEl.textContent = "";
    });

    minInput.addEventListener("change", () => {
        stopInterval();
        readInputs();
    });

    secInput.addEventListener("change", () => {
        stopInterval();
        readInputs();
    });

    renderTime();
}

function initAccordion() {
    const listEl = document.getElementById("accordionList");
    const sortAscBtn = document.getElementById("sortAsc");
    const sortDescBtn = document.getElementById("sortDesc");

    function sortItems(direction) {
        const items = Array.from(listEl.querySelectorAll(".accordion-item"));
        items.sort((a, b) => {
            const titleA = a.dataset.title.toLowerCase();
            const titleB = b.dataset.title.toLowerCase();
            return direction === "asc"
                ? titleA.localeCompare(titleB, "ru")
                : titleB.localeCompare(titleA, "ru");
        });
        items.forEach((item) => listEl.appendChild(item));
    }

    listEl.addEventListener("click", (e) => {
        const item = e.target.closest(".accordion-item");
        if (!item) {
            return;
        }

        if (e.target.classList.contains("move-up")) {
            e.stopPropagation();
            const prev = item.previousElementSibling;
            if (prev) {
                listEl.insertBefore(item, prev);
            }
            return;
        }

        if (e.target.classList.contains("move-down")) {
            e.stopPropagation();
            const next = item.nextElementSibling;
            if (next) {
                listEl.insertBefore(next, item);
            }
            return;
        }

        if (e.target.closest(".accordion-header")) {
            item.classList.toggle("open");
        }
    });

    sortAscBtn.addEventListener("click", () => sortItems("asc"));
    sortDescBtn.addEventListener("click", () => sortItems("desc"));
}

function initSlider() {
    const slides = Array.from(document.querySelectorAll(".slide"));
    const prevBtn = document.getElementById("sliderPrev");
    const nextBtn = document.getElementById("sliderNext");
    const dotsContainer = document.getElementById("sliderDots");

    let currentIndex = 0;

    function createDots() {
        slides.forEach((_, idx) => {
            const dot = document.createElement("button");
            dot.type = "button";
            dot.className = "slider-dot";
            dot.setAttribute("aria-label", `Слайд ${idx + 1}`);
            dot.addEventListener("click", () => showSlide(idx));
            dotsContainer.appendChild(dot);
        });
    }

    function showSlide(index) {
        currentIndex = (index + slides.length) % slides.length;
        const dots = dotsContainer.querySelectorAll(".slider-dot");

        slides.forEach((slide, idx) => {
            slide.classList.toggle("active", idx === currentIndex);
        });

        dots.forEach((dot, idx) => {
            dot.classList.toggle("active", idx === currentIndex);
        });
    }

    prevBtn.addEventListener("click", () => showSlide(currentIndex - 1));
    nextBtn.addEventListener("click", () => showSlide(currentIndex + 1));

    createDots();
    showSlide(0);
}

function initTabs() {
    const tabsNav = document.getElementById("tabsNav");
    const tabButtons = tabsNav.querySelectorAll(".tab-btn");
    const tabPanels = document.querySelectorAll(".tab-panel");

    tabsNav.addEventListener("click", (e) => {
        const btn = e.target.closest(".tab-btn");
        if (!btn) {
            return;
        }

        const targetId = btn.dataset.tab;
        tabButtons.forEach((b) => b.classList.toggle("active", b === btn));
        tabPanels.forEach((p) => p.classList.toggle("active", p.id === targetId));
    });
}

function initTodo() {
    const formEl = document.getElementById("todoForm");
    const inputEl = document.getElementById("todoInput");
    const listEl = document.getElementById("todoList");

    function addTask(text) {
        const li = document.createElement("li");
        li.className = "todo-item";

        const span = document.createElement("span");
        span.className = "todo-text";
        span.textContent = text;
        span.addEventListener("click", () => li.classList.toggle("done"));

        const deleteBtn = document.createElement("button");
        deleteBtn.type = "button";
        deleteBtn.className = "todo-delete";
        deleteBtn.textContent = "✕";
        deleteBtn.addEventListener("click", () => li.remove());

        li.appendChild(span);
        li.appendChild(deleteBtn);
        listEl.appendChild(li);
    }

    formEl.addEventListener("submit", (e) => {
        e.preventDefault();
        const taskText = inputEl.value.trim();
        if (taskText !== "") {
            addTask(taskText);
            inputEl.value = "";
        }
    });
}

function initRandomGenerator() {
    const minEl = document.getElementById("randMin");
    const maxEl = document.getElementById("randMax");
    const btnEl = document.getElementById("randBtn");
    const resultEl = document.getElementById("randResult");

    btnEl.addEventListener("click", () => {
        const min = parseInt(minEl.value, 10);
        const max = parseInt(maxEl.value, 10);

        if (Number.isNaN(min) || Number.isNaN(max)) {
            resultEl.textContent = "Введите числа";
            return;
        }

        if (min > max) {
            resultEl.textContent = "Минимум > максимума";
            return;
        }

        const value = Math.floor(Math.random() * (max - min + 1)) + min;
        resultEl.textContent = value;
    });
}

function initDropdown() {
    const dropdownEl = document.getElementById("dropdown");
    const toggleBtn = document.getElementById("dropdownToggle");
    const menuEl = document.getElementById("dropdownMenu");
    const statusEl = document.getElementById("dropdownStatus");

    toggleBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdownEl.classList.toggle("open");
    });

    menuEl.addEventListener("click", (e) => {
        const item = e.target.closest(".dropdown-item");
        if (!item) {
            return;
        }
        const value = item.dataset.value;
        toggleBtn.textContent = `${value} ▾`;
        statusEl.textContent = `Выбрано: ${value}`;
        dropdownEl.classList.remove("open");
    });

    document.addEventListener("click", (e) => {
        if (!dropdownEl.contains(e.target)) {
            dropdownEl.classList.remove("open");
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initTimer();
    initAccordion();
    initSlider();
    initTabs();
    initTodo();
    initRandomGenerator();
    initDropdown();
});