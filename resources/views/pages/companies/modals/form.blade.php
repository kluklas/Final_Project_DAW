<div class="modal overflow-y-auto" data-modal="true" id="modal_company">
    <div class="modal-content max-w-[700px] my-8 flex flex-col">
        <div class="modal-header shrink-0">
            <h3 class="modal-title">{{ $company ? 'Editar' : 'Crear' }} Compañia</h3>
            <button type="button" class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true">
                <i class="ki-outline ki-cross"></i>
            </button>
        </div>
        <form class="form flex flex-col rounded-b-xl">
            @if ($company)
                <input type="hidden" name="id" value="{{ $company->id ?? null }}">
            @endif
            <div class="modal-body overflow-y-auto max-h-[65vh]">
                <div class="flex flex-col gap-1 mb-6">
                    <label for="name" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Nombre
                        <span class="text-danger">*</span>
                    </label>
                    <input name="name" id="name" class="input" placeholder="Nombre del usuario" type="text" value="{{ $company->name ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="cif" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        CIF
                        <span class="text-danger">*</span>
                    </label>
                    <input name="cif" id="cif" class="input" placeholder="P5428568I" type="text" value="{{ $company->cif ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="email" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Email
                        <span class="text-danger">*</span>
                    </label>
                    <input name="email" id="email" class="input" placeholder="email@email.es" type="text" value="{{ $company->email ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="phone" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Teléfono
                        <span class="text-danger">*</span>
                    </label>
                    <input name="phone" id="phone" class="input" placeholder="123456789" type="text" value="{{ $company->phone ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="website" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Web
                        <span class="text-danger">*</span>
                    </label>
                    <input name="website" id="website" class="input" placeholder="https://website.com" type="text" value="{{ $company->website ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="logo_url" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        URL del logo
                        <span class="text-danger">*</span>
                    </label>
                    <input name="logo_url" id="logo_url" class="input" placeholder="https://empresa.com/logo.png" type="text" value="{{ $company->logo_url ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="address" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Dirección
                    </label>
                    <input name="address" id="address" class="input" type="text" value="{{ $company->address ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="postal_code" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Código postal
                    </label>
                    <input name="postal_code" id="postal_code" class="input" type="text" value="{{ $company->postal_code ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="country" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        País
                    </label>
                    <input name="country" id="country" class="input" type="text" value="{{ $company->country ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="city" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Ciudad
                    </label>
                    <input name="city" id="city" class="input" type="text" value="{{ $company->city ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="province" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Provincia
                    </label>
                    <input name="province" id="province" class="input" type="text" value="{{ $company->province ?? '' }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="advance_booking_days" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Días de anticipación de la reserva
                    </label>
                    <input name="advance_booking_days" id="advance_booking_days" class="input" type="number" min="0" value="{{ $company->advance_booking_days ?? 30 }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="rescheduling_notice_hours" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Horas de aviso para reprogramación
                    </label>
                    <input name="rescheduling_notice_hours" id="rescheduling_notice_hours" class="input" type="number" min="0" value="{{ $company->rescheduling_notice_hours ?? 72 }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="cancellation_notice_hours" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Horas de aviso para cancelar
                    </label>
                    <input name="cancellation_notice_hours" id="cancellation_notice_hours" class="input" type="number" min="0" value="{{ $company->cancellation_notice_hours ?? 24 }}">
                </div>
                <div class="flex flex-col gap-1 mb-6">
                    <label for="payment_type" class="form-label font-normal text-gray-900 flex items-center gap-1">
                        Tipo de pago
                    </label>
                    <select name="payment_type" id="payment_type" class="select">
                        <option value="manual" {{ !$company || $company->payment_type === 'manual' ? 'selected' : '' }}>
                            Manual
                        </option>
                        <option value="bank" {{ $company && $company->payment_type === 'bank' ? 'selected' : '' }}>
                            Transferencia bancaria
                        </option>
                    </select>
                </div>
                <div class="border-b border-b-gray-200 my-4"></div>
                <div class="flex gap-12">
                    <label class="form-label flex items-center gap-2.5 text-nowrap">
                        <input class="checkbox" name="requires_confirmation" type="checkbox" value="1" {{ $company && $company->requires_confirmation ? 'checked' : '' }}>
                        Requiere confirmación
                    </label>
                </div>
                <div class="flex gap-12">
                    <label class="form-label flex items-center gap-2.5 text-nowrap">
                        <input type="checkbox" class="checkbox" name="allow_recurring" value="1" {{ $company && $company->allow_recurring ? 'checked' : '' }}>
                        Permite recurrentes
                    </label>
                </div>
            </div>
            <div class="modal-footer shrink-0 justify-end gap-4">
                <button type="button" class="btn btn-light" data-modal-dismiss="true">Cancelar</button>
                <button id="btnSaveCompany" class="btn btn-primary">{{ $company ? 'Actualizar' : 'Crear' }}</button>
            </div>
        </form>
    </div>
</div>