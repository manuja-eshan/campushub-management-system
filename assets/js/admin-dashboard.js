window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });
    try {
        loadDashboardCardsData();
        loadRecentRegistrations();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadDashboardCardsData() {
    try {
        const response = await fetch("process/load-dashboard-cards-process.php");
        const result = await response.json();

        if (result.status === "success") {

            // Clear existing cards
            document.getElementById("studentCount").innerHTML = "";
            document.getElementById("eventCount").innerHTML = "";
            document.getElementById("registrationCount").innerHTML = "";
            document.getElementById("galleryCount").innerHTML = "";

            //Update cards with new data
            document.getElementById("studentCount").innerHTML = result.students;
            document.getElementById("eventCount").innerHTML = result.events;
            document.getElementById("registrationCount").innerHTML = result.registrations;
            document.getElementById("galleryCount").innerHTML = result.gallery;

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

async function loadRecentRegistrations() {
    try {
        const response = await fetch("process/load-recent-registrations-process.php");
        const result = await response.json();

        if (result.status === "success") {
            Notiflix.Notify.success("Today Events Registrations loaded successfully", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = ""; // Clear the table body
            result.results.forEach(student => {
                tableBody.innerHTML += `
                    <tr class="text-center">
                        <td>${student.id}</td>
                        <td>${student.fname} ${student.lname}</td>
                        <td>${student.email}</td>
                        <td>${student.title}</td>
                    </tr>`;
            });
        } else {
            tableBody.innerHTML = `<tr class = "text-center">
                                        <td colspan="4">${result.message}</td>
                                    </tr>`;
        }

    } catch (error) {
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}