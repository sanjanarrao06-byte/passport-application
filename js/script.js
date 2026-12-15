/**
 * Passport Seva Demo — Client-side validation and form interactions.
 */
"use strict";

const PassportValidator = {
    calculateAge(dobStr) {
        if (!dobStr) return null;
        const parts = dobStr.split("-");
        if (parts.length !== 3) return null;
        const dobDate = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        if (
            dobDate.getFullYear() !== Number(parts[0]) ||
            dobDate.getMonth() !== Number(parts[1]) - 1 ||
            dobDate.getDate() !== Number(parts[2])
        ) return null;

        const today = new Date();
        if (dobDate > today) return -1;
        let age = today.getFullYear() - dobDate.getFullYear();
        if (today.getMonth() < dobDate.getMonth() ||
            (today.getMonth() === dobDate.getMonth() && today.getDate() < dobDate.getDate())) age--;
        return age;
    },

    text(value, label, min = 2, max = 100) {
        const trimmed = value.trim();
        if (!trimmed) return `${label} is required.`;
        if (trimmed.length < min || trimmed.length > max) return `${label} must be between ${min} and ${max} characters.`;
        return "";
    },

    name(value, label) {
        const trimmed = value.trim();
        if (!trimmed) return `${label} is required.`;
        if (trimmed.length < 2 || trimmed.length > 100) return `${label} must be between 2 and 100 characters.`;
        if (!/^[A-Za-z\s.'-]+$/.test(trimmed)) return `${label} may only contain letters, spaces, periods, hyphens, and apostrophes.`;
        return "";
    },

    validateDob(value) {
        if (!value) return "Date of Birth is required.";
        const age = this.calculateAge(value);
        if (age === null) return "Please enter a valid Date of Birth.";
        if (age < 0) return "Date of Birth cannot be in the future.";
        if (age > 120) return "Please enter a realistic Date of Birth.";
        return "";
    },

    validateEmail(value) {
        const trimmed = value.trim();
        if (!trimmed) return "Email address is required.";
        if (trimmed.length > 120) return "Email cannot exceed 120 characters.";
        if (!/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(trimmed)) {
            return "Please enter a valid Email address (e.g., name@example.com).";
        }
        return "";
    },

    validateMobile(value) {
        const trimmed = value.trim();
        if (!trimmed) return "Mobile Number is required.";
        if (!/^[0-9+\-\s()]+$/.test(trimmed)) return "Mobile Number contains invalid characters.";
        const digits = trimmed.replace(/\D/g, "");
        if (digits.length < 10 || digits.length > 15) return "Mobile Number must contain between 10 and 15 digits.";
        if (/^0+$/.test(digits)) return "Please enter a valid Mobile Number.";
        return "";
    },

    validatePin(value) {
        if (!value.trim()) return "Residential PIN Code is required.";
        if (!/^[0-9]{6}$/.test(value.trim())) return "PIN Code must contain exactly 6 digits.";
        return "";
    },

    address(value, label = "Residential Address") {
        const trimmed = value.trim();
        if (!trimmed) return `${label} is required.`;
        if (trimmed.length < 5 || trimmed.length > 250) return `${label} must be between 5 and 250 characters.`;
        return "";
    },

    reason(value) {
        const trimmed = value.trim();
        if (!trimmed) return "Reason for applying is required.";
        if (trimmed.length > 500) return "Reason for applying cannot exceed 500 characters.";
        return "";
    },

    selection(value, label) {
        return value ? "" : `Please select ${label}.`;
    },

    radio(name, label) {
        return document.querySelector(`input[name="${name}"]:checked`) ? "" : `Please select ${label}.`;
    }
};

(function ($) {
    if (typeof $ === "undefined") {
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll("#print-btn, #print-btn-bottom").forEach(function (button) {
                button.addEventListener("click", function () { window.print(); });
            });
        });
        return;
    }

    $(function () {
        const $navToggle = $("#nav-toggle");
        const $primaryNav = $("#primary-nav");
        $navToggle.on("click", function () {
            const isOpen = $primaryNav.hasClass("is-open");
            $primaryNav.stop(true, true).slideToggle(160, function () {
                $(this).toggleClass("is-open", !isOpen).css("display", "");
            });
            $navToggle.attr("aria-expanded", String(!isOpen));
        });

        $("#print-btn, #print-btn-bottom").on("click", function () { window.print(); });

        const $form = $("#passport-form");
        if (!$form.length) return;

        const $errorBanner = $("#form-error-banner");
        const $errorList = $("#form-error-list");
        const $address = $("#address");
        const $addressCounter = $("#address-counter");
        const $progressFill = $("#progress-fill");
        const $progressPercent = $("#progress-percent");
        const $progressTrack = $("#progress-track");

        function setFieldState(key, message) {
            const $err = $(`#error-${key}`);
            const $field = $err.closest(".form-field");
            if (message) {
                $field.addClass("has-error").removeClass("is-valid");
                $err.text(message);
                return false;
            }
            $field.removeClass("has-error").addClass("is-valid");
            $err.text("");
            return true;
        }

        function inputValue(key) {
            return $(`#${key}`).val() || "";
        }

        function radioValue(name) {
            return $(`input[name="${name}"]:checked`).val() || "";
        }

        function validateField(key) {
            let message = "";
            switch (key) {
                case "full_name": message = PassportValidator.name(inputValue(key), "Full Name"); break;
                case "father_name": message = PassportValidator.name(inputValue(key), "Father's Name"); break;
                case "mother_name": message = PassportValidator.name(inputValue(key), "Mother's Name"); break;
                case "place_of_birth": message = PassportValidator.text(inputValue(key), "Place of Birth", 2, 100); break;
                case "dob": message = PassportValidator.validateDob(inputValue(key)); break;
                case "gender": message = PassportValidator.selection(radioValue("gender"), "Gender"); break;
                case "marital_status": message = PassportValidator.selection(radioValue("marital_status"), "Marital Status"); break;
                case "email": message = PassportValidator.validateEmail(inputValue(key)); break;
                case "mobile": message = PassportValidator.validateMobile(inputValue(key)); break;
                case "pin_code": message = PassportValidator.validatePin(inputValue(key)); break;
                case "address": message = PassportValidator.address(inputValue(key), "Present Residential Address"); break;
                case "permanent_address": message = PassportValidator.address(inputValue(key), "Permanent Residential Address"); break;
                case "city": message = PassportValidator.text(inputValue(key), "City", 2, 60); break;
                case "country": message = PassportValidator.selection(inputValue(key), "Country"); break;
                case "state": message = PassportValidator.selection(inputValue(key), "State"); break;
                case "district": message = PassportValidator.selection(inputValue(key), "District"); break;
                case "educational_qualification": message = PassportValidator.selection(inputValue(key), "Educational Qualification"); break;
                case "place_of_birth_region": message = PassportValidator.selection(inputValue(key), "Place of Birth Region"); break;
                case "application_type": message = PassportValidator.selection(radioValue("application_type"), "Application Type"); break;
                case "passport_type": message = PassportValidator.selection(radioValue("passport_type"), "Passport Booklet Type"); break;
                case "passport_service_type": message = PassportValidator.selection(radioValue("passport_service_type"), "Passport Service Type"); break;
                case "employment_type": message = PassportValidator.selection(radioValue("employment_type"), "Employment Type"); break;
                case "reason_for_applying": message = PassportValidator.reason(inputValue(key)); break;
                case "declaration": message = $("#declaration").is(":checked") ? "" : "You must accept the declaration to submit the application."; break;
            }
            return setFieldState(key, message);
        }

        function updateAgeDisplay() {
            const age = PassportValidator.calculateAge($("#dob").val());
            const $badge = $("#age-badge");
            if (age !== null && age >= 0 && age <= 120) $badge.text(`Age: ${age} yrs`).removeClass("hidden");
            else $badge.text("").addClass("hidden");
        }

        function updateProgress() {
            const checks = [
                PassportValidator.name($("#full_name").val(), "Full Name") === "",
                PassportValidator.name($("#father_name").val(), "Father's Name") === "",
                PassportValidator.name($("#mother_name").val(), "Mother's Name") === "",
                PassportValidator.validateDob($("#dob").val()) === "",
                radioValue("gender") !== "",
                radioValue("marital_status") !== "",
                PassportValidator.text($("#place_of_birth").val(), "Place of Birth", 2, 100) === "",
                $("#country").val() !== "",
                $("#state").val() !== "",
                $("#district").val() !== "",
                $("#educational_qualification").val() !== "",
                $("#place_of_birth_region").val() !== "",
                PassportValidator.validateEmail($("#email").val()) === "",
                PassportValidator.validateMobile($("#mobile").val()) === "",
                $("#city").val().trim() !== "",
                PassportValidator.validatePin($("#pin_code").val()) === "",
                PassportValidator.address($("#address").val()) === "",
                PassportValidator.address($("#permanent_address").val(), "Permanent Residential Address") === "",
                radioValue("application_type") !== "",
                radioValue("passport_type") !== "",
                radioValue("passport_service_type") !== "",
                radioValue("employment_type") !== "",
                PassportValidator.reason($("#reason_for_applying").val()) === "",
                $("#declaration").is(":checked")
            ];
            const percent = Math.round(checks.filter(Boolean).length / checks.length * 100);
            $progressFill.css("width", `${percent}%`);
            $progressPercent.text(`${percent}%`);
            $progressTrack.attr("aria-valuenow", percent);
        }

        const liveTextFields = [
            "full_name", "father_name", "mother_name", "place_of_birth", "dob", "email",
            "mobile", "pin_code", "address", "permanent_address", "city", "reason_for_applying"
        ];
        liveTextFields.forEach(function (key) {
            const event = key === "dob" ? "change blur" : "input blur";
            $(`#${key}`).on(event, function () {
                if (key === "dob") updateAgeDisplay();
                if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) validateField(key);
                if (key === "address") $addressCounter.text(`${$address.val().length} / 250`);
                updateProgress();
            });
        });

        ["country", "state", "district", "educational_qualification", "place_of_birth_region"].forEach(function (key) {
            $(`#${key}`).on("change", function () { validateField(key); updateProgress(); });
        });

        ["gender", "marital_status", "application_type", "passport_type", "passport_service_type", "employment_type"].forEach(function (name) {
            $(`input[name="${name}"]`).on("change", function () { validateField(name); updateProgress(); });
        });

        $("#declaration").on("change", function () { validateField("declaration"); updateProgress(); });
        $(".check-option input[type='checkbox']").on("change", updateProgress);

        $("input[name='application_type']").on("change", function () {
            const val = $(this).val();
            const msg = val === "Fresh"
                ? "Selected Fresh Passport: For applicants applying for their first passport."
                : "Selected Re-issue: For renewal, damaged, or exhausted page booklets.";
            $("#app-type-note").text(msg).removeClass("hidden").hide().fadeIn(160);
        });

        $("input[name='passport_type']").on("change", function () {
            const val = $(this).val();
            const msg = val === "36 Pages"
                ? "Standard 36-page booklet suitable for regular international travel."
                : "Jumbo 60-page booklet recommended for frequent travelers.";
            $("#passport-type-note").text(msg).removeClass("hidden").hide().fadeIn(160);
        });

        $form.on("submit", function (e) {
            const fields = [
                "full_name", "father_name", "mother_name", "dob", "gender", "marital_status",
                "place_of_birth", "country", "state", "district", "educational_qualification", "place_of_birth_region",
                "email", "mobile", "city", "pin_code", "address", "permanent_address",
                "application_type", "passport_type", "passport_service_type", "employment_type",
                "reason_for_applying", "declaration"
            ];
            const errors = [];
            let $firstError = null;
            fields.forEach(function (key) {
                if (!validateField(key)) {
                    const text = $(`#error-${key}`).text();
                    if (text) errors.push(text);
                    if (!$firstError) $firstError = $(`#error-${key}`).closest(".form-field");
                }
            });

            if (errors.length) {
                e.preventDefault();
                $errorList.empty();
                errors.forEach(function (text) { $errorList.append($("<li>").text(text)); });
                $errorBanner.removeClass("hidden").hide().slideDown(180);
                if ($firstError) $("html, body").animate({ scrollTop: $firstError.offset().top - 95 }, 320);
                return false;
            }
            $errorBanner.addClass("hidden");
            return true;
        });

        $form.on("reset", function () {
            setTimeout(function () {
                $(".form-field").removeClass("has-error is-valid");
                $(".error-text").text("");
                $errorBanner.addClass("hidden");
                $errorList.empty();
                $("#age-badge").addClass("hidden").text("");
                $("#app-type-note, #passport-type-note").addClass("hidden").text("");
                $addressCounter.text("0 / 250");
                updateProgress();
            }, 0);
        });

        $addressCounter.text(`${$address.val().length} / 250`);
        updateProgress();
    });
})(window.jQuery);
