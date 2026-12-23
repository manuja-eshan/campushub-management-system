window.addEventListener("load", async () => {
    Notiflix.Loading.standard("Please wait...", {
        clickToClose: false,
        svgColor: '#0f7804'
    });

    try {
        await loadAnnouncements();
        await loadNoticeBoard();
    } finally {
        Notiflix.Loading.remove();
    }
});

async function loadAnnouncements() {
    try {
        const response = await fetch("process/index-announcements-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const announcementList = document.getElementById("announcementList");
            announcementList.innerHTML = "";
            result.results.forEach((announcement) => {
                announcementList.innerHTML += `
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <span class="badge bg-warning mb-2">${announcement.name}</span>
                                <h4>${announcement.title}</h4>
                                <p class="text-muted"><i class="bi bi-calendar-event"></i> ${announcement.date}</p>
                                <p>${announcement.description}</p>
                            </div>
                        </div>
                    </div>
                `;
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

async function loadNoticeBoard() {
    try {
        const response = await fetch("process/index-noticeboard-process.php");
        const result = await response.json();
        if (result.status === "success") {
            const noticeBoardList = document.getElementById("noticeBoardList");
            noticeBoardList.innerHTML = "";
            result.results.forEach((notice) => {
                noticeBoardList.innerHTML += `
                     <div class="list-group-item p-3"><i class="bi bi-megaphone-fill text-success me-2"></i> ${notice.title} - ${notice.date}</div>
                `;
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