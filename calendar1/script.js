const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

const holidays = [
    "2024-01-01", // New Year's Day
    "2024-04-25", // Public Holiday
    "2024-12-25"  // Christmas
];

const leaveDays = [
    "2024-02-14", // Personal leave
    "2024-06-18"  // Personal leave
];

let date = new Date();
let currentMonth = date.getMonth();
let currentYear = date.getFullYear();

const daysContainer = document.getElementById("days-container");
const monthYear = document.getElementById("month-year");
const prevMonthBtn = document.getElementById("prev-month");
const nextMonthBtn = document.getElementById("next-month");
const eventModal = document.getElementById("event-modal");
const closeModalBtn = document.getElementById("close-modal");
const eventDate = document.getElementById("event-date");
const saveLeaveBtn = document.getElementById("save-leave");

function renderCalendar() {
    daysContainer.innerHTML = "";
    monthYear.innerHTML = `${monthNames[currentMonth]} ${currentYear}`;

    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const lastDate = new Date(currentYear, currentMonth + 1, 0).getDate();

    for (let i = 0; i < firstDay; i++) {
        const emptyDiv = document.createElement("div");
        daysContainer.appendChild(emptyDiv);
    }

    for (let day = 1; day <= lastDate; day++) {
        const dayDiv = document.createElement("div");
        dayDiv.innerHTML = day;

        const currentDate = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

        if (holidays.includes(currentDate)) {
            dayDiv.classList.add("holiday");
            dayDiv.title = "Public Holiday";
        } else if (leaveDays.includes(currentDate)) {
            dayDiv.classList.add("leave-day");
            dayDiv.title = "Personal Leave";
        }

        if (
            day === date.getDate() &&
            currentMonth === date.getMonth() &&
            currentYear === date.getFullYear()
        ) {
            dayDiv.classList.add("current-day");
        }

        dayDiv.addEventListener("click", () => openEventModal(currentDate));
        daysContainer.appendChild(dayDiv);
    }
}

prevMonthBtn.addEventListener("click", () => {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    renderCalendar();
});

nextMonthBtn.addEventListener("click", () => {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    renderCalendar();
});

closeModalBtn.addEventListener("click", closeModal);

function openEventModal(date) {
    eventDate.innerHTML = `${monthNames[currentMonth]} ${date.split('-')[2]}, ${currentYear}`;
    eventModal.style.display = "block";

    saveLeaveBtn.onclick = () => saveLeave(date);
}

function saveLeave(date) {
    if (!leaveDays.includes(date)) {
        leaveDays.push(date);
    }
    closeModal();
    renderCalendar();
}

function closeModal() {
    eventModal.style.display = "none";
}

renderCalendar();
