window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadInstitutions();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadInstitutions() {
    try {
        const response = await fetch("process/load-institutions-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const instituteSelect = document.getElementById("institutionSelect");
            result.results.forEach((institution) => {
                const option = document.createElement("option");
                option.value = institution.id;
                option.innerHTML = institution.name;
                instituteSelect.appendChild(option);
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