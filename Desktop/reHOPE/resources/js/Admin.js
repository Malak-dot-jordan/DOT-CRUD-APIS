import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();


// // Simple Admin Dashboard interactions
// // - Add new entries to each table
// // - Edit the "Name" cell
// // - Delete rows
//
// document.addEventListener("DOMContentLoaded", () => {
//     attachActionHandlers();
// });
//
// // Use event delegation so it works for existing and future rows
// function attachActionHandlers() {
//     document.body.addEventListener("click", (event) => {
//         const target = event.target;
//
//
//
//         // Edit
//         if (target.classList.contains("link-edit")) {
//             event.preventDefault();
//             handleEdit(target);
//             return;
//         }
//     });
// }
//
//
//
// function handleEdit(link) {
//     const row = link.closest("tr");
//     if (!row) return;
//
//     // We always edit the first column, which holds the "Name"
//     const nameCell = row.querySelector("td");
//     if (!nameCell) return;
//
//     const currentName = nameCell.textContent.trim();
//     const newName = window.prompt("Edit name:", currentName || "");
//
//     if (newName !== null && newName.trim() !== "") {
//         nameCell.textContent = newName.trim();
//     }
// }
//
// // Functions below are kept in case you later want to hook up custom "Add" buttons.
// function addUserRow(tbody) {
//     const name = window.prompt("User name:");
//     if (!name || !name.trim()) return;
//
//     const email = window.prompt("User email:");
//     if (!email || !email.trim()) return;
//
//     const type = window.prompt("User type (e.g. Admin, Doctor, Patient):") || "";
//
//     const tr = document.createElement("tr");
//     tr.innerHTML = `
//     <td>${escapeHtml(name.trim())}</td>
//     <td>${escapeHtml(email.trim())}</td>
//     <td>${escapeHtml(type.trim())}</td>
//     <td class="table-actions">
//       <a href="#" class="link-remove">Remove</a>
//     </td>
//     <td><span class="badge badge-active">Active</span></td>
//   `;
//     tbody.appendChild(tr);
// }
//
// function addProstheticRow(tbody) {
//     const name = window.prompt("Name of the prosthetic part:");
//     if (!name || !name.trim()) return;
//
//     const tr = document.createElement("tr");
//     tr.innerHTML = `
//     <td>${escapeHtml(name.trim())}</td>
//     <td class="table-actions">
//       <a href="#" class="link-remove">Remove</a>
//       <a href="#" class="link-edit">Edit</a>
//     </td>
//   `;
//     tbody.appendChild(tr);
// }
//
// function addEventRow(tbody) {
//     const name = window.prompt("Name of the event:");
//     if (!name || !name.trim()) return;
//
//     const tr = document.createElement("tr");
//     tr.innerHTML = `
//     <td>${escapeHtml(name.trim())}</td>
//     <td class="table-actions">
//       <a href="#" class="link-remove">Remove</a>
//       <a href="#" class="link-edit">Edit</a>
//     </td>
//     <td><span class="badge badge-active">Active</span></td>
//   `;
//     tbody.appendChild(tr);
// }
//
// // Basic HTML escaping to avoid breaking the table if user types "<" etc.
// function escapeHtml(str) {
//     return str
//         .replace(/&/g, "&amp;")
//         .replace(/</g, "&lt;")
//         .replace(/>/g, "&gt;")
//         .replace(/"/g, "&quot;")
//         .replace(/'/g, "&#039;");
// }
//
