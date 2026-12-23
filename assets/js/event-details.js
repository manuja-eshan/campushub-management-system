const urlParams = new URLSearchParams(window.location.search);
const eventId = urlParams.get("id");

window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadEventDetails(eventId);
        await loadRelatedEvents(eventId);
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadEventDetails(eventId) {
    const f = new FormData();
    f.append("eventId", eventId);

    try {
        const response = await fetch("process/load-event-details-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            const eventContainer = document.getElementById("eventDetailsContainer");
            eventContainer.innerHTML = "";
            result.results.forEach((event) => {
                const imagePath = event.path.replace("../", "");
                eventContainer.innerHTML += `
                    <div class="col-12 col-lg-6">
                        <img src="${imagePath}" class="img-fluid rounded shadow w-100" alt="Event Image">
                    </div>
                    <div class="col-12 col-lg-6">
                    <h1 class="fw-bold mb-3">${event.title}</h1>
                    <hr>
                    <div class="row">
                    <div class="col-sm-6 mb-2"><i class="bi bi-calendar-event me-2"></i><strong>Date:</strong> ${event.date}</div>
                    <div class="col-sm-6 mb-2"><i class="bi bi-clock me-2"></i><strong>Time:</strong>${event.time}</div>
                    <div class="col-sm-6 mb-2"><i class="bi bi-geo-alt me-2"></i><strong>Venue:</strong> ${event.venue}</div>
                    <div class="col-sm-6 mb-2"><i class="bi bi-tag me-2"></i><strong>Category:</strong> ${event.event_type}</div>
                    </div>
                    <hr>
                    <p>${event.description}</p>
                    <button class="btn btn-success btn-lg rounded-4 fw-bold w-50" onclick="registerForEvent('${event.id}')">Register Now</button>
                    </div>
                `;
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

async function loadRelatedEvents(eventId) {
    const f = new FormData();
    f.append("eventId", eventId);
    try {
        const response = await fetch("process/load-related-events-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        console.log(result);
        if (result.status === "success") {
            const relatedEventsContainer = document.getElementById("relatedEventsContainer");
            relatedEventsContainer.innerHTML = "";
            result.results.forEach(related => {
                const imagePath = related.path.replace("../", "");
                relatedEventsContainer.innerHTML += `<div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow h-100">
                    <img src="${imagePath}" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>${related.title}</h5>
                        <a href="event-details.php?id=${related.id}" class="btn btn-success w-100">View Event</a>
                    </div>
                </div>
            </div>`;
            });
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }
    } catch (error) {
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

async function registerForEvent(id) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("eventId", id);

    try {
        const response = await fetch("process/event-registration-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top',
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