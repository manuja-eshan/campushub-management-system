window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadMessages();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadMessages() {
    try {
        const response = await fetch("process/load-messages-process.php");
        const result = await response.json();

        if (result.status === "success") {
            Notiflix.Notify.success("Messages loaded successfully", {
                position: 'center-top'
            });

            const tableBody = document.getElementById("tableBody");
            tableBody.innerHTML = ""; // Clear the table body
            result.results.forEach(messages => {
                tableBody.innerHTML += `
                    <tr class="text-center">
                        <td>${messages.id}</td>
                        <td>${messages.fname} ${messages.lname}</td>
                        <td>${messages.email}</td>
                        <td>${messages.message}</td>
                        <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteMessage(${messages.id});"><i class="bi bi-trash"></i></button>
                                            </td>
                    </tr>`;
            });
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

function deleteMessage(id) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this message?',
        'Yes',
        'No',
        () => {
            performDeleteMessage(id);
        },
        () => {
        }
    );
}

async function performDeleteMessage(id) {
     Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("messageId", id);

    try {
        const response = await fetch("process/delete-message-process.php", {
            method: "POST",
            body: f
        });

        const result = await response.json();
        Notiflix.Loading.remove();

        if (result.status === "success") {
            Notiflix.Notify.success(result.message, {
                position: 'center-top',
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

