async function adminLogin() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const userName = document.getElementById("userName").value;
    const password = document.getElementById("password").value;

    const f = new FormData();
    f.append("userName", userName);
    f.append("password", password);

    try {
        const response = await fetch("process/admin-login-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Report.success(
                'CampusHub Admin',
                result.message,
                'Okay',
                () => {
                    window.location = "admin-dashboard.php";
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