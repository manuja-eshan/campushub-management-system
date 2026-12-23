// User Profile Button
function enableEdit() {
    document.getElementById("fname").disabled = false;
    document.getElementById("lname").disabled = false;
    document.getElementById("mobile").disabled = false;

    document.getElementById("editBtn").classList.add("d-none");
    document.getElementById("saveBtn").classList.remove("d-none");
}

window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadUserData();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadUserData() {
    try {
        const response = await fetch("process/load-user-data-process.php");
        const result = await response.json();

        if (result.status === "success") {
            document.getElementById("fullName").innerHTML = result.data.fname + " " + result.data.lname;

            document.getElementById("fname").value = result.data.fname;
            document.getElementById("lname").value = result.data.lname;
            document.getElementById("email").value = result.data.email;
            document.getElementById("mobile").value = result.data.mobile;
            document.getElementById("institution").value = result.data.name;
        } else {
            if (result.message === "Please log in first to view your profile") {
                Notiflix.Report.failure(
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
        }
    } catch (error) {
        Notiflix.Loading.remove();
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

async function updateProfile() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const firstName = document.getElementById("fname").value;
    const lastName = document.getElementById("lname").value;
    const mobile = document.getElementById("mobile").value;

    const f = new FormData();
    f.append("firstName", firstName);
    f.append("lastName", lastName);
    f.append("mobile", mobile);

    try {
        const response = await fetch("process/update-profile-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            document.getElementById("fname").disabled = true;
            document.getElementById("lname").disabled = true;
            document.getElementById("mobile").disabled = true;

            document.getElementById("editBtn").classList.remove("d-none");
            document.getElementById("saveBtn").classList.add("d-none");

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
        console.log(error);
        Notiflix.Loading.remove();
        Notiflix.Notify.failure("Connection error. Please try again", {
            position: 'center-top'
        });
    }
}

async function changePassword() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const currentPassword = document.getElementById("currentPassword").value;
    const newPassword = document.getElementById("newPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    const f = new FormData();
    f.append("currentPassword", currentPassword);
    f.append("newPassword", newPassword);
    f.append("confirmPassword", confirmPassword);

    try {
        const response = await fetch("process/change-password-process.php", {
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
        const response = await fetch("process/logout-process.php", {
            method: "POST"
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            window.location = "login.php";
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

