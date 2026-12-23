window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadGallery();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadGallery() {
    try {
        const response = await fetch("process/load-gallery-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const galleryContainer = document.getElementById("galleryContainer");
            galleryContainer.innerHTML = "";
            result.results.forEach(image => {
                const imagePath = image.path.replace("../", "");
                galleryContainer.innerHTML += `<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card shadow h-100">
                                <img src="${imagePath}" class="card-img-top" alt="Media Image">
                                <div class="card-body text-center">
                                    <button class="btn btn-danger btn-sm fw-bold" onclick="deleteImage('${image.id}')"><i class="bi bi-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>`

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

async function uploadImage() {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const galleryImage = document.getElementById("galleryImage").files[0];

    const f = new FormData();
    f.append("galleryImage", galleryImage);

    try {
        const response = await fetch("process/manage-gallery-process.php", {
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

function deleteImage(id) {
    Notiflix.Confirm.show(
        'CampusHub Confirm',
        'Are you sure you want to delete this image?',
        'Yes',
        'No',
        () => {
            performDeleteImage(id);
        },
        () => {
        }
    );
}

async function performDeleteImage(id) {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    const f = new FormData();
    f.append("imageId", id);

    try {
        const response = await fetch("process/delete-image-process.php", {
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

