Dropzone.autoDiscover = false;
let dropZoneOption = getDropZoneSetup();
let isImageListFinish = true;
let isVideoExist = false;
let newRow = 1;

dropZoneOption.uploadMultiple = true;

dropZoneOption.init = function () {
    this.on("thumbnail", function (file) {
        let imageSize = ratio(file.width, file.height).split(":");
        if (imageSize[0] == 16 && imageSize[1] == 9) {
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
            notifyError("Please Upload Image with Ratio 16:9");
            drop.removeFile(file);
        };
    } else {
        // done();
    }
};

let voucherDropZone = new Dropzone("#form-dropzone", dropZoneOption);

voucherDropZone
    .on('success', function(file, response) {
        console.log("Success");
        voucherDropZone.removeFile(file);
        finishAjaxFormSpinner();
    })
    .on('error', function(file, response) {
        console.log("Errors");
        notifySuccess('The Images Can`t Be Uploaded. Please Try Again');
        finishAjaxFormSpinner();
    })
    .on('queuecomplete', function (file) {
        notifySuccess('All Media Uploaded');
        finishAjaxFormSpinner();

        location.reload();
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

function isImageDropExist() {
    return isListZoneExist();
}

function isListZoneExist() {
    return getVoucherDropZone().getQueuedFiles().length > 0;
}

function getVoucherDropZone() {
    return voucherDropZone;
}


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
    let row = `<tr data-row='row-urls' class='row-${newRow}'><td><input type="url" title="The URL must be in a http or https" placeholder="YouTube, Vimeo, Vine, DailyMotion or Video Link" name="videourl[]" required class='${newClassName}-text form-control'/></td><td><input type="file" name="thumbnail[]" required class='${newClassName}' accept="image/*" data-allowed-file-extensions="png bmp jpg jpeg gif"/></td><td class="action-row"><button type="button" class="btn btn-danger waves-light"><i class="fa fa-trash"></i></button></td></tr>`;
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

