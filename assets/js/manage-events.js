window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadEventTypes();
        await loadEvents();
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

async function saveEvent() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const eventName = document.getElementById("eventName").value;
    const eventType = document.getElementById("eventTypeSelect").value;
    const eventDate = document.getElementById("eventDate").value;
    const eventTime = document.getElementById("eventTime").value;
    const eventVenue = document.getElementById("eventVenue").value;
    const eventDescription = document.getElementById("eventDescription").value;
    const eventImage = document.getElementById("eventImage").files[0];

    const f = new FormData();
    f.append("eventName", eventName);
    f.append("eventType", eventType);
    f.append("eventDate", eventDate);
    f.append("eventTime", eventTime);
    f.append("eventVenue", eventVenue);
    f.append("eventDescription", eventDescription);
    f.append("eventImage", eventImage);

    try {
        const response = await fetch("process/manage-events-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top'
            });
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

async function loadEvents() {
    try {
        const response = await fetch("process/load-events-process.php");
        const result = await response.json();

        if (result.status === "success") {
            Notiflix.Notify.success("Events loaded successfully!", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = ""; // Clear the table body
            result.results.forEach(event => {
                tableBody.innerHTML += `<tr class="text-center">
                                            <td>${event.id}</td>
                                            <td>${event.title}</td>
                                            <td>${event.date}</td>
                                            <td>${event.venue}</td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteEvent(${event.id});"><i class="bi bi-trash"></i></button>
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

function deleteEvent(id) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this event?',
        'Yes',
        'No',
        () => {
            performDeleteEvent(id);
        },
        () => {
        }
    );
}

async function performDeleteEvent(id) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("eventId", id);

    try {
        const response = await fetch("process/delete-event-process.php", {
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