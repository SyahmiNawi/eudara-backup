$(function () {
    "use strict";

    jsGrid.setDefaults({
        tableClass: "jsgrid-table table table-striped table-hover"
    });

    jsGrid.setDefaults("text", {
        _createTextBox: function() {
            return $("<input>").attr("type", "text").attr("class", "form-control input-sm")
        }
    });

    jsGrid.setDefaults("number", {
        _createTextBox: function() {
            return $("<input>").attr("type", "number").attr("class", "form-control input-sm")
        }
    });

    jsGrid.setDefaults("textarea", {
        _createTextBox: function() {
            return $("<input>").attr("type", "textarea").attr("class", "form-control");
        }
    });

    jsGrid.setDefaults("control", {
        _createGridButton: function(cls, tooltip, clickHandler) {
            let grid = this._grid;
            return $("<button>").addClass(this.buttonClass).addClass(cls).attr({
                type: "button",
                title: tooltip
            }).on("click", function(e) {
                clickHandler(grid, e)
            })
        }
    });
    jsGrid.setDefaults("select", {
        _createSelect: function() {
            let $result = $("<select>").attr("class", "form-control input-sm"),
                valueField = this.valueField,
                textField = this.textField,
                selectedIndex = this.selectedIndex;
            return $.each(this.items, function(index, item) {
                let value = valueField ? item[valueField] : index,
                    text = textField ? item[textField] : item,
                    $option = $("<option>").attr("value", value).text(text).appendTo($result);
                $option.prop("selected", selectedIndex === index)
            }), $result
        }
    });

    let DateField = function(config) {
        jsGrid.Field.call(this, config);
    };

    DateField.prototype = new jsGrid.Field({
        itemTemplate: function(value) {
            if (value != null)
                return moment(value).format('DD MMMM YYYY, h:mm:ss a');
            return null;
        },
        insertTemplate: function(value) {
            return this._insertPicker = $("<input>")
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,
            });
        },

        editTemplate: function(value) {
            return this._editPicker = $("<input>")
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .bootstrapMaterialDatePicker({
                    format: 'YYYY-MM-DD',
                    time: false,
                    currentDate: moment(value)
                });
        },

        insertValue: function() {
            return this._insertPicker
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .bootstrapMaterialDatePicker({
                    format: 'YYYY-MM-DD',
                    time: false,
                }).val();
        },

        editValue: function() {
            return this._editPicker
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .bootstrapMaterialDatePicker({
                    format: 'YYYY-MM-DD',
                    time: false,
                }).val();
        },
        filterTemplate: function(args) {
            let grid = this._grid;
            let now = new Date();

            this._fromPicker = $("<input>")
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .attr("placeholder", "Date From")
                .bootstrapMaterialDatePicker({
                    format: 'DD-MM-YYYY',
                    time: false,
                });

            this._toPicker = $("<input>")
                .attr("type", "text")
                .attr("class", "form-control input-sm")
                .addClass("mt-1")
                .attr("placeholder", "Date To")
                .bootstrapMaterialDatePicker({
                    format: 'DD-MM-YYYY',
                    time: false,
                });

            this._fromPicker.on("keypress", function(e) {
                if(e.which === 13) {
                    grid.search();
                    e.preventDefault();
                }
            });

            this._toPicker.on("keypress", function(e) {
                if(e.which === 13) {
                    grid.search();
                    e.preventDefault();
                }
            });

            return $("<div>").append(this._fromPicker).append(this._toPicker);
        },

        filterValue: function(args) {
            return {
                from: this._fromPicker.bootstrapMaterialDatePicker({
                    format: 'DD-MM-YYYY',
                    time: false,
                    currentDate: new Date().getDate()
                }).val(),
                to: this._toPicker.bootstrapMaterialDatePicker({
                    format: 'DD-MM-YYYY',
                    time: false,
                    currentDate: new Date().getDate()
                }).val()
            };
        }
    });

    jsGrid.fields.date = DateField;
});

let jsName;
let isFilter = true;
let isInsert = true;
let isEdit = true;
let isSorting = true;
let isPaging = true;
let isAutoload = true;
let isPageLoading = true;
let rowClick = function (args) {this.editItem(args.item);};
let pageSize = 20;
let pageIndex = 1;
let primaryKey = 'id';
let routes = {};
let fields = [];
let editRowClosure = function(item) {let $row = this.rowByItem(item);this._editRow($row);};
let errorClosure = function (args) {console.log(args);};
let onItemUpdated = function (args) {console.log(args);};
let onItemInserted = function (args) {console.log(args);};
let onItemDeleted = function (args) {console.log(args);};

let onRowRenderer = function(item, rowIndex) {
    let $row = $('<tr>');
    $row.data('cid', item.id);
    this._renderCells($row, item);
    return $row;
};

let onItemDeleting = function (args) {
    if (!args.item.deleteConfirmed) {
        args.cancel = true;
        let destroyModal = $('#destroy-modal');
        destroyModal.modal('show');
        destroyModal.find('#destroy-form').submit(function (e) {
            e.preventDefault();
            args.item.deleteConfirmed = true;
            $(jsName).jsGrid('deleteItem', args.item);
            destroyModal.modal('hide');
            finishAjaxFormSpinner();
        });
    }
};

let onClearFilter = function (args) {
    this._renderGrid();
    initFilterBootstrapDate(jsName);
};

let loadData = function(filter) {
    return axios.get(routes.get, {
        params: filter
    })
        .then(function (response) {
            response.data.data = $.map(response.data.data, function(item, itemIndex) {

                page = response.data.page
                add = response.data.page != 1 ?  (page*pageSize)-pageSize : 0;

                return $.extend(item, {
                        indexing: (itemIndex + 1) + add
                })
            });
            return {

                data: response.data.data,
                itemsCount: response.data.records
            };
        }).catch(function (reason) {
            $(jsName).jsGrid('onError', reason);
            notifyError(reason.response.data);
        });
};

let insertItem = function(insertingClient) {
    return axios.post(routes.post, insertingClient)
        .then(function (response) {
            notifySuccess(response.data.message);
            return response.data.data;
        }).catch(function (reason) {
            $(jsName).jsGrid('onError', reason);
            notifyError(reason.response.data);
        })
};

let updateItem = function(updatingClient) {
    return axios.patch(fixUrl(routes.update, updatingClient[primaryKey]), updatingClient)
        .then(function (response) {
            notifySuccess(response.data.message);
            return response.data.data;
        }).catch(function (reason) {
            notifyError(reason.response.data);
            $(jsName).jsGrid('onError', reason);
        })
};

let deleteItem = function(deletingClient) {
    return axios.delete(fixUrl(routes.delete, deletingClient[primaryKey]))
        .then(function (response) {
            notifySuccess(response.data.message);
        }).catch(function (reason) {
            notifyError(reason.response.data);
            $(jsName).jsGrid('onError', reason);
        })
};

function fixUrl (url, id) {
    return url.replace(':id', id);
}

let jsgridTable = {
    canFilter: function (value) {
        isFilter = value;
        return jsgridTable;
    },
    canInsert: function (value) {
        isInsert = value;
        return jsgridTable;
    },
    canEdit: function (value) {
        isEdit = value;
        return jsgridTable;
    },
    canSorting: function (value) {
        isSorting = value;
        return jsgridTable;
    },
    canPaging: function (value) {
        isPaging = value;
        return jsgridTable;
    },
    canAutoload: function (value) {
        isAutoload = value;
        return jsgridTable;
    },
    canPageLoading: function (value) {
        isPageLoading = value;
        return jsgridTable;
    },
    setPageSize: function (value) {
        pageSize = value;
        return jsgridTable;
    },
    setPageIndex: function (value) {
        pageIndex = value;
        return jsgridTable;
    },
    setRoute: function (route) {
        routes = route;
        return jsgridTable;
    },
    setField: function (field) {
        fields = field;
        return jsgridTable;
    },
    customloadData: function (closure) {
        loadData = closure;
        return jsgridTable;
    },
    customInsertData: function (closure) {
        insertItem = closure;
        return jsgridTable;
    },
    customUpdateData: function (closure) {
        updateItem = closure;
        return jsgridTable;
    },
    customDeleteData: function (closure) {
        deleteItem = closure;
        return jsgridTable;
    },
    customEditRow: function (closure) {
        editRowClosure = closure;
        return jsgridTable;
    },
    customRowClick: function(closure) {
        rowClick = closure;
        return jsgridTable;
    },
    customOnError: function(onError) {
        errorClosure = onError;
        return jsgridTable;
    },
    customOnItemUpdated: function(method) {
        onItemUpdated = method;
        return jsgridTable
    },
    customOnItemInserted: function(method) {
        onItemInserted = method;
        return jsgridTable
    },
    customOnItemDeleted: function(method) {
        onItemDeleted = method;
        return jsgridTable
    },
    customOnItemDeleting: function(method) {
        onItemDeleting = method;
        return jsgridTable
    },
    customOnRowRenderer: function(method) {
        onRowRenderer = method;
        return jsgridTable
    },
    customOnClearFilterClick: function(method) {
        onClearFilter = method;
        return jsgridTable;
    },
    primaryKey: function (value) {
        primaryKey = value;
        return jsgridTable;
    },
    init:function (name) {
        jsName = name;
        $(name).jsGrid({
            width: "100%",
            filtering: isFilter,
            inserting: isInsert,
            editing: isEdit,
            sorting: isSorting,
            paging: isPaging,
            autoload: isAutoload,
            pageLoading: isPageLoading,
            pageSize: pageSize,
            pageIndex: pageIndex,
            noDataContent: "Data Not Available or No Record Exists",
            editItem: editRowClosure,
            rowClick: rowClick,
            onError: errorClosure,
            rowRenderer: onRowRenderer,
            onItemDeleting: onItemDeleting,
            onItemUpdated: onItemUpdated,
            onItemInserted: onItemInserted,
            onItemDeleted: onItemDeleted,
            clearFilter: onClearFilter,
            controller: {
                loadData: loadData,
                insertItem: insertItem,
                updateItem: updateItem,
                deleteItem: deleteItem,
            },
            confirmDeleting: false,
            fields: fields
        });

        $(jsName).find('.jsgrid-search-mode-button').click();
    },
};

$().ready(function () {
    if ($(window).width() < 600) {
        notifyWarning('This Page Use Table Display. For Your Best View, Please View In Larger Screen Size');
    }

    $(window).resize(function() {
        if ($(this).width() < 600) {
            notifyWarning('This Page Use Table Display. For Your Best View, Please View In Larger Screen Size');
        }
    });
});

function initFilterBootstrapDate(selector) {
    console.log(selector);
    $(selector).find('.date-format input').bootstrapMaterialDatePicker({
        format: 'DD-MM-YYYY',
        time: false
    });
}