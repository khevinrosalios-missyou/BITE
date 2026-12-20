const page = document.body.dataset.page;
const groups = [
  ["OVERVIEW", ["dashboard", "Dashboard", "▦"]],
  [
    "USER MANAGEMENT",
    ["users", "User Management", "♙"],
    ["students", "Student Management", "♧"],
    ["custodians", "Custodian Management", "♙"],
    ["roles", "Role Management", "⚙"],
  ],
  [
    "SYSTEM MONITORING",
    ["equipment", "Equipment Monitoring", "▤"],
    ["transactions", "Transaction Monitoring", "▣"],
    ["reports", "System Reports", "▥"],
    ["activity-logs", "Activity Logs", "◴"],
  ],
  [
    "CONFIGURATION",
    ["settings", "System Settings", "⚙"],
    ["profile", "My Profile", "○"],
  ],
];
const titles = {
  dashboard: ["Dashboard", "Monitor the overall BITE system."],
  users: ["User Management", "Manage accounts registered in the system."],
  students: ["Student Management", "View and manage student accounts."],
  custodians: ["Custodian Management", "Manage authorized custodian accounts."],
  roles: ["Role Management", "Manage system roles and access levels."],
  equipment: ["Equipment Monitoring", "Monitor all school equipment records."],
  transactions: [
    "Transaction Monitoring",
    "Monitor borrowing and returning transactions.",
  ],
  reports: ["System Reports", "Review system-wide reports and summaries."],
  "activity-logs": [
    "Activity Logs",
    "Review important actions performed in BITE.",
  ],
  settings: ["System Settings", "Manage system-wide configuration."],
  profile: ["My Profile", "View administrator account information."],
};
const status = (s) => `<span class="status ${s.toLowerCase()}">${s}</span>`;
const table = (h, r) =>
  `<div class="table-wrap"><table><thead><tr>${h.map((x) => `<th>${x}</th>`).join("")}</tr></thead><tbody>${r.map((row) => `<tr>${row.map((x) => `<td>${x}</td>`).join("")}</tr>`).join("")}</tbody></table></div>`;
const stats = (a) =>
  `<section class="stats">${a.map(([l, v, i]) => `<article class="stat"><span class="stat-icon">${i}</span><div><p>${l}</p><h2>${v}</h2></div></article>`).join("")}</section>`;
const people = [
  [
    "USR-001",
    "Juan Dela Cruz",
    "juan.delacruz@school.edu",
    "Student",
    "Active",
  ],
  ["USR-002", "Maria Santos", "maria.santos@school.edu", "Student", "Active"],
  ["USR-003", "Custodian One", "custodian@school.edu", "Custodian", "Active"],
  ["USR-004", "Admin User", "admin@school.edu", "Administrator", "Active"],
];
function content() {
  switch (page) {
    case "dashboard":
      return (
        stats([
          ["Total Users", "", "♙"],
          ["Students", "", "♧"],
          ["Custodians", "", "♙"],
          ["Equipment Items", "", "▤"],
        ]) +
        `<section class="panel"><div class="panel-head"><div><h3>Recent System Activity</h3><p>Latest actions across BITE</p></div><a class="btn btn-light" href="activity-logs.html">View Logs</a></div>${table(
          ["User", "Activity", "Date", "Status"],
          [
            [
              "Juan Dela Cruz",
              "Submitted borrowing request",
              "Dec 20, 2026",
              status("Active"),
            ],
            [
              "Custodian One",
              "Approved borrowing request",
              "Dec 20, 2026",
              status("Active"),
            ],
            [
              "Admin User",
              "Created student account",
              "Dec 19, 2026",
              status("Active"),
            ],
          ],
        )}</section>`
      );
    case "users":
    case "students":
    case "custodians": {
      let data =
        page === "students"
          ? people.filter((x) => x[3] === "Student")
          : page === "custodians"
            ? people.filter((x) => x[3] === "Custodian")
            : people;
      return `<section class="panel"><div class="toolbar"><div><h3>${titles[page][0]}</h3><p>Review account information and access status.</p></div><button class="btn" data-action="add">+ Add Account</button></div><div class="filters"><input placeholder="Search name or email..." data-search><select><option>All Roles</option><option>Student</option><option>Custodian</option><option>Administrator</option></select></div>${table(
        ["User ID", "Full Name", "Email", "Role", "Status", "Actions"],
        data.map((x) => [
          ...x.slice(0, 4),
          status(x[4]),
          `<button class="btn btn-light" data-action="edit">Edit</button>`,
        ]),
      )}</section>`;
    }
    case "roles":
      return `<section class="panel"><div class="panel-head"><div><h3>System Roles</h3><p>Role types and their access levels.</p></div></div>${table(
        ["Role ID", "Role Name", "Access Description", "Assigned Users"],
        [
          [
            "ROLE-01",
            "Student",
            "Browse equipment and submit borrowing requests",
            "230",
          ],
          [
            "ROLE-02",
            "Custodian",
            "Manage equipment and borrowing transactions",
            "12",
          ],
          [
            "ROLE-03",
            "Administrator",
            "Manage users and system configuration",
            "3",
          ],
        ],
      )}</section>`;
    case "equipment":
      return (
        stats([
          ["Total Equipment", "150", "▤"],
          ["Available", "100", "✓"],
          ["Borrowed", "38", "⇧"],
          ["Damaged", "8", "⚠"],
        ]) +
        `<section class="panel"><h3>Equipment Overview</h3><br>${table(
          [
            "Equipment ID",
            "Equipment",
            "Category",
            "Quantity",
            "Available",
            "Status",
          ],
          [
            [
              "EQ-001",
              "Laptop",
              "Computer Equipment",
              "15",
              "9",
              status("Active"),
            ],
            [
              "EQ-002",
              "Projector",
              "Presentation Equipment",
              "8",
              "5",
              status("Active"),
            ],
            [
              "EQ-003",
              "HDMI Cable",
              "Accessories",
              "30",
              "22",
              status("Active"),
            ],
          ],
        )}</section>`
      );
    case "transactions":
      return `<section class="panel"><h3>Borrowing Transactions</h3><p>System-wide borrowing and return records.</p>${table(
        [
          "Transaction ID",
          "Student",
          "Equipment",
          "Borrow Date",
          "Due Date",
          "Status",
        ],
        [
          [
            "TR-001",
            "Juan Dela Cruz",
            "Laptop",
            "Dec 18, 2026",
            "Dec 22, 2026",
            status("Active"),
          ],
          [
            "TR-002",
            "Maria Santos",
            "Projector",
            "Dec 19, 2026",
            "Dec 21, 2026",
            status("Pending"),
          ],
          [
            "TR-003",
            "Mark Reyes",
            "HDMI Cable",
            "Dec 12, 2026",
            "Dec 15, 2026",
            status("Returned"),
          ],
        ],
      )}</section>`;
    case "reports":
      return (
        stats([
          ["Total Requests", "248", "▣"],
          ["Approved", "210", "✓"],
          ["Rejected", "18", "×"],
          ["Pending", "20", "◷"],
        ]) +
        `<section class="panel"><h3>Generate System Report</h3><br><form class="form-grid"><label>Report Type<select><option>Overall System Report</option><option>User Accounts Report</option><option>Equipment Inventory Report</option><option>Borrowing Transactions Report</option></select></label><label>Start Date<input type="date"></label><label>End Date<input type="date"></label><div class="form-actions"><button class="btn">Generate Report</button></div></form></section>`
      );
    case "activity-logs":
      return `<section class="panel"><h3>System Activity Logs</h3><p>Audit trail of important user actions.</p>${table(
        ["Log ID", "User", "Role", "Activity", "Date and Time"],
        [
          [
            "LOG-001",
            "Juan Dela Cruz",
            "Student",
            "Submitted borrowing request",
            "Dec 20, 2026 9:20 AM",
          ],
          [
            "LOG-002",
            "Custodian One",
            "Custodian",
            "Approved request BR-0001",
            "Dec 20, 2026 9:45 AM",
          ],
          [
            "LOG-003",
            "Admin User",
            "Administrator",
            "Updated user account",
            "Dec 19, 2026 2:10 PM",
          ],
        ],
      )}</section>`;
    case "settings":
      return `<section class="panel"><h3>System Configuration</h3><br><form class="form-grid"><label>System Name<input value="BITE"></label><label>School Name<input value="STI College Ortigas-Cainta"></label><label>Default Borrowing Period (Days)<input type="number" value="3"></label><label>Notifications<select><option>Enabled</option><option>Disabled</option></select></label><div class="form-actions"><button class="btn">Save Settings</button></div></form></section>`;
    case "profile":
      return `<section class="panel"><div class="profile-row"><div class="large-avatar">AD</div><div><h3>Administrator</h3><p>System Administrator</p></div></div><form class="form-grid"><label>Full Name<input value="Administrator"></label><label>Email<input type="email" value="admin@school.edu"></label><label>Role<input value="Administrator" disabled></label><div class="form-actions"><button class="btn">Save Changes</button></div></form></section>`;
    default:
      return `<section class="panel">Page not found.</section>`;
  }
}
const [title, desc] = titles[page] || titles.dashboard;
const navHTML = groups
  .map(
    (g) =>
      `<div class="nav-heading">${g[0]}</div>${g
        .slice(1)
        .map(
          ([id, label, icon]) =>
            `<a class="nav-link ${page === id ? "active" : ""}" href="${id}.html"><span class="nav-icon">${icon}</span>${label}</a>`,
        )
        .join("")}`,
  )
  .join("");
document.getElementById("app").innerHTML =
  `<aside class="sidebar" id="sidebar"><a class="brand" href="dashboard.html"><span class="brand-mark">B</span><span><strong>BITE</strong><small>Equipment Management</small></span></a><div class="role-label">ADMINISTRATOR PANEL</div><nav class="side-nav">${navHTML}</nav><div class="sidebar-foot"><div class="mini-user"><span class="avatar">AD</span><div><strong>Administrator</strong><small>Admin Account</small></div></div><a class="logout" href="../../account/login.html" data-logout>↪ Logout</a></div></aside><main class="main"><header class="topbar"><button class="menu-btn" id="menuBtn">☰</button><div class="crumb">BITE / Administrator / <strong>${title}</strong></div><div class="top-user"><span class="avatar">AD</span><div class="user-info"><strong>Administrator</strong><small>Admin</small></div></div></header><div class="content"><div class="page-head"><div><p class="eyebrow">SYSTEM ADMINISTRATION</p><h1>${title}</h1><p>${desc}</p></div></div>${content()}<footer class="footer">BITE · School Equipment Inventory and Borrowing Management System</footer></div></main><div class="toast" id="toast"></div>`;
document.getElementById("menuBtn").onclick = () =>
  document.getElementById("sidebar").classList.toggle("open");
function toast(m) {
  let t = document.getElementById("toast");
  t.textContent = m;
  t.classList.add("show");
  setTimeout(() => t.classList.remove("show"), 2500);
}
document.querySelectorAll("form").forEach((f) =>
  f.addEventListener("submit", (e) => {
    e.preventDefault();
    toast("Demo only: connect this form to PHP and MySQL to save changes.");
  }),
);
document.addEventListener("click", (e) => {
  let b = e.target.closest("[data-action]");
  if (b) toast("Demo only: connect this action to the PHP backend.");
});
const s = document.querySelector("[data-search]");
if (s)
  s.addEventListener("input", () =>
    document
      .querySelectorAll("tbody tr")
      .forEach(
        (r) =>
          (r.hidden = !r.textContent
            .toLowerCase()
            .includes(s.value.toLowerCase())),
      ),
  );

document.querySelectorAll("[data-logout]").forEach((logoutLink) => {
  logoutLink.addEventListener("click", () => {
    sessionStorage.clear();
  });
});
