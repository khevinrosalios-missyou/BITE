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
    showToast(
      "Demo only: connect this form to PHP and MySQL to save your request.",
    );
  });
});

const search = document.querySelector("[data-search]");
if (search) {
  search.addEventListener("input", () => {
    document.querySelectorAll(".equipment-card").forEach((card) => {
      card.hidden = !card.textContent
        .toLowerCase()
        .includes(search.value.toLowerCase());
    });
  });
}

