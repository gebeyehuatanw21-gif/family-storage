// Family Cloud Storage - script.js

document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // File Upload Preview
    // ===============================
    const fileInput = document.querySelector('input[type="file"]');
    const previewBox = document.createElement("div");
    previewBox.classList.add("preview-box");

    if (fileInput) {
        fileInput.parentNode.appendChild(previewBox);

        fileInput.addEventListener("change", function () {
            previewBox.innerHTML = "";

            const file = this.files[0];

            if (!file) return;

            const fileType = file.type;

            // Image Preview
            if (fileType.startsWith("image/")) {
                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.style.width = "200px";
                img.style.marginTop = "10px";
                img.style.borderRadius = "10px";
                previewBox.appendChild(img);
            }

            // Video Preview
            else if (fileType.startsWith("video/")) {
                const video = document.createElement("video");
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.style.width = "250px";
                video.style.marginTop = "10px";
                previewBox.appendChild(video);
            }

            // Document Preview
            else {
                const p = document.createElement("p");
                p.innerHTML = "📄 " + file.name;
                p.style.marginTop = "10px";
                previewBox.appendChild(p);
            }
        });
    }

    // ===============================
    // Confirm Delete
    // ===============================
    const deleteButtons = document.querySelectorAll(".delete-btn");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {
            const confirmDelete = confirm("Are you sure you want to delete this file?");
            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });

    // ===============================
    // Search Files
    // ===============================
    const searchInput = document.getElementById("searchFile");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            let filter = this.value.toLowerCase();
            let cards = document.querySelectorAll(".gallery div");

            cards.forEach(card => {
                let text = card.innerText.toLowerCase();

                if (text.includes(filter)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    }

    // ===============================
    // Welcome Alert
    // ===============================
    console.log("Family Cloud Storage Loaded Successfully");

});