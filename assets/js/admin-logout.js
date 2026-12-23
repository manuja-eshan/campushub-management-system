function logout() {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to log out?',
        'Yes',
        'No',
        () => {
            performLogout();
        },
        () => {
        }
    );
}

async function performLogout() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        const response = await fetch("process/admin-logout-process.php", {
            method: "POST"
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            window.location = "admin-login.php";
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