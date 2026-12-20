const sidebar = document.getElementById("sidebar");
const toastElement = document.getElementById("toast");
const showToast = (message) => {
  toastElement.textContent = message;
  toastElement.classList.add("show");
  setTimeout(() => toastElement.classList.remove("show"), 2500);
};

document.getElementById("menuBtn").addEventListener("click", () => {
  sidebar.classList.toggle("open");
});

document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    showToast("Demo only: connect this form to PHP and MySQL to save changes.");
  });
});

document.addEventListener("click", (event) => {
  const button = event.target.closest("[data-action]");
  if (button) showToast("Demo only: connect this action to the PHP backend.");
});

const search = document.querySelector("[data-search]");
if (search) {
  search.addEventListener("input", () => {
    document.querySelectorAll("tbody tr").forEach((row) => {
      row.hidden = !row.textContent
        .toLowerCase()
        .includes(search.value.toLowerCase());
    });
  });
}

