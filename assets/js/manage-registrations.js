async function searchRegistrations() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const searchInput = document.getElementById("searchInput").value;
    const eventSelect = document.getElementById("eventSelect").value;

    const f = new FormData();
    f.append("searchInput", searchInput);
    f.append("eventSelect", eventSelect);

    try {
        const response = await fetch("process/manage-registrations-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success("Registrations found successfully!", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = "";
            result.results.forEach(details => {
                tableBody.innerHTML += `<tr class="text-center">
                                            <td>${details.id}</td>
                                            <td>${details.fname} ${details.lname}</td>
                                            <td>${details.email}</td>
                                            <td>${details.title}</td>
                                            <td>${details.registered_at}</td>
                                            <td class="text-center">
                                                <button type ="button" class="btn btn-danger btn-sm" onclick = "deleteRegistration(${details.id}, '${details.title}')"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>`;
            });
            document.getElementById("searchInput").value = "";
            document.getElementById("eventSelect").value = "0";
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

function deleteRegistration(id, title) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this registration?',
        'Yes',
        'No',
        () => {
            performDeleteRegistration(id, title);
        },
        () => {
        }
    );
}

async function performDeleteRegistration(id, title) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("studentId", id);
    f.append("eventTitle", title);

    try {
        const response = await fetch("process/delete-registration-process.php", {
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