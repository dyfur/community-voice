document.addEventListener("DOMContentLoaded", () => {

    const photoInput = document.getElementById("photo");
    const preview = document.getElementById("preview");

    if (photoInput) {

        photoInput.addEventListener("change", function (event) {

            const file = event.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function (e) {

                    preview.src = e.target.result;
                    preview.style.display = "block";

                };

                reader.readAsDataURL(file);
            }

        });

    }

});