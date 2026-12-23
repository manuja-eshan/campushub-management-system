async function registerUser() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const firstName = document.getElementById("fname").value;
    const lastName = document.getElementById("lname").value;
    const email = document.getElementById("email").value;
    const mobile = document.getElementById("mobile").value;
    const institution = document.getElementById("institutionSelect").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    const f = new FormData();
    f.append("firstName", firstName);
    f.append("lastName", lastName);
    f.append("email", email);
    f.append("mobile", mobile);
    f.append("institution", institution);
    f.append("password", password);
    f.append("confirmPassword", confirmPassword);

    try {
        const response = await fetch("process/user-register-process.php", {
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
                    window.location = "email-verification.php";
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