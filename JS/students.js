$(document).ready(function () {
    loadStudentsFromServer();

    $("#save").click(saveStudent);
    $("#update").click(updateStudent);
    $("#studentTableBody").on("click", ".edit-btn", editStudent);
    $("#studentTableBody").on("click", ".delete-btn", deleteStudent);

    $("#update").hide();
});

let currentEditId = null;

function getFormData() {
    return {
        id: $("input[name='id']").val().trim(),
        fname: $("input[name='fname']").val().trim(),
        lname: $("input[name='lname']").val().trim(),
        gender: $("#gender").val(),
        address: $("textarea[name='address']").val().trim(),
        class: $("#class").val(),
        student_rank: $("input[name='rank']").val().trim()
    };
}

function validateStudent(student) {
    if (!student.id) { alert("ID is required"); return false; }
    if (!student.fname) { alert("First name is required"); return false; }
    if (!student.lname) { alert("Last name is required"); return false; }
    if (!student.student_rank) { alert("Rank is required"); return false; }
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
    $.ajax({
        url: "../students_api.php",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ action: "create", ...student }),
        success: function () {
            loadStudentsFromServer();
            resetForm();
            $("#myform").modal("hide");
        },
        error: function (xhr) {
            alert("Failed to save student: " + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.statusText));
        }
    });
}

function editStudent() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");
    // Read values from table cells to populate form
    $("input[name='id']").val(row.find("td").eq(1).text());
    $("input[name='fname']").val(row.find("td").eq(2).text());
    $("input[name='lname']").val(row.find("td").eq(3).text());
    $("#gender").val(row.find("td").eq(4).text());
    $("textarea[name='address']").val(row.find("td").eq(5).text());
    $("#class").val(row.find("td").eq(6).text());
    $("input[name='rank']").val(row.find("td").eq(7).text());

    currentEditId = id;
    $("#save").hide();
    $("#update").show();
    $("#myform").modal("show");
}

function updateStudent() {
    if (!currentEditId) return;

    const student = getFormData();
    if (!validateStudent(student)) return;

    $.ajax({
        url: "../students_api.php",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ action: "update", originalId: currentEditId, ...student }),
        success: function () {
            loadStudentsFromServer();
            resetForm();
            $("#myform").modal("hide");
        },
        error: function (xhr) {
            alert("Failed to update student: " + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.statusText));
        }
    });
}

function deleteStudent() {
    const row = $(this).closest("tr");
    const id = row.attr("data-id");

    if (!confirm("Are you sure you want to delete this student?")) return;

    $.ajax({
        url: "../students_api.php",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ action: "delete", id }),
        success: function () {
            loadStudentsFromServer();
        },
        error: function (xhr) {
            alert("Failed to delete student: " + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.statusText));
        }
    });
}

function loadStudentsFromServer() {
    $.ajax({
        url: "../students_api.php",
        method: "GET",
        dataType: "json",
        success: function (students) {
            const tbody = $("#studentTableBody");
            tbody.empty();
            students.forEach((student, index) => {
                tbody.append(`
                    <tr data-id="${student.id}">
                        <td>${index + 1}</td>
                        <td>${student.id}</td>
                        <td>${student.fname}</td>
                        <td>${student.lname}</td>
                        <td>${student.gender || ''}</td>
                        <td>${student.address || ''}</td>
                        <td>${student.class || ''}</td>
                        <td>${student.student_rank || ''}</td>
                        <td>
                            <button class="btn btn-warning btn-xs edit-btn">Edit</button>
                            <button class="btn btn-danger btn-xs delete-btn">Delete</button>
                        </td>
                    </tr>
                `);
            });
            $(".number_student, .studentNumMenu").text(students.length);
        },
        error: function (xhr) {
            console.error('Failed to load students', xhr);
        }
    });
}
