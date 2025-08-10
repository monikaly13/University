$(document).ready(function () {
    initializeStorage();
    loadStudentsFromStorage();

    $("#save").click(saveStudent);
    $("#update").click(updateStudent);
    $("#studentTableBody").on("click", ".edit-btn", editStudent);
    $("#studentTableBody").on("click", ".delete-btn", deleteStudent);

    $("#update").hide();
});

let currentEditId = null;

function initializeStorage() {
    if (!localStorage.getItem('students')) {
        const sampleData = [{
            id: "123456",
            fname: "Pee",
            lname: "Poo",
            gender: "Male",
            address: "Phnom Penh",
            class: "2",
            rank: "1"
        }];
        localStorage.setItem('students', JSON.stringify(sampleData));
        localStorage.setItem('lastUpdate', Date.now());
    }
}

function getStudents() {
    return JSON.parse(localStorage.getItem('students')) || [];
}

function saveStudents(students) {
    localStorage.setItem('students', JSON.stringify(students));
    localStorage.setItem('lastUpdate', Date.now());
}

function getFormData() {
    return {
        id: $("input[name='id']").val().trim(),
        fname: $("input[name='fname']").val().trim(),
        lname: $("input[name='lname']").val().trim(),
        gender: $("#gender").val(),
        address: $("textarea[name='address']").val().trim(),
        class: $("#class").val(),
        rank: $("input[name='rank']").val().trim()
    };
}

function validateStudent(student) {
    if (!student.id) { alert("ID is required"); return false; }
    if (!student.fname) { alert("First name is required"); return false; }
    if (!student.lname) { alert("Last name is required"); return false; }
    if (!student.rank) { alert("Rank is required"); return false; }
    return true;
}

function resetForm() {
    $("form[name='myform']")[0].reset();
    $("#save").show();
    $("#update").hide();
    currentEditId = null;
}

function saveStudent() {
    const student = getFormData();
    if (!validateStudent(student)) return;

    const students = getStudents();
    if (students.some(s => s.id === student.id)) {
        alert("Student ID already exists!");
        return;
    }

    students.push(student);
    saveStudents(students);
    loadStudentsFromStorage();
    resetForm();
    $("#myform").modal("hide");
}

function editStudent() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");
    const student = getStudents().find(s => s.id === id);

    if (student) {
        $("input[name='id']").val(student.id);
        $("input[name='fname']").val(student.fname);
        $("input[name='lname']").val(student.lname);
        $("#gender").val(student.gender);
        $("textarea[name='address']").val(student.address);
        $("#class").val(student.class);
        $("input[name='rank']").val(student.rank);

        currentEditId = student.id;
        $("#save").hide();
        $("#update").show();
        $("#myform").modal("show");
    }
}

function updateStudent() {
    if (!currentEditId) return;

    const student = getFormData();
    if (!validateStudent(student)) return;

    const students = getStudents();
    const index = students.findIndex(s => s.id === currentEditId);
    if (index === -1) {
        alert("Student not found!");
        return;
    }

    if (student.id !== currentEditId && students.some(s => s.id === student.id)) {
        alert("New ID already exists!");
        return;
    }

    students[index] = student;
    saveStudents(students);
    loadStudentsFromStorage();
    resetForm();
    $("#myform").modal("hide");
}

function deleteStudent() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this student?")) return;

    let students = getStudents();
    students = students.filter(s => s.id !== id);
    saveStudents(students);
    loadStudentsFromStorage();
}

function loadStudentsFromStorage() {
    const students = getStudents();
    const tbody = $("#studentTableBody");
    tbody.empty();

    students.forEach((student, index) => {
        tbody.append(`
            <tr data-id="${student.id}">
                <td>${index + 1}</td>
                <td>${student.id}</td>
                <td>${student.fname}</td>
                <td>${student.lname}</td>
                <td>${student.gender}</td>
                <td>${student.address}</td>
                <td>${student.class}</td>
                <td>${student.rank}</td>
                <td>
                    <button class="btn btn-warning btn-xs edit-btn">Edit</button>
                    <button class="btn btn-danger btn-xs delete-btn">Delete</button>
                </td>
            </tr>
        `);
    });

    $(".number_student, .studentNumMenu").text(students.length);
}
