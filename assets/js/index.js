window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadStatus();
        await loadUpcomingEvents();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadStatus() {
    try {
        const response = await fetch("process/load-status-process.php");
        const result = await response.json();

        if (result.status === "success") {
            const statusContainer = document.getElementById("statusContainer");
            statusContainer.innerHTML = `<div class="row g-4 text-center" >
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">${result.students}+</h2>
                    <p class="mb-0">Students</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">${result.events}+</h2>
                    <p class="mb-0">Events</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">${result.institutions}+</h2>
                    <p class="mb-0">Institutions</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">${result.registrations}+</h2>
                    <p class="mb-0">Registrations</p>
                </div>`;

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

async function loadUpcomingEvents() {
    try {
        const response = await fetch("process/load-upcoming-events-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const upcomingEventsContainer = document.getElementById("upcomingEventsContainer");
            upcomingEventsContainer.innerHTML = "";
            result.results.forEach(events => {
                const imagePath = events.path.replace("../", "");
                upcomingEventsContainer.innerHTML += `<div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">
                        <img src="${imagePath}" class="card-img-top" alt="Event">
                        <div class="card-body">
                            <h5 class="card-title">${events.title}</h5>
                            <p class="card-text">${events.date}</p>
                            <a href="event-details.php?id=${events.id}" class="btn btn-outline-success fw-bold">View More</a>
                        </div>
                    </div>
                </div>`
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