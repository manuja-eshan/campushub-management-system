async function sendMessage() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const message = document.getElementById("message").value;

    const f = new FormData();
    f.append("message", message);

    try {
        const response = await fetch("process/send-message-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top'
            });
            document.getElementById("message").value = "";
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