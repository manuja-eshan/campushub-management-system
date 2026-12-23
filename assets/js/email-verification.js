async function verifyEmail() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const verificationCode = document.getElementById("verificationCode").value;

    const f = new FormData();
    f.append("verificationCode", verificationCode);

    try {
        const response = await fetch("process/email-verification-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Report.success(
                'CampusHub',
                result.message,
                'Okay',
                () => {
                    window.location = "login.php";
                },
            );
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