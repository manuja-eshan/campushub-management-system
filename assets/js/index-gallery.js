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

async function loadGallery(){
    try {
        const response = await fetch("process/load-gallery-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const galleryContainer = document.getElementById("galleryContainer");
            galleryContainer.innerHTML = "";
            result.results.forEach(image => {
                const imagePath = image.path.replace("../", "");
                galleryContainer.innerHTML += ` <div class="col-lg-3 col-md-4 col-sm-6">
                    <img src="${imagePath}" class="img-fluid gallery-img"
                        onclick="showImage(this.src)">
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

