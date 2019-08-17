Dropzone.autoDiscover = false;
let dropZoneOption = getDropZoneSetup();
let isThumbNailFinish = true;
let isImageListFinish = true;
let isVideoExist = false;
let newRow = 1;

dropZoneOption.uploadMultiple = true;

dropZoneOption.init = function () {
    this.on("thumbnail", function (file) {
        let imageSize = ratio(file.width, file.height).split(":");
        if ((imageSize[0] == 16 && imageSize[1] == 9) || (imageSize[0] == 1 && imageSize[1] == 1) || (imageSize[0] == 4 && imageSize[1] == 3)) {
            file.acceptDimensions();
        } else {
            file.rejectDimensions();
        }
    });
};

dropZoneOption.accept = function (file, done) {
    if (file.type.includes('image')) {
        let drop = this;
        file.acceptDimensions = done;
        file.rejectDimensions = function () {
            notifyError("Please Upload Image with Ratio 1:1 / 4:3 / 16:9");
            drop.removeFile(file);
        };
    } else {
        // done();
    }
};

let announceDropZone = new Dropzone("#form-dropzone", dropZoneOption);

announceDropZone
    .on('success', function(file, response) {
        console.log("Success");
        announceDropZone.removeFile(file);
        finishAjaxFormSpinner();
    })
    .on('error', function(file, response) {
        console.log(response);
        notifySuccess('The Images Can`t Be Uploaded. Please Try Again');
        finishAjaxFormSpinner();
    })
    .on('queuecomplete', function (file) {
        isImageListFinish = true;
        notifySuccess('All Media Uploaded');
        finishAjaxFormSpinner();
        reloadPageAfterAttachment();
    });

dropZoneOption.uploadMultiple = false;
dropZoneOption.maxFiles = 1;

let thumbnailDropZone = new Dropzone("#form-dropzone-thumbnail", dropZoneOption);

thumbnailDropZone
    .on('success', function(file, response) {
        console.log("Success");
        thumbnailDropZone.removeFile(file);
    })
    .on('error', function(file, response) {
        console.log("Errors");
    })
    .on('queuecomplete', function (file) {
        isThumbNailFinish = true;
        notifySuccess('All Media Uploaded');
        finishAjaxFormSpinner();
        reloadPageAfterAttachment();
    });

function getDropZoneSetup() {
    return {
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        autoProcessQueue: false,
        addRemoveLinks: true,
        paramName: 'media',
        acceptedFiles: 'image/*',
        parallelUploads: 50,
        maxFilesize: 100,
        url: "/",
    };
}

function isAllThumbAndListExist() {
    return isThumbZoneExist() && isListZoneExist();
}

function isEitherThumbOrListExist() {
    return isThumbZoneExist() || isListZoneExist();
}

function isThumbZoneExist() {
    return getThumbNailDropZone().getQueuedFiles().length > 0
}

function isListZoneExist() {
    return getAnnouncementDropZone().getQueuedFiles().length > 0;
}

function getThumbNailDropZone() {
    return thumbnailDropZone;
}

function getAnnouncementDropZone() {
    return announceDropZone;
}

function isImageLoadFinish() {
    if (isAllThumbAndListExist()) {
        // location.reload();
    }
}

function reloadPageAfterAttachment() {
    if (isEitherThumbOrListExist()) {
        isImageLoadFinish();
    } else {
        // location.reload();
    }
}


$('#text-area-theme').change(function () {
    if ($(this).is(':checked')) {
        $('#description').summernote('destroy');
        tinymce.init(editor_config);
    } else {
        tinymce.remove();
        $('#description').summernote({
            minHeight: 300,
        });
    }
});

$('#register').on('change', function () {
    $('.registration-url-section').toggle();
});

$('#table-videos-content').find('tbody').on('click', '.action-row button', function () {
    $(this).closest('tr').remove();
});

$('.btn-add-videos-row').on('click', function () {
    let table = $('#table-videos-content').find('tbody');
    let newClassName = "dropify-"+newRow;
    let row = `<tr data-row='row-videos' class='row-${newRow}'><td><input type="file" name="video[]" required class='${newClassName}' accept="video/*" data-allowed-file-extensions="mp4 mp3 mov mpeg mkv"/></td><td><input type="file" name="thumbnail[]" required class='${newClassName}' accept="image/*" data-allowed-file-extensions="png bmp jpg jpeg gif"/></td><td class="action-row"><button type="button" class="btn btn-danger waves-light"><i class="fa fa-trash"></i></button></td></tr>`;
    table.append(row);
    $("."+newClassName).dropify();
    newRow++;
});

$('.btn-add-url-row').on('click', function () {
    let table = $('#table-videos-content').find('tbody');
    let newClassName = "dropUrl-"+newRow;
    let row = `<tr data-row='row-urls' class='row-${newRow}'><td><input type="text" placeholder="YouTube, Vimeo, Vine, DailyMotion or Video Link" name="videourl[]" required class='${newClassName}-text form-control'/></td><td><input type="file" name="thumbnail[]" required class='${newClassName}' accept="image/*" data-allowed-file-extensions="png bmp jpg jpeg gif"/></td><td class="action-row"><button type="button" class="btn btn-danger waves-light"><i class="fa fa-trash"></i></button></td></tr>`;
    table.append(row);
    $("."+newClassName).dropify();
    newRow++;
});

$('.zoom-gallery').find('.thumbnail .remove-image').on('click', function () {
    let self = $(this);
    axios.delete($(this).data('remove-url')).then(function (value) {
        self.closest('.thumbnail').remove();
        notifySuccess('Selected Media Deleted');
    }).catch(function (reason) {
        notifyError('Failed to Delete Selected Media');
    })
});

