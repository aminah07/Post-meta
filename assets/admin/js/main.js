var frame, gframe;
(function ($) {
    $(document).ready(function () {

        // Display single image if exists
        var image_url = $("#omb_image_url").val();
        if (image_url) {
            $("#image-container").html(`<img src='${image_url}' />`);
        }

        // Display multiple images if exist
        var images_url = $("#omb_images_url").val();
        if (images_url) {
            images_url.split(";").forEach(function (url) {
                $("#images-container").append(`<img style="margin-right:10px;" src='${url}' />`);
            });
        }

        // Initialize datepicker
        $(".omb_dp").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "yy-mm-dd" // Optional: format for consistency
        });

        // Single image upload
        $("#upload_image").on("click", function (e) {
            e.preventDefault();

            if (frame) {
                frame.open();
                return;
            }

            frame = wp.media({
                title: "Select Image",
                button: { text: "Insert Image" },
                multiple: false
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $("#omb_image_id").val(attachment.id);
                $("#omb_image_url").val(attachment.sizes.thumbnail.url);
                $("#image-container").html(`<img src='${attachment.sizes.thumbnail.url}' />`);
            });

            frame.open();
        });

        // Multiple images upload
        $("#upload_images").on("click", function (e) {
            e.preventDefault();

            if (gframe) {
                gframe.open();
                return;
            }

            gframe = wp.media({
                title: "Select Images",
                button: { text: "Insert Images" },
                multiple: true
            });

            gframe.on('select', function () {
                var image_ids = [];
                var image_urls = [];
                var attachments = gframe.state().get('selection').toJSON();

                $("#images-container").empty(); // Clear previous images

                attachments.forEach(function (attachment) {
                    image_ids.push(attachment.id);
                    image_urls.push(attachment.sizes.thumbnail.url);
                    $("#images-container").append(`<img style="margin-right:10px;" src='${attachment.sizes.thumbnail.url}' />`);
                });

                $("#omb_images_id").val(image_ids.join(";"));
                $("#omb_images_url").val(image_urls.join(";"));
            });

            gframe.open();
        });

    });
})(jQuery);
