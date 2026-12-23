window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadEventTypes();
        await loadAnnouncements();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadEventTypes() {
    try {
        const response = await fetch("process/load-events-types-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const eventTypeSelect = document.getElementById("eventTypeSelect");
            result.results.forEach((eventType) => {
                const option = document.createElement("option");
                option.value = eventType.id;
                option.innerHTML = eventType.name;
                eventTypeSelect.appendChild(option);
            });
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }
    } catch (e) {
        Notiflix.Notify.failure(e.message, {
            position: 'center-top'
        });
    }
}

async function publishAnnouncement() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const title = document.getElementById("title").value;
    const eventType = document.getElementById("eventTypeSelect").value;
    const date = document.getElementById("date").value;
    const description = document.getElementById("description").value;

    const f = new FormData();
    f.append("title", title);
    f.append("eventType", eventType);
    f.append("date", date);
    f.append("description", description);

    try {
        const response = await fetch("process/manage-announcements-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top'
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

async function loadAnnouncements() {
    try {
        const response = await fetch("process/load-announcements-process.php");
        const result = await response.json();

        if (result.status === "success") {
            Notiflix.Notify.success("Announcements loaded successfully!", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = ""; // Clear the table body
            result.results.forEach(announcements => {
                tableBody.innerHTML += `<tr class="text-center">
                                            <td>${announcements.id}</td>
                                            <td>${announcements.title}</td>
                                            <td>${announcements.name}</td>
                                            <td>${announcements.date}</td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteAnnouncement(${announcements.id});"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>`;
            });
        } else {
            tableBody.innerHTML = `<tr class = "text-center">
                                        <td colspan="5">${result.message}</td>
                                    </tr>`;
        }

    } catch (error) {
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

function deleteAnnouncement(id) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this announcement?',
        'Yes',
        'No',
        () => {
            performDeleteAnnouncement(id);
        },
        () => {
        }
    );
}

async function performDeleteAnnouncement(id) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("announcementId", id);

    try {
        const response = await fetch("process/delete-announcement-process.php", {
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