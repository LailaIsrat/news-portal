window.addEventListener("DOMContentLoaded", (event) => {
    const sidebarToggle = document.body.querySelector("#sidebarToggle");
    if (sidebarToggle) {
        if (localStorage.getItem("sb|sidebar-toggle") === "true") {
            document.body.classList.toggle("sb-sidenav-toggled");
        }
        sidebarToggle.addEventListener("click", (event) => {
            event.preventDefault();
            document.body.classList.toggle("sb-sidenav-toggled");
            localStorage.setItem(
                "sb|sidebar-toggle",
                document.body.classList.contains("sb-sidenav-toggled")
            );
        });
    }
});

function slug($string) {
    return $string
        .toString()
        .trim()
        .toLowerCase()
        .replace(/[\s_]+/g, "-")
        .replace(/[^\w\-]+/g, "")
        .replace(/\-\-+/g, "-")
        .replace(/^-+|-+$/g, "");
}

$(document).ready(function () {
    // Use event delegation for dynamically loaded content - works with classes and data attributes
    $(document).on("input", ".name-input, [data-slug-source], input[name='name'], #name, #title", function () {
        var $nameField = $(this);
        var $form = $nameField.closest('form, .modal-body');
        var $slugField = $form.find('.slug-input, [data-slug-target], input[name="slug"], #slug').first();

        if ($slugField.length > 0) {
            $slugField.val(slug($nameField.val()));
        }
    });
    // function updateImageClass($previewElement) {
    //     let src = $previewElement.attr("src") || "";
    //     let fileName = src.split("/").pop();

    //     $previewElement.removeClass("form-default-image-style img-fluid");

    //     if (fileName === "default.webp" || src.trim() === "") {
    //         $previewElement.addClass("form-default-image-style");
    //     } else {
    //         $previewElement.addClass("img-fluid");
    //     }
    // }

    // Handle image upload with class-based targeting
    // $(".image-upload-input").on("change", function () {
    //     if (!this.files || !this.files[0]) return;

    //     let previewTarget = $(this).data("preview-target") || "preview";
    //     let $preview = $("." + previewTarget);

    //     if ($preview.length === 0) return;

    //     let reader = new FileReader();
    //     reader.onload = function () {
    //         $preview.attr("src", reader.result);
    //         updateImageClass($preview);
    //     };
    //     reader.readAsDataURL(this.files[0]);
    // });

    // Observe all image preview elements for changes
    // if (typeof MutationObserver !== "undefined") {
    //     $(".image-preview").each(function () {
    //         let $preview = $(this);
    //         let observer = new MutationObserver(function (mutations) {
    //             mutations.forEach(function (mutation) {
    //                 if (
    //                     mutation.type === "attributes" &&
    //                     mutation.attributeName === "src"
    //                 ) {
    //                     updateImageClass($preview);
    //                 }
    //             });
    //         });

    //         observer.observe($preview[0], {
    //             attributes: true,
    //             attributeFilter: ["src"],
    //         });
    //     });
    // }
});
