window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadAllEvents();
        await loadAllEventTypes();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function searchEvents(page = 1) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const searchText = document.getElementById("searchInput").value;

    const f = new FormData();
    f.append("searchText", searchText);
    f.append("page", page);

    try {
        const response = await fetch("process/search-events-process.php", {
            method: "POST",
            body: f
        });
        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            const eventContainer = document.getElementById("eventsContainer");
            eventContainer.innerHTML = "";

            result.results.forEach((event) => {
                const imagePath = event.path.replace("../", "");
                eventContainer.innerHTML += `
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="${imagePath}" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">${event.title}</h5>
                                <p class="card-text">${event.description}</p>
                                <a href="event-details.php?id=${event.id}" class="btn btn-success w-100")">View Details</a>
                            </div>
                        </div>
                    </div>
                `;
            });

            renderPagination(result.total_pages, result.current_page);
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

async function loadAllEvents(page = 1) {

    const f = new FormData();
    f.append("page", page);

    try {
        const response = await fetch("process/load-all-events-process.php", {
            method: "POST",
            body: f
        });
        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            const eventContainer = document.getElementById("eventsContainer");
            eventContainer.innerHTML = "";

            result.results.forEach((event) => {
                const imagePath = event.path.replace("../", "");
                eventContainer.innerHTML += `
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="${imagePath}" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">${event.title}</h5>
                                <p class="card-text">${event.description}</p>
                                <a href="event-details.php?id=${event.id}" class="btn btn-success w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                `;
            });

            renderPagination(result.total_pages, result.current_page);
        } else {
            Notiflix.Notify.failure(result.message, {
                position: 'center-top'
            });
        }

    } catch (e) {
        Notiflix.Loading.remove();
        Notiflix.Notify.failure(e.message, {
            position: 'center-top'
        });
    }
}

async function loadAllEventTypes() {
    try {
        const response = await fetch("process/load-events-types-process.php");
        const result = await response.json();
        console.log(result);
        if (result.status === "success") {
            const filterContainers = document.getElementById("filterContainers");
            filterContainers.innerHTML = "";
            filterContainers.innerHTML += `
                <button class="btn btn-outline-success" onclick="searchEvents()">All</button>
            `;
            result.results.forEach(types => {
                filterContainers.innerHTML += `
                <button class="btn btn-outline-success" onclick="searchEventsByType(${types.id})">${types.name}</button>
            `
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

async function searchEventsByType(id, page = 1) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("typeId", id);
    f.append("page", page);

    try {
        const response = await fetch("process/filter-events-by-type-process.php", {
            method: "POST",
            body: f
        });
        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            const eventContainer = document.getElementById("eventsContainer");
            eventContainer.innerHTML = "";

            result.results.forEach((event) => {
                const imagePath = event.path.replace("../", "");
                eventContainer.innerHTML += `
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="${imagePath}" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">${event.title}</h5>
                                <p class="card-text">${event.description}</p>
                                <a href="event-details.php?id=${event.id}" class="btn btn-success w-100")">View Details</a>
                            </div>
                        </div>
                    </div>
                `;
            });

            renderPagination(result.total_pages, result.current_page);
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

function renderPagination(totalPages, currentPage) {
    const pagination = document.getElementById("paginationContainer");
    pagination.innerHTML = "";

    // Previous Button
    let prevClass = "page-item";
    if (currentPage <= 1) {
        prevClass = "page-item disabled";
    }
    pagination.innerHTML += `
        <li class="${prevClass}">
            <button class="page-link" onclick="searchEvents(${currentPage - 1})">Previous</button>
        </li>`;

    // Page Numbers
    for (let i = 1; i <= totalPages; i++) {
        let activeClass = "page-item";
        if (i === currentPage) {
            activeClass = "page-item active";
        }

        pagination.innerHTML += `
            <li class="${activeClass}">
                <button class="page-link" onclick="searchEvents(${i})">${i}</button>
            </li>`;
    }

    // Next Button
    let nextClass = "page-item";
    if (currentPage >= totalPages) {
        nextClass = "page-item disabled";
    }
    pagination.innerHTML += `
        <li class="${nextClass}">
            <button class="page-link" onclick="searchEvents(${currentPage + 1})">Next</button>
        </li>`;
}

