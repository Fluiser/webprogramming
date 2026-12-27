function setCookie(name, value, days = 7) {
    const date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    document.cookie = `${name}=${encodeURIComponent(value)}; expires=${date.toUTCString()}; path=/; SameSite=Lax`;
}

function getCookie(name) {
    const prefix = `${name}=`;
    const parts = document.cookie.split("; ");
    for (const part of parts) {
        if (part.startsWith(prefix)) {
            return decodeURIComponent(part.slice(prefix.length));
        }
    }
    return null;
}

function matchesAllWords(text, query) {
    const words = query.trim().toLowerCase().split(/\s+/).filter(Boolean);
    if (words.length === 0) {
        return true;
    }
    const lowerText = text.toLowerCase();
    return words.every((word) => lowerText.includes(word));
}

async function postAjax(type, extraParams = {}) {
    const body = new URLSearchParams({ type, ...extraParams });
    const response = await fetch(`ajax.php?type=${encodeURIComponent(type)}`, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: body.toString()
    });
    return response.json();
}

function initNicknameSearchPage() {
    const inputEl = document.getElementById("nickQuery");
    const sortEl = document.getElementById("nickSort");
    const searchBtn = document.getElementById("nickSearchBtn");
    const listEl = document.getElementById("nickList");
    const loadMoreBtn = document.getElementById("nickLoadMore");
    const infoEl = document.getElementById("nickInfo");

    let filteredItems = [];
    let renderedCount = 0;
    let isFromCookie = false;
    const batchSize = 10;

    function applySort(items) {
        const copy = [...items];
        if (sortEl.value === "asc") {
            copy.sort((a, b) => a.localeCompare(b, "ru"));
        } else if (sortEl.value === "desc") {
            copy.sort((a, b) => b.localeCompare(a, "ru"));
        }
        return copy;
    }

    function appendBatch() {
        const nextItems = filteredItems.slice(renderedCount, renderedCount + batchSize);
        nextItems.forEach((nick) => {
            const li = document.createElement("li");
            li.className = isFromCookie ? "result-item from-cookie" : "result-item";
            li.textContent = nick;
            listEl.appendChild(li);
        });
        renderedCount += nextItems.length;
        loadMoreBtn.style.display = renderedCount < filteredItems.length ? "inline-block" : "none";
        infoEl.textContent = `Показано ${renderedCount} из ${filteredItems.length}${isFromCookie ? " (загружено из cookies)" : ""}`;
    }

    function renderFresh(items, fromCookieFlag) {
        isFromCookie = fromCookieFlag;
        filteredItems = applySort(items);
        renderedCount = 0;
        listEl.innerHTML = "";
        if (filteredItems.length === 0) {
            listEl.innerHTML = "<li class=\"empty-msg\">Ничего не найдено</li>";
            loadMoreBtn.style.display = "none";
            infoEl.textContent = "Результатов: 0";
            return;
        }
        appendBatch();
    }

    async function performSearch() {
        const query = inputEl.value;
        const data = await postAjax("nickname");
        if (!Array.isArray(data)) {
            infoEl.textContent = data.error || "Ошибка загрузки данных";
            return;
        }
        const matched = data.filter((nick) => matchesAllWords(nick, query));
        renderFresh(matched, false);
        setCookie("lastNickSearch", JSON.stringify({
            query,
            sort: sortEl.value,
            results: filteredItems
        }));
    }

    searchBtn.addEventListener("click", performSearch);
    inputEl.addEventListener("input", performSearch);
    sortEl.addEventListener("change", () => {
        if (filteredItems.length > 0) {
            renderFresh(filteredItems, isFromCookie);
        }
    });
    loadMoreBtn.addEventListener("click", appendBatch);

    const saved = getCookie("lastNickSearch");
    if (saved) {
        try {
            const parsed = JSON.parse(saved);
            inputEl.value = parsed.query || "";
            sortEl.value = parsed.sort || "asc";
            renderFresh(parsed.results || [], true);
        } catch {
            performSearch();
        }
    } else {
        performSearch();
    }
}

function initNewsPage() {
    const queryEl = document.getElementById("newsQuery");
    const sortEl = document.getElementById("newsSort");
    const searchBtn = document.getElementById("newsSearchBtn");
    const listEl = document.getElementById("newsList");
    const paginationEl = document.getElementById("newsPagination");
    const infoEl = document.getElementById("newsInfo");

    const modalBackdrop = document.getElementById("newsModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalDate = document.getElementById("modalDate");
    const modalBody = document.getElementById("modalBody");
    const modalClose = document.getElementById("modalClose");

    const perPage = 5;
    let allNews = [];
    let filteredNews = [];
    let currentPage = 1;
    let isFromCookie = false;

    function sortNews(items) {
        const copy = [...items];
        if (sortEl.value === "dateDesc") {
            copy.sort((a, b) => b.date.localeCompare(a.date));
        } else if (sortEl.value === "dateAsc") {
            copy.sort((a, b) => a.date.localeCompare(b.date));
        } else if (sortEl.value === "titleAsc") {
            copy.sort((a, b) => a.title.localeCompare(b.title, "ru"));
        } else if (sortEl.value === "titleDesc") {
            copy.sort((a, b) => b.title.localeCompare(a.title, "ru"));
        }
        return copy;
    }

    async function openNewsModal(newsId) {
        modalTitle.textContent = "Загрузка...";
        modalDate.textContent = "";
        modalBody.textContent = "Подгружаем полный текст новости...";
        modalBackdrop.classList.add("open");

        const fullItem = await postAjax("news", { id: newsId });
        if (fullItem.error) {
            modalTitle.textContent = "Ошибка";
            modalBody.textContent = fullItem.error;
            return;
        }
        modalTitle.textContent = fullItem.title;
        modalDate.textContent = fullItem.date;
        modalBody.textContent = fullItem.fullText;
    }

    function renderPagination() {
        paginationEl.innerHTML = "";
        const totalPages = Math.ceil(filteredNews.length / perPage);
        if (totalPages <= 1) {
            return;
        }
        for (let page = 1; page <= totalPages; page++) {
            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = page === currentPage ? "page-btn active" : "page-btn";
            btn.textContent = page;
            btn.addEventListener("click", () => {
                currentPage = page;
                renderPage();
            });
            paginationEl.appendChild(btn);
        }
    }

    function renderPage() {
        listEl.innerHTML = "";
        if (filteredNews.length === 0) {
            listEl.innerHTML = "<p class=\"empty-msg\">Новости не найдены</p>";
            paginationEl.innerHTML = "";
            infoEl.textContent = "Найдено новостей: 0";
            return;
        }

        const start = (currentPage - 1) * perPage;
        const pageItems = filteredNews.slice(start, start + perPage);

        pageItems.forEach((item) => {
            const card = document.createElement("article");
            card.className = isFromCookie ? "news-card from-cookie" : "news-card";
            card.innerHTML = `
                <h2>${item.title}</h2>
                <div class="news-date">${item.date}</div>
                <p>${item.shortText}</p>
                <button type="button" class="btn read-more-btn" data-id="${item.id}">Прочитать больше</button>
            `;
            listEl.appendChild(card);
        });

        infoEl.textContent = `Найдено новостей: ${filteredNews.length} (страница ${currentPage})${isFromCookie ? " — восстановлено из cookies" : ""}`;
        renderPagination();
    }

    function applyFilterAndSave(saveToCookie) {
        const query = queryEl.value;
        const matched = allNews.filter((item) =>
            matchesAllWords(`${item.title} ${item.shortText}`, query)
        );
        filteredNews = sortNews(matched);
        currentPage = 1;
        isFromCookie = !saveToCookie;
        renderPage();

        if (saveToCookie) {
            setCookie("lastNewsSearch", JSON.stringify({
                query,
                sort: sortEl.value,
                ids: filteredNews.map((item) => item.id)
            }));
        }
    }

    listEl.addEventListener("click", (e) => {
        const btn = e.target.closest(".read-more-btn");
        if (btn) {
            openNewsModal(btn.dataset.id);
        }
    });

    modalClose.addEventListener("click", () => modalBackdrop.classList.remove("open"));
    modalBackdrop.addEventListener("click", (e) => {
        if (e.target === modalBackdrop) {
            modalBackdrop.classList.remove("open");
        }
    });

    searchBtn.addEventListener("click", () => applyFilterAndSave(true));
    queryEl.addEventListener("input", () => applyFilterAndSave(true));
    sortEl.addEventListener("change", () => applyFilterAndSave(true));

    postAjax("news").then((data) => {
        if (!Array.isArray(data)) {
            infoEl.textContent = data.error || "Ошибка загрузки новостей";
            return;
        }
        allNews = data;
        const saved = getCookie("lastNewsSearch");
        if (saved) {
            try {
                const parsed = JSON.parse(saved);
                queryEl.value = parsed.query || "";
                sortEl.value = parsed.sort || "dateDesc";
                const savedIds = parsed.ids || [];
                filteredNews = sortNews(allNews.filter((item) => savedIds.includes(item.id)));
                isFromCookie = true;
                currentPage = 1;
                renderPage();
                return;
            } catch { }
        }
        filteredNews = sortNews(allNews);
        renderPage();
    });
}

function initSchedulePage() {
    const dateEl = document.getElementById("scheduleDate");
    const weekEl = document.getElementById("scheduleWeek");
    const subjectInput = document.getElementById("filterSubject");
    const searchBtn = document.getElementById("scheduleSearchBtn");
    const courseSelect = document.getElementById("filterCourse");
    const groupSelect = document.getElementById("filterGroup");
    const daySelect = document.getElementById("filterDay");
    const boardEl = document.getElementById("scheduleBoard");

    const dayNames = [
        "Воскресенье", "Понедельник", "Вторник", "Среда",
        "Четверг", "Пятница", "Суббота"
    ];

    const now = new Date();
    const formattedDate = [
        String(now.getDate()).padStart(2, "0"),
        String(now.getMonth() + 1).padStart(2, "0"),
        now.getFullYear()
    ].join(".");

    const startOfYear = new Date(now.getFullYear(), 0, 1);
    const dayOfYear = Math.floor((now - startOfYear) / 86400000) + 1;
    const weekNumber = Math.ceil((dayOfYear + startOfYear.getDay()) / 7);
    const currentWeekType = weekNumber % 2 === 0 ? "lower" : "upper";

    dateEl.textContent = formattedDate;
    weekEl.innerHTML = currentWeekType === "upper" ? "верхняя<br>неделя" : "нижняя<br>неделя";
    weekEl.title = `Порядковый номер недели: ${weekNumber}`;

    let scheduleData = [];
    let bellsMap = {};

    function saveFilters() {
        setCookie("scheduleFilters", JSON.stringify({
            subject: subjectInput.value,
            course: courseSelect.value,
            group: groupSelect.value,
            day: daySelect.value
        }));
    }

    function clearRestoredHighlight() {
        [subjectInput, courseSelect, groupSelect, daySelect].forEach((el) => {
            el.classList.remove("field-restored");
        });
    }

    function renderSchedule() {
        const subjectQuery = subjectInput.value;
        const course = courseSelect.value;
        const group = groupSelect.value;
        const day = daySelect.value;

        const filtered = scheduleData
            .filter((item) => {
                const matchSubject = matchesAllWords(`${item.subject} ${item.teacher}`, subjectQuery);
                const matchCourse = course === "all" || item.course === course;
                const matchGroup = group === "all" || item.group === group;
                const matchDay = day === "all" || item.day === day;
                const matchWeek = item.weekType === "all" || item.weekType === currentWeekType;
                return matchSubject && matchCourse && matchGroup && matchDay && matchWeek;
            })
            .sort((a, b) => a.pair - b.pair);

        boardEl.innerHTML = "";
        if (filtered.length === 0) {
            boardEl.innerHTML = "<p class=\"empty-msg\">На выбранный день и фильтры занятий нет.</p>";
            return;
        }

        filtered.forEach((item) => {
            const bell = bellsMap[item.pair];
            const timeRange = bell ? `(${bell.start} - ${bell.end})` : "";
            const block = document.createElement("div");
            block.className = "lesson-block";
            block.innerHTML = `
                <div class="lesson-card">
                    <div class="lesson-col lesson-col-day">
                        <div>${item.day}</div>
                        <div>${formattedDate}</div>
                    </div>
                    <div class="lesson-col lesson-col-pair">
                        <div>${item.pair} пара</div>
                        <div>${timeRange}</div>
                    </div>
                    <div class="lesson-col lesson-col-subject">
                        <div>${item.subject}</div>
                        <div class="lesson-teacher">${item.teacher}</div>
                    </div>
                    <div class="lesson-room">ауд. ${item.room}</div>
                </div>
                <div class="lesson-details">
                    <strong>${item.lessonType}</strong> · ${item.course} курс, группа ${item.group}<br>
                    ${item.details}
                </div>
            `;
            block.querySelector(".lesson-card").addEventListener("click", () => {
                block.classList.toggle("open");
            });
            boardEl.appendChild(block);
        });
    }

    function handleFilterChange() {
        clearRestoredHighlight();
        saveFilters();
        renderSchedule();
    }

    searchBtn.addEventListener("click", handleFilterChange);
    subjectInput.addEventListener("input", handleFilterChange);
    courseSelect.addEventListener("change", handleFilterChange);
    groupSelect.addEventListener("change", handleFilterChange);
    daySelect.addEventListener("change", handleFilterChange);

    Promise.all([
        fetch("schedule.json").then((r) => r.json()),
        fetch("bells.json").then((r) => r.json())
    ]).then(([schedule, bells]) => {
        scheduleData = schedule;
        bells.forEach((b) => {
            bellsMap[b.pair] = b;
        });

        const todayName = dayNames[now.getDay()];
        daySelect.value = todayName === "Воскресенье" ? "Понедельник" : todayName;

        const saved = getCookie("scheduleFilters");
        if (saved) {
            try {
                const parsed = JSON.parse(saved);
                if (parsed.subject) {
                    subjectInput.value = parsed.subject;
                    subjectInput.classList.add("field-restored");
                }
                if (parsed.course) {
                    courseSelect.value = parsed.course;
                    courseSelect.classList.add("field-restored");
                }
                if (parsed.group) {
                    groupSelect.value = parsed.group;
                    groupSelect.classList.add("field-restored");
                }
                if (parsed.day) {
                    daySelect.value = parsed.day;
                    daySelect.classList.add("field-restored");
                }
            } catch {}
        }

        renderSchedule();
    });
}

document.addEventListener("DOMContentLoaded", () => {
    const page = document.body.dataset.page;
    if (page === "search") {
        initNicknameSearchPage();
    } else if (page === "news") {
        initNewsPage();
    } else if (page === "schedule") {
        initSchedulePage();
    }
});