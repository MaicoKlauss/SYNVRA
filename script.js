const taskForm = document.getElementById("task-form");
const taskList = document.getElementById("task-list");
const addBtn = document.getElementById("add-btn");
const taskSection = document.getElementById("task-section");
const cancelBtn = document.getElementById("cancel-btn");
const notification = document.getElementById("notification");
const notifTaskName = document.getElementById("notif-task");

let allTasks = [];

function showNotification(taskTitle) {
  notifTaskName.textContent = taskTitle;
  notification.classList.add("visible");
  setTimeout(() => notification.classList.remove("visible"), 7000);
}

addBtn.addEventListener("click", () => {
  taskSection.classList.toggle("hidden");
});

cancelBtn.addEventListener("click", () => {
  taskSection.classList.add("hidden");
});

async function fetchTasks() {
  const res = await fetch("get_tasks.php");
  allTasks = await res.json();
  renderTasks(allTasks);
}

async function addTask(e) {
  e.preventDefault();
  const title = document.getElementById("task-title").value.trim();
  const date = document.getElementById("task-date").value;
  const time = document.getElementById("task-time").value;

  if (!title || !date || !time) return alert("Preencha todos os campos!");

  await fetch("add_task.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ title, date, time }),
  });

  taskForm.reset();
  taskSection.classList.add("hidden");
  fetchTasks();
}

async function toggleComplete(id, completed) {
  await fetch("toggle_complete.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id, completed }),
  });
  fetchTasks();
}

async function deleteTask(id) {
  await fetch("delete_task.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id }),
  });
  fetchTasks();
}

async function editTask(task) {
  const title = prompt("Novo título:", task.title);
  const date = prompt("Nova data (AAAA-MM-DD):", task.date);
  const time = prompt("Novo horário (HH:MM):", task.time);

  if (!title || !date || !time) return;

  await fetch("update_task.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id: task.id, title, date, time }),
  });

  fetchTasks();
}

function renderTasks(tasks) {
  taskList.innerHTML = "";
  const now = new Date();

  tasks.forEach((t) => {
    const taskTime = new Date(`${t.date}T${t.time}`);
    const diffMs = taskTime - now;

    const div = document.createElement("div");
    div.classList.add("task-item");

    if (t.completed == 1) {
      div.classList.add("task-completed");
    } else if (diffMs < 0) {
      div.classList.add("task-late");
    }

    div.innerHTML = `
      <div class="task-info">
        <strong>${t.title}</strong>
        <span>${t.date} ${t.time}</span>
      </div>
      <div class="task-actions">
        <button class="complete">${t.completed == 1 ? "Reabrir" : "Concluir"}</button>
        <button class="edit">Editar</button>
        <button class="delete">Excluir</button>
      </div>
    `;

    div.querySelector(".complete").onclick = () => toggleComplete(t.id, t.completed == 1 ? 0 : 1);
    div.querySelector(".edit").onclick = () => editTask(t);
    div.querySelector(".delete").onclick = () => deleteTask(t.id);

    taskList.appendChild(div);
  });
}

// 🔹 Função de alerta de 5 minutos
function checkReminders() {
  const now = new Date();
  allTasks.forEach((t) => {
    const taskTime = new Date(`${t.date}T${t.time}`);
    const diffMs = taskTime - now;
    if (diffMs <= 5 * 60 * 1000 && diffMs > 4.5 * 60 * 1000 && t.completed == 0) {
      showNotification(t.title);
    }
  });
}

// Atualiza a lista e verifica lembretes a cada 30 segundos
setInterval(() => {
  fetchTasks();
  checkReminders();
}, 30000);

taskForm.addEventListener("submit", addTask);
fetchTasks();
