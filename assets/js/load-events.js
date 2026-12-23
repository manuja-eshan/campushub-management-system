window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadEvents();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadEvents() {
    try {
        const response = await fetch("process/load-events-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const eventSelect = document.getElementById("eventSelect");
            result.results.forEach((event) => {
                const option = document.createElement("option");
                option.value = event.id;
                option.innerHTML = event.title;
                eventSelect.appendChild(option);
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