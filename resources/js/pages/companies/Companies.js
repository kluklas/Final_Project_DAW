"use strict";
import { addSpinner, cleanErrors, deleteSpinner, instanceModal, processErrorResponse } from "../../config/global.js";
import modalTransitions from "../../config/transition.js";
import toastr from 'toastr';
import 'toastr/build/toastr.min.css';
import Swal from 'sweetalert2'
import { $, DataTable } from "../../config/dataTables.tailwindcss.js";

const Companies = function () {
    let Options = {}
    function initTable() {
        Options.table = $("#table").DataTable({
            responsive: false,
            searchDelay: 500.,
            processing: true,
            serverSide: true,
            stateSave: true,
            searching: true,
            lengthMenu: [
                [10, 50, 100, -1],
                [10, 50, 100, 'Todas']
            ],
            language: {
                url: "./assets/lang/es/es_es.json"
            },
            ajax: {
                url: route('companies.listado'),
                type: 'GET',
                data: q => {
                    q.search['value'] = document.querySelector('[name="search"]').value;
                    q.search['regex'] = false;
                    return q;
                }
            },
            columns: [
                { data: "id", title: '#', width: "1%", sClass: 'text-left vertical-align-middle', searchable: false, responsivePriority: 1 },
                { data: "cif", title: 'CIF', sClass: 'text-left vertical-align-middle', searchable: true, responsivePriority: 1 },
                { data: "name", title: 'Nombre', sClass: 'text-left vertical-align-middle', searchable: true, responsivePriority: 1 },
                { data: "email", title: 'Email', sClass: 'text-left vertical-align-middle', searchable: true, responsivePriority: 1 },
                { data: "phone", title: "Telefono", sClass: 'text-left vertical-align-middle', searchable: true },
                { data: "website", title: "Página web", sClass: 'text-left vertical-align-middle', searchable: false },
                { data: "is_active", title: 'Estado', sClass: 'text-left vetical-align-middle', searchable: true },
                { data: "id", title: 'Acciones', width: "1%", sClass: 'text-right vertical-align-middle', searchable: false, responsivePriority: 1 },
            ],
            columnDefs: [
                {
                    targets: [0, 1, 2],
                    orderable: true,
                    render: function (data, type, row) {
                        if (data === null) {
                            return `-`;
                        }
                        return data;
                    }
                },
                {
                    targets: -2,
                    orderable: true,
                    render: function (data, type, row, meta) {
                        if (data) {
                            return `<span class="badge badge-outline badge-success">Activo</span>`;
                        }
                        return `<span class="badge badge-outline badge-danger">Inactivo</span>`;
                    }
                },
                {
                    targets: -1,
                    orderable: false,
                    render: function (data, type, row) {
                        let buttons = `<div class="flex flex-row gap-1 justify-center align-middle">
                            <button class="btn btn-sm btn-icon btn-clear btn-info" data-edit="${data}" data-tooltip="#edit_tooltip">
                                <i class="ki-filled ki-pencil"></i>
                            </button>
                            <div class="hidden rounded-xl shadow-default p-3 bg-light border border-gray-200 text-gray-700 text-xs font-normal" id="edit_tooltip">
                                Editar
                            </div>`;
                        if (row.is_active) {
                            buttons += `<button data-updateStatus="${data}" class="btn btn-sm btn-icon btn-clear btn-danger" data-tooltip="#desactive_tooltip">
                                <i class="ki-filled ki-cross-circle"></i>
                            </button>
                            <div class="hidden rounded-xl shadow-default p-3 bg-light border border-gray-200 text-gray-700 text-xs font-normal" id="desactive_tooltip">
                                Desactivar
                            </div>`;
                        } else {
                            buttons += `<button  data-updateStatus="${data}" class="btn btn-sm btn-icon btn-clear btn-success" data-tooltip="#active_tooltip">
                                <i class="ki-filled ki-check-circle"></i>
                            </button>
                            <div class="hidden rounded-xl shadow-default p-3 bg-light border border-gray-200 text-gray-700 text-xs font-normal" id="active_tooltip">
                                Activar
                            </div>`;
                        }
                        buttons += `</div>`;
                        return buttons;
                    }
                }
            ],
            order: [
                [0, "desc"]
            ],
            scrollX: true,
            drawCallback: function (settings) {
                $('.dt-container').addClass('text-gray-800');
            },
            dom: "<'w-full'tr>" + "<'flex justify-between items-center px-4 py-2'<' flex flex-col justify-center align-middle items-center text-left text-[12px]'l><'w-1/2 text-[12px] flex flex-col md:flex-row justify-end align-middle items-center text-right'i p>>"
        });
        Options.table.on('draw', function () {
            KTComponents.init();
            let updateStatusButtons = document.querySelectorAll('[data-updateStatus]');
            updateStatusButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    updateStatus(button.getAttribute('data-updateStatus'));
                });
            });
            let editButtons = document.querySelectorAll('[data-edit]');
            editButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    editCompanyModal(button.getAttribute('data-edit'), button);
                });
            });
        });

        let searchInput = document.querySelector('[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', _ => Options.table.ajax.reload(null, true));
        }
    }

    function editCompanyModal(id, originElement = null) {
        if (!originElement) {
            originElement = document.querySelector(`[data-edit="${id}"]`);
        }

        axios.get(route('companies.modal', [id]))
            .then(response => {
                if (!response.data.status) {
                    toastr.error(response.data.message, 'Error');
                    return false;
                }
                let modalForm = instanceModal(response.data.data.modal_id.toString(), response.data.data.view.toString());
                modalForm.querySelector('#btnSaveCompany').addEventListener('click', updateCompany);
                Options.modal = new KTModal(modalForm);
                if (originElement) {
                    modalTransitions.openModalWithTransition(modalForm, originElement, { ktInstance: Options.modal });
                } else {
                    modalTransitions.openModalWithTransition(modalForm, modalForm, { ktInstance: Options.modal });
                }
            }).catch(error => {
                console.error(error);
            });
    }

    function updateCompany() {
        let that = this;
        let form = that.closest('form');
        let formData = new FormData(form);
        addSpinner(that);
        cleanErrors(form);
        let id = form.querySelector('input[name="id"]').value;
        axios.post(route('companies.update', [id]), formData)
            .then(response => {
                if (!response.data.status) {
                    processErrorResponse(response, form, that);
                    toastr.error(response.data.message);
                    return false;
                }
                toastr.success(response.data.message);
                Options.modal.hide();
                Options.table.ajax.reload();
            }).catch(error => {
                console.log(error.response);
                processErrorResponse(error.response, form, that);
            }).finally(() => {
                deleteSpinner(that);
            });
    }

    function updateStatus(id) {
        Swal.fire({
            title: '¿Estás seguro de cambiar el estado de la Empresa?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (result.value) {
                axios.post(route('companies.updateStatus', [id]))
                    .then(function (response) {
                        if (!response.data.status) {
                            processErrorResponse(response, null);
                            return false;
                        }
                        toastr.success(response.data.message, 'Correcto');
                        Options.table.ajax.reload();
                    }).catch(function (error) {
                        processErrorResponse(error.response, null);
                    });
            }
        });
    }

    function newCompanyModal() {
        const originButton = document.querySelector('#btnNewCompany');
        axios.get(route('companies.modal'))
            .then(response => {
                if (!response.data.status) {
                    toastr.error(response.data.message, 'Error');
                    return false;
                }
                let modalForm = instanceModal(response.data.data.modal_id.toString(), response.data.data.view.toString());
                modalForm.querySelector('#btnSaveCompany').addEventListener('click', storeCompany);
                Options.modal = new KTModal(modalForm);
                if (originButton) {
                    modalTransitions.openModalWithTransition(modalForm, originButton, { ktInstance: Options.modal });
                } else {
                    modalTransitions.openModalWithTransition(modalForm, modalForm, { ktInstance: Options.modal });
                }
            }).catch(error => {
                console.error(error);
            })
    }

    function storeCompany() {
        let that = this;
        let form = that.closest('form');
        let formData = new FormData(form);
        addSpinner(that);
        cleanErrors(form);
        axios.post(route('companies.store'), formData)
            .then(response => {
                if (!response.data.status) {
                    processErrorResponse(response, form, that);
                    toastr.error(response.data.message);
                    return false;
                }
                toastr.success(response.data.message);
                Options.modal.hide();
                Options.table.ajax.reload();
            }).catch(error => {
                console.log(error.response);
                processErrorResponse(error.response, form, that);
            }).finally(() => {
                deleteSpinner(that);
            });
    }

    function initEventListeners() {
        const newCompanyButton = document.querySelector('#btnNewCompany');
        if (newCompanyButton) {
            newCompanyButton.addEventListener('click', newCompanyModal);
        }
    }

    function init() {
        initTable();
        initEventListeners();
    }

    return {
        init
    }
}();

document.addEventListener('DOMContentLoaded', function () {
    Companies.init();
});