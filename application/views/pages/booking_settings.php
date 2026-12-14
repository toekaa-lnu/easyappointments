<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>

<?php
$max_custom_fields = config('max_custom_fields', 5);
$max_appt_custom_fields = config('max_appt_custom_fields', 5);
?>

<div id="booking-settings-page" class="container backend-page py-3">
    <div id="booking-settings">
        <div class="row">
            <div class="col-sm-3">
                <?php component('settings_nav'); ?>
            </div>
            <div class="col-sm-9">
                <form>
                    <fieldset>
                        <div class="d-flex justify-content-between align-items-center border-bottom mb-4 py-2">
                            <h4 class="mb-0 fw-light">
                                <?= lang('booking_settings') ?>
                            </h4>

                            <?php if (can('edit', PRIV_SYSTEM_SETTINGS)): ?>
                                <button type="button" id="save-settings" class="btn btn-primary">
                                    <i class="fas fa-check-square me-2"></i>
                                    <?= lang('save') ?>
                                </button>
                            <?php endif; ?>
                        </div>

                        <h5 class="mb-3 fw-light">
                            <?= lang('fields') ?>
                        </h5>

                        <div class="row mb-5 fields-row">
                            <div class="col-lg-6">
                                <div class="form-group mb-5">
                                    <label for="first-name" class="form-label">
                                        <?= lang('first_name') ?>
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" id="first-name" class="form-control mb-2" readonly/>

                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-first-name"
                                                   data-field="display_first_name">
                                            <label class="form-check-label" for="display-first-name">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-first-name"
                                                   data-field="require_first_name">
                                            <label class="form-check-label" for="require-first-name">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-5">
                                    <label for="last-name" class="form-label">
                                        <?= lang('last_name') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="last-name" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-last-name"
                                                   data-field="display_last_name">
                                            <label class="form-check-label" for="display-last-name">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-last-name"
                                                   data-field="require_last_name">
                                            <label class="form-check-label" for="require-last-name">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-5">
                                    <label for="email" class="form-label">
                                        <?= lang('email') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="email" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-email"
                                                   data-field="display_email">
                                            <label class="form-check-label" for="display-email">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-email"
                                                   data-field="require_email">
                                            <label class="form-check-label" for="require-email">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="phone-number" class="form-label">
                                        <?= lang('phone_number') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="phone-number" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-phone-number"
                                                   data-field="display_phone_number">
                                            <label class="form-check-label" for="display-phone-number">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-phone-number"
                                                   data-field="require_phone_number">
                                            <label class="form-check-label" for="require-phone-number">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group mb-5">
                                    <label for="address" class="form-label">
                                        <?= lang('address') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="address" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-address"
                                                   data-field="display_address">
                                            <label class="form-check-label" for="display-address">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-address"
                                                   data-field="require_address">
                                            <label class="form-check-label" for="require-address">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-5">
                                    <label for="city" class="form-label">
                                        <?= lang('city') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="city" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-city"
                                                   data-field="display_city">
                                            <label class="form-check-label" for="display-city">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-city"
                                                   data-field="require_city">
                                            <label class="form-check-label" for="require-city">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-5">
                                    <label for="zip-code" class="form-label">
                                        <?= lang('zip_code') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="zip-code" class="form-control mb-2" readonly/>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-zip-code"
                                                   data-field="display_zip_code">
                                            <label class="form-check-label" for="display-zip-code">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-zip-code"
                                                   data-field="require_zip_code">
                                            <label class="form-check-label" for="require-zip-code">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">
                                        <?= lang('notes') ?>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="notes" class="form-control mb-2" rows="1" readonly></textarea>
                                    <div class="d-flex">
                                        <div class="form-check form-switch me-4">
                                            <input class="form-check-input display-switch" type="checkbox"
                                                   id="display-notes"
                                                   data-field="display_notes">
                                            <label class="form-check-label" for="display-notes">
                                                <?= lang('display') ?>
                                            </label>
                                        </div>

                                        <div class="form-check form-switch">
                                            <input class="form-check-input require-switch" type="checkbox"
                                                   id="require-notes"
                                                   data-field="require_notes">
                                            <label class="form-check-label" for="require-notes">
                                                <?= lang('require') ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3 fw-light">
                            <?= lang('custom_fields') ?>
                        </h5>

                        <div class="row mb-5 fields-row">
                            <?php for ($i = 1; $i <= $max_custom_fields; $i++): ?>
                                <div class="col-lg-6">
                                    <div class="form-group mb-5">
                                        <label for="custom-field-<?= $i ?>" class="form-label">
                                            <?= lang('custom_field') ?> #<?= $i ?>
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="custom-field-<?= $i ?>" class="form-control mb-2"
                                               placeholder="<?= lang('label') ?>"
                                               data-field="label_custom_field_<?= $i ?>"
                                               aria-label="label"
                                        />

                                        <div class="d-flex">
                                            <div class="form-check form-switch me-4">
                                                <input class="form-check-input display-switch" type="checkbox"
                                                       id="display-custom-field-<?= $i ?>"
                                                       data-field="display_custom_field_<?= $i ?>">
                                                <label class="form-check-label" for="display-custom-field-<?= $i ?>">
                                                    <?= lang('display') ?>
                                                </label>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input require-switch" type="checkbox"
                                                       id="require-custom-field-<?= $i ?>"
                                                       data-field="require_custom_field_<?= $i ?>">
                                                <label class="form-check-label" for="require-custom-field-<?= $i ?>">
                                                    <?= lang('require') ?>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <h5 class="mb-3 fw-light">
                            <?= lang('appt_custom_fields') ?>
                        </h5>

                        <div class="row mb-5 fields-row">
                            <?php for ($i = 1; $i <= $max_appt_custom_fields; $i++): ?>
                                <div class="col-lg-6">
                                    <div class="form-group mb-5">
                                        <label for="appt-custom-field-<?= $i ?>" class="form-label">
                                            <?= lang('appt_custom_field') ?> #<?= $i ?>
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="appt-custom-field-<?= $i ?>" class="form-control mb-2"
                                               placeholder="<?= lang('label') ?>"
                                               data-field="label_appt_custom_field_<?= $i ?>"
                                               aria-label="label"
                                        />

                                        <div class="d-flex">
                                            <div class="form-check form-switch me-4">
                                                <input class="form-check-input display-switch" type="checkbox"
                                                       id="display-appt-custom-field-<?= $i ?>"
                                                       data-field="display_appt_custom_field_<?= $i ?>">
                                                <label class="form-check-label" for="display-appt-custom-field-<?= $i ?>">
                                                    <?= lang('display') ?>
                                                </label>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input require-switch" type="checkbox"
                                                       id="require-appt-custom-field-<?= $i ?>"
                                                       data-field="require_appt_custom_field_<?= $i ?>">
                                                <label class="form-check-label" for="require-appt-custom-field-<?= $i ?>">
                                                    <?= lang('require') ?>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <h5 class="mb-3 fw-light">
                            <?= lang('options') ?>
                        </h5>

                        <div class="row">
                            <div class="col-12">
                                <div class="border rounded mb-3 p-3">

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="customer-notifications"
                                                   data-field="customer_notifications">
                                            <label class="form-check-label" for="customer-notifications">
                                                <?= lang('customer_notifications') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('customer_notifications_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="reply-to-customer-for-provider-email"
                                                   data-field="reply_to_customer_for_provider_email">
                                            <label class="form-check-label" for="reply-to-customer-for-provider-email">
                                                <?= lang('reply_to_customer_for_provider_email') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('reply_to_customer_for_provider_email_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="limit-customer-access"
                                                   data-field="limit_customer_access">
                                            <label class="form-check-label" for="limit-customer-access">
                                                <?= lang('limit_customer_access') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('limit_customer_access_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="require-captcha"
                                                   data-field="require_captcha">
                                            <label class="form-check-label" for="require-captcha">
                                                CAPTCHA
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('require_captcha_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3 setting-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="display-any-provider"
                                                   data-field="display_any_provider">
                                            <label class="form-check-label" for="display-any-provider">
                                                <?= lang('any_provider') ?>
                                            </label>
                                        </div>

                                        <div class="subsettings fields-row">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="hide-provider-selection"
                                                       data-field="hide_provider_selection">
                                                <label class="form-check-label" for="hide-provider-selection">
                                                    <?= lang('hide_provider_selection') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <select class="form-select form-control form-control-sm col-3" id="provider-selection-method"
                                                        data-field="provider_selection_method">
                                                    <option value="on_date"><?= lang('provider_selection_on_date') ?></option>
                                                    <option value="around_date"><?= lang('provider_selection_around_date') ?></option>
                                                </select>
                                                <label class="form-check-label col-7" for="provider-selection-method">
                                                    <?= lang('provider_selection_method') ?>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('display_any_provider_hint') ?>
                                            </small>
                                            <small>
                                                <?= lang('hide_provider_selection_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="display-login-button"
                                                   data-field="display_login_button">
                                            <label class="form-check-label" for="display-login-button">
                                                <?= lang('login_button') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('display_login_button_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox"
                                                   id="display-delete-personal-information"
                                                   data-field="display_delete_personal_information">
                                            <label class="form-check-label" for="display-delete-personal-information">
                                                <?= lang('delete_personal_information') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('delete_personal_information_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="disable-booking"
                                                   data-field="disable_booking">
                                            <label class="form-check-label" for="disable-booking">
                                                <?= lang('disable_booking') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('disable_booking_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3" hidden>
                                        <label class="form-label" for="disable-booking-message">
                                            <?= lang('display_message') ?>
                                        </label>
                                        <textarea id="disable-booking-message" cols="30" rows="10"
                                                  class="mb-3"></textarea>
                                    </div>

                                    <div class="mb-3 setting-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="attached-files-supported"
                                                   data-field="attached_files_supported">
                                            <label class="form-check-label" for="attached-files-supported">
                                                <?= lang('attached_files_supported') ?>
                                            </label>
                                        </div>
                                        <div class="subsettings fields-row">
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="number" id="max-attached-files"
                                                    data-field="max_attached_files"
                                                    min="1" max="<?= config('max_attached_files') ?>">
                                                <label class="form-check-label col-7" for="max-attached-files">
                                                    <?= lang('max_attached_files') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="attached-files-max_size"
                                                    data-field="attached_files_max_size">
                                                <label class="form-check-label col-7" for="attached-files-max_size">
                                                    <?= lang('attached_files_admin_max_size') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="attached-files-allowed-types"
                                                    data-field="attached_files_allowed_types">
                                                <label class="form-check-label col-7" for="attached-files-allowed-types">
                                                    <?= lang('attached_files_admin_allowed_types') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="attached-files-allowed-types-hint"
                                                    data-field="attached_files_allowed_types_hint">
                                                <label class="form-check-label col-7" for="attached-files-allowed-types-hint">
                                                    <?= lang('attached_files_admin_allowed_types_hint') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="number" id="attached-files-retention-days"
                                                    data-field="attached_files_retention_days" min="0" step="1">
                                                <label class="form-check-label col-7" for="attached-files-retention-days">
                                                    <?= lang('attached_files_admin_retention_days') ?>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('attached_files_admin_hint') ?>
                                                <br>
                                                <?= lang('attached_files_admin_retention_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="hide-customer-timezone"
                                                   data-field="hide_customer_timezone">
                                            <label class="form-check-label" for="hide-customer-timezone">
                                                <?= lang('hide_customer_timezone') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('hide_customer_timezone_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="provider-extended-backend-permissions"
                                                   data-field="provider_extended_backend_permissions">
                                            <label class="form-check-label" for="provider-extended-backend-permissions">
                                                <?= lang('provider_extended_backend_permissions') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('provider_extended_backend_permissions_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="current-language-services-first"
                                                   data-field="current_language_services_first">
                                            <label class="form-check-label" for="current-language-services-first">
                                                <?= lang('current_language_services_first') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('current_language_services_first_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3 setting-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="booking-custom-messages-enabled"
                                                   data-field="booking_custom_messages_enabled">
                                            <label class="form-check-label" for="booking-custom-messages-enabled">
                                                <?= lang('booking_custom_messages_enabled') ?>
                                            </label>
                                        </div>
                                        <div class="subsettings fields-row">
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="booking-custom-message-service-page"
                                                       data-field="booking_custom_message_service_page">
                                                <label class="form-check-label col-7" for="booking-custom-message-service-page">
                                                    <?= lang('booking_custom_message_service_page') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="booking-custom-message-time-unavailable"
                                                       data-field="booking_custom_message_time_unavailable">
                                                <label class="form-check-label col-7" for="booking-custom-message-time-unavailable">
                                                    <?= lang('booking_custom_message_time_unavailable') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="booking-custom-message-confirm-link"
                                                       data-field="booking_custom_message_confirm_link">
                                                <label class="form-check-label col-7" for="booking-custom-message-confirm-link">
                                                    <?= lang('booking_custom_message_confirm_link') ?>
                                                </label>
                                            </div>
                                            <div class="form-group row">
                                                <input class="form-input form-control form-control-sm col-3" type="text" id="booking-custom-message-confirm-link-text"
                                                       data-field="booking_custom_message_confirm_link_text">
                                                <label class="form-check-label col-7" for="booking-custom-message-confirm-link-text">
                                                    <?= lang('booking_custom_message_confirm_link_text') ?>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('booking_custom_messages_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="booking-info-single-column"
                                                   data-field="booking_info_single_column">
                                            <label class="form-check-label" for="booking-info-single-column">
                                                <?= lang('booking_info_single_column') ?>
                                            </label>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('booking_info_single_column_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                    <div class="mb-3 setting-group">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="booking-step-order-enabled"
                                                   data-field="booking_step_order_enabled">
                                            <label class="form-check-label" for="booking-step-order-enabled">
                                                <?= lang('booking_step_order_enabled') ?>
                                            </label>
                                        </div>

                                        <div class="subsettings">
                                            <div class="input-group">
                                                <input type="text" id="booking-step-order" class="form-control"
                                                       data-field="booking_step_order">
                                                <button type="button" id="reset-booking-step-order"
                                                        class="btn btn-outline-secondary"
                                                        data-default-value="<?= e(config('default_booking_step_order')) ?>">
                                                    <?= lang('reset') ?>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="form-text text-muted">
                                            <small>
                                                <?= lang('booking_step_order_hint') ?>
                                            </small>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>

<?php end_section('content'); ?>

<?php section('scripts'); ?>

<script src="<?= asset_url('assets/js/http/booking_settings_http_client.js') ?>"></script>
<script src="<?= asset_url('assets/js/pages/booking_settings.js') ?>"></script>

<?php end_section('scripts'); ?>



