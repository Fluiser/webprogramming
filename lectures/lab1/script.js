const form = document.getElementById("form");
const input = document.getElementById("input");
const categorySelect = document.getElementById("category");
const todosUL = document.getElementById("todos");
const themeBtn = document.getElementById("themeBtn");

if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
    themeBtn.innerText = "[L] Светлая тема";
}

function toggleTheme() {
    const isDark = document.body.classList.toggle("dark");
    localStorage.setItem("theme", isDark ? "dark" : "light");
    themeBtn.innerText = isDark ? "[L] Светлая тема" : "[D] Тёмная тема";
}

var todos = JSON.parse(localStorage.getItem("todos")) || [];

todos.forEach((todo) => {
    addTodo(todo);
});
updateCounter();

form.addEventListener("submit", (e) => {
    e.preventDefault();
    addTodo();
});

function updateCounter() {
    const counter = document.getElementById("showCounter");
    counter.innerText = `${todos.filter((e) => e.completed).length}/${todos.length}`;
}

function filter_click(type) {
    const todosEl = todosUL.querySelectorAll("li");
    todosEl.forEach((el) => {
        const comp = el.classList.contains("completed");

        el.classList.toggle("hidden", !(type === "all" || (type === "active" && !comp) || (type === "completed" && comp)));
    });
}

const doubleClick = (todoEl, textSpan) => {
    const currentText = textSpan.innerText;

    const input = document.createElement("input");
    input.type = "text";
    input.value = currentText;
    input.classList.add("edit-input");

    todoEl.draggable = false;
    textSpan.innerText = "";
    textSpan.appendChild(input);
    input.focus();

    input.addEventListener("click", (e) => e.stopPropagation());

    const save = () => {
        textSpan.innerText = input.value.trim() || currentText;
        todoEl.draggable = true;
        updateLS();
    };

    input.addEventListener("keydown", (e) => {
        switch (e.key) {
            case "Enter": {
                e.preventDefault();
                save();
            } break;
            case "Escape": {
                textSpan.innerText = currentText;
                todoEl.draggable = true;
            } break;
        }
    });

    input.addEventListener("blur", save);
};

function addTodo(todo) {
    const todoText = todo ? todo.text : input.value.trim();
    const todoCategory = todo ? todo.category || "Project" : categorySelect.value;

    if (todoText) {
        const todoEl = document.createElement("li");
        todoEl.draggable = true;
        todoEl.dataset.category = todoCategory;

        if (todo && todo.completed) {
            todoEl.classList.add("completed");
        }

        const textSpan = document.createElement("span");
        textSpan.classList.add("todo-text");
        textSpan.innerText = todoText;

        const categorySpan = document.createElement("span");
        categorySpan.classList.add("todo-category");
        categorySpan.innerText = todoCategory;

        todoEl.appendChild(textSpan);
        todoEl.appendChild(categorySpan);

        todoEl.addEventListener("dblclick", () => doubleClick(todoEl, textSpan));

        todoEl.addEventListener("click", () => {
            todoEl.classList.toggle("completed");
            updateLS();
        });

        todoEl.addEventListener("contextmenu", (e) => {
            e.preventDefault();
            if (!confirm(`Delete task? "${textSpan.innerText}"?`)) return;

            todoEl.classList.add("removing");
            todoEl.addEventListener("animationend",() => {
                    todoEl.remove();
                    updateLS();
                }, { once: true }
            );
        });

        todoEl.addEventListener("dragstart", () => todoEl.classList.add("dragging"));
        todoEl.addEventListener("dragend", () => {
            todoEl.classList.remove("dragging");
            updateLS();
        });

        todoEl.classList.add("adding");
        todoEl.addEventListener("animationend", () => todoEl.classList.remove("adding"), { once: true } );

        todosUL.appendChild(todoEl);
        input.value = "";
        updateLS();
    }
}

todosUL.addEventListener("dragover", (e) => {
    e.preventDefault();
    const dragging = document.querySelector(".dragging");
    if (!dragging) return;

    const after = getNewPos(todosUL, e.clientY);

    todosUL.insertBefore(dragging, after || undefined)
});

function getNewPos(c, y) {
    const items = [...c.querySelectorAll("li:not(.dragging)")];

    return items.reduce(
        (A, B) => {
            const box = B.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > A.offset) 
                return { offset: offset, element: B };
            
            return A;
        },
        { offset: -Infinity }
    ).element;
}

function updateLS() {
    const todosEl = todosUL.querySelectorAll("li");
    todos = [];

    todosEl.forEach((todoEl) => {
        todos.push({
            text: todoEl.querySelector(".todo-text").innerText,
            category: todoEl.dataset.category,
            completed: todoEl.classList.contains("completed"),
        });
    });

    localStorage.setItem("todos", JSON.stringify(todos));
    updateCounter();
}
