async function searchStudents() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const searchInput = document.getElementById("searchInput").value;

    const f = new FormData();
    f.append("searchInput", searchInput);

    try {
        const response = await fetch("process/manage-students-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success("Student found!", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = ""; // Clear the table body
            tableBody.innerHTML = ` <tr class ="text-center">
                                            <td>${result.data.id}</td>
                                            <td>${result.data.fname} ${result.data.lname}</td>
                                            <td>${result.data.email}</td>
                                            <td>${result.data.mobile}</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm" onClick="deleteStudent(${result.data.id})"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>`;
            document.getElementById("searchInput").value = "";
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }

    } catch (error) {
        Notiflix.Loading.remove();
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

function deleteStudent(studentId) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this student?',
        'Yes',
        'No',
        () => {
            performDeleteStudent(studentId);
        },
        () => {
        }
    );
}

async function performDeleteStudent(studentId) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("studentId", studentId);

    try {
        const response = await fetch("process/delete-student-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        console.log(result);
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top',
            });
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }

    } catch (error) {
        console.log(error);
        Notiflix.Loading.remove();
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

async function updateStudentStatus() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const studentId = document.getElementById("studentId").value;

    const f = new FormData();
    f.append("studentId", studentId);

    try {
        const response = await fetch("process/update-status-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top',
            });
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }

    } catch (error) {
        Notiflix.Loading.remove();
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}