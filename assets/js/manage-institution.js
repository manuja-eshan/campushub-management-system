async function saveInstitution() {
    Notiflix.Loading.standard('Please wait...', {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const institutionName = document.getElementById("institutionName").value;

    const f = new FormData();
    f.append("institutionName", institutionName);

    try {
        const response = await fetch("process/manage-institution-process.php", {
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