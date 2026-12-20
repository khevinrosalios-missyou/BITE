const sidebar = document.getElementById("sidebar");
const toastElement = document.getElementById("toast");
const showToast = (message) => {
  toastElement.textContent = message;
  toastElement.classList.add("show");
  setTimeout(() => toastElement.classList.remove("show"), 2600);
};

document.getElementById("todayDate").textContent =
  new Date().toLocaleDateString("en-PH", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });

document.getElementById("menuButton").addEventListener("click", () => {
  sidebar.classList.toggle("sidebar-open");
});

document.querySelectorAll(".search-input").forEach((input) => {
  input.addEventListener("input", () => {
    const query = input.value.toLowerCase();
    const tableBody = input.closest(".panel").querySelector("tbody");
    if (tableBody) {
      tableBody.querySelectorAll("tr").forEach((row) => {
        row.hidden = !row.textContent.toLowerCase().includes(query);
      });
    }
  });
});

document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    showToast("Demo only: connect this form to PHP and MySQL to save records.");
  });
});

document.addEventListener("click", (event) => {
  const button = event.target.closest("[data-action], [data-modal]");
  if (!button) return;
  const action = button.dataset.action || `open ${button.dataset.modal} form`;
  showToast(
    `${action.charAt(0).toUpperCase() + action.slice(1)} selected. Connect the backend to complete this action.`,
  );
});

