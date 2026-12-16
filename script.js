const API_URL = "api/students.php";

const form = document.getElementById("studentForm");
const tableBody = document.getElementById("studentTable");
const message = document.getElementById("message");
const refreshBtn = document.getElementById("refreshBtn");

async function loadStudents() {
  tableBody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';
  try {
    const response = await fetch(API_URL);
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Could not load students.");
    }

    tableBody.innerHTML = "";
    if (result.data.length === 0) {
      tableBody.innerHTML = '<tr><td colspan="5">No student records found.</td></tr>';
      return;
    }

    result.data.forEach(student => {
      const row = document.createElement("tr");
      [student.id, student.name, student.email, student.course].forEach(value => {
        const cell = document.createElement("td");
        cell.textContent = value;
        row.appendChild(cell);
      });

      const actionCell = document.createElement("td");
      const deleteButton = document.createElement("button");
      deleteButton.textContent = "Delete";
      deleteButton.className = "delete";
      deleteButton.type = "button";
      deleteButton.addEventListener("click", () => deleteStudent(student.id));
      actionCell.appendChild(deleteButton);
      row.appendChild(actionCell);
      tableBody.appendChild(row);
    });
  } catch (error) {
    tableBody.innerHTML = '<tr><td colspan="5">Unable to load records. Check XAMPP and the API.</td></tr>';
    showMessage(error.message, true);
  }
}

form.addEventListener("submit", async event => {
  event.preventDefault();

  const student = {
    name: document.getElementById("name").value.trim(),
    email: document.getElementById("email").value.trim(),
    course: document.getElementById("course").value.trim()
  };

  try {
    const response = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(student)
    });
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Could not add student.");
    }

    form.reset();
    showMessage("Student added successfully.");
    loadStudents();
  } catch (error) {
    showMessage(error.message, true);
  }
});

async function deleteStudent(id) {
  if (!confirm("Are you sure you want to delete this student?")) return;

  try {
    const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
      method: "DELETE"
    });
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Could not delete student.");
    }

    showMessage("Student deleted successfully.");
    loadStudents();
  } catch (error) {
    showMessage(error.message, true);
  }
}

function showMessage(text, isError = false) {
  message.textContent = text;
  message.classList.toggle("error", isError);
}

refreshBtn.addEventListener("click", loadStudents);
loadStudents();
