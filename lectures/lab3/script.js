const canvas = document.getElementById("canvas");
const toolbox = document.getElementById("toolbox");
const increaseBtn = document.getElementById("increase");
const decreaseBtn = document.getElementById("decrease");
const sizeEl = document.getElementById("size");
const colorEl = document.getElementById("color");
const colorPreview = document.getElementById("colorPreview");
const shapeBtn = document.getElementById("shape");
const eraserBtn = document.getElementById("eraser");
const undoBtn = document.getElementById("undo");
const redoBtn = document.getElementById("redo");
const saveBtn = document.getElementById("save");
const clearBtn = document.getElementById("clear");
const ctx = canvas.getContext("2d");

const bgColor = "#ffffff";
const minSize = 1;
const maxSize = 100;

let size = 15;
let isPressed = false;
let currentColor = "#2563eb";
let isEraser = false;
let brushShape = "round";
let x = undefined;
let y = undefined;

let historyList = [];
let historyStep = -1;

function initCanvas() {
    resizeCanvas(false);
    fillBackground();
    saveState();
    updateColorPreview();
    updateSizeOnScreen();
}

function fillBackground() {
    ctx.fillStyle = bgColor;
    ctx.fillRect(0, 0, canvas.width, canvas.height);
}

function getActiveColor() {
    return isEraser ? bgColor : currentColor;
}

function drawShape(posX, posY) {
    ctx.fillStyle = getActiveColor();

    if (brushShape === "round") {
        ctx.beginPath();
        ctx.arc(posX, posY, size, 0, Math.PI * 2);
        ctx.fill();
    } else {
        ctx.fillRect(posX - size, posY - size, size * 2, size * 2);
    }
}

function drawLine(x1, y1, x2, y2) {
    ctx.beginPath();
    ctx.moveTo(x1, y1);
    ctx.lineTo(x2, y2);
    ctx.strokeStyle = getActiveColor();
    ctx.lineWidth = size * 2;
    ctx.lineCap = brushShape;
    ctx.stroke();
}

function stopDrawing() {
    if (isPressed) {
        isPressed = false;
        x = undefined;
        y = undefined;
        saveState();
    }
}

function changeSize(delta) {
    size += delta;

    if (size > maxSize) {
        size = maxSize;
    }

    if (size < minSize) {
        size = minSize;
    }

    updateSizeOnScreen();
}

function updateSizeOnScreen() {
    sizeEl.innerText = size;
}

function updateColorPreview() {
    colorPreview.innerText = currentColor;
    colorPreview.style.borderBottom = `4px solid ${currentColor}`;
}

function saveState() {
    if (historyStep < historyList.length - 1) {
        historyList = historyList.slice(0, historyStep + 1);
    }

    historyList.push(canvas.toDataURL());
    historyStep++;
}

function restoreState(step) {
    const img = new Image();
    img.src = historyList[step];
    img.onload = () => {
        fillBackground();
        ctx.drawImage(img, 0, 0);
    };
}

function resizeCanvas(preserveDrawing = true) {
    const savedImage = preserveDrawing ? canvas.toDataURL() : null;
    const newWidth = Math.min(window.innerWidth - 40, 800);

    canvas.width = newWidth;
    toolbox.style.width = `${newWidth + 4}px`;
    fillBackground();
    if (savedImage) {
        const img = new Image();
        img.src = savedImage;
        img.onload = () => {
            ctx.drawImage(img, 0, 0);
        };
    }
}

canvas.addEventListener("mousedown", (e) => {
    isPressed = true;
    x = e.offsetX;
    y = e.offsetY;
    drawShape(x, y);
});

canvas.addEventListener("mousemove", (e) => {
    if (isPressed) {
        const x2 = e.offsetX;
        const y2 = e.offsetY;

        drawShape(x2, y2);
        drawLine(x, y, x2, y2);
        x = x2;
        y = y2;
    }
});

canvas.addEventListener("mouseleave", stopDrawing);
window.addEventListener("mouseup", stopDrawing);

increaseBtn.addEventListener("click", () => changeSize(5));
decreaseBtn.addEventListener("click", () => changeSize(-5));

document.addEventListener("keydown", (e) => {
    if (e.key === "+" || e.key === "=") {
        changeSize(5);
    } else if (e.key === "-") {
        changeSize(-5);
    }
});

colorEl.addEventListener("input", (e) => {
    currentColor = e.target.value;
    isEraser = false;
    eraserBtn.classList.remove("active");
    updateColorPreview();
});

shapeBtn.addEventListener("click", () => {
    brushShape = brushShape === "round" ? "square" : "round";
    shapeBtn.innerText = brushShape === "round" ? "●" : "■";
});

eraserBtn.addEventListener("click", () => {
    isEraser = !isEraser;
    eraserBtn.classList.toggle("active", isEraser);
});

undoBtn.addEventListener("click", () => {
    if (historyStep > 0) {
        historyStep--;
        restoreState(historyStep);
    }
});

redoBtn.addEventListener("click", () => {
    if (historyStep < historyList.length - 1) {
        historyStep++;
        restoreState(historyStep);
    }
});

saveBtn.addEventListener("click", () => {
    const link = document.createElement("a");
    link.download = "drawing.png";
    link.href = canvas.toDataURL("image/png");
    link.click();
});

clearBtn.addEventListener("click", () => {
    fillBackground();
    saveState();
});

window.addEventListener("resize", () => resizeCanvas(true));

initCanvas();