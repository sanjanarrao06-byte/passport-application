/**
 * Passport Seva Demo — Client-Side Validation (Vanilla JS) & Form Interactions (jQuery)
 */

"use strict";

/* ==========================================================================
   1. Vanilla JavaScript Validator
   ========================================================================== */
const PassportValidator = {
    calculateAge(dobStr) {
        if (!dobStr) return null;
        const parts = dobStr.split("-");
        if (parts.length !== 3) return null;

        const year = Number(parts[0]);
        const month = Number(parts[1]) - 1;
        const day = Number(parts[2]);
        const dobDate = new Date(year, month, day);

        if (
            Number.isNaN(dobDate.getTime()) ||
            dobDate.getFullYear() !== year ||
            dobDate.getMonth() !== month ||
            dobDate.getDate() !== day
        ) {
            return null;
        }

        const today = new Date();
        if (dobDate > today) return -1;

        let age = today.getFullYear() - dobDate.getFullYear();
        const monthDiff = today.getMonth() - dobDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
            age -= 1;
        }
        return age;
    },

    validateFullName(value) {
        const trimmed = value.trim();
        if (!trimmed) return "Full Name is required.";
        if (trimmed.length < 2 || trimmed.length > 100) {
            return "Full Name must be between 2 and 100 characters.";
        }
        if (!/^[A-Za-z\s.'-]+$/.test(trimmed)) {
            return "Full Name may only contain letters, spaces, periods, hyphens, and apostrophes.";
        }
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

    validateGender(value) {
        if (!value) return "Please select Gender.";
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
        if (!/^[0-9+\-\s()]+$/.test(trimmed)) {
            return "Mobile Number contains invalid characters.";
        }
        const digits = trimmed.replace(/\D/g, "");
        if (digits.length < 10 || digits.length > 15) {
            return "Mobile Number must contain between 10 and 15 digits.";
        }
        if (/^0+$/.test(digits)) {
            return "Please enter a valid Mobile Number.";
        }
        return "";
    },

    validateAddress(value) {
        const trimmed = value.trim();
        if (!trimmed) return "Residential Address is required.";
        if (trimmed.length < 5 || trimmed.length > 250) {
            return "Address must be between 5 and 250 characters.";
        }
        return "";
    },

    validateCity(value) {
        const trimmed = value.trim();
        if (!trimmed) return "City is required.";
        if (trimmed.length < 2 || trimmed.length > 60) {
            return "City must be between 2 and 60 characters.";
        }
        return "";
    },

    validateState(value) {
        const trimmed = value.trim();
        if (!trimmed) return "State is required.";
        if (trimmed.length < 2 || trimmed.length > 60) {
            return "State must be between 2 and 60 characters.";
        }
        return "";
    },

    validateApplicationType(value) {
        if (!value) return "Please select Application Type (Fresh or Re-issue).";
        return "";
    },

    validatePassportType(value) {
        if (!value) return "Please select Passport Type (36 Pages or 60 Pages).";
        return "";
    }
};

/* ==========================================================================
   2. jQuery Interactive UI & Form Behavior
   ========================================================================== */
(function ($) {
    if (typeof $ === "undefined") {
        document.addEventListener("DOMContentLoaded", function () {
            const p1 = document.getElementById("print-btn");
            const p2 = document.getElementById("print-btn-bottom");
            if (p1) p1.addEventListener("click", function () { window.print(); });
            if (p2) p2.addEventListener("click", function () { window.print(); });
        });
        return;
    }

    $(function () {
        // Mobile navigation toggle
        const $navToggle = $("#nav-toggle");
        const $primaryNav = $("#primary-nav");

        $navToggle.on("click", function () {
            const isOpen = $primaryNav.hasClass("is-open");
            $primaryNav.stop(true, true).slideToggle(160, function () {
                $(this).toggleClass("is-open", !isOpen).css("display", "");
            });
            $navToggle.attr("aria-expanded", String(!isOpen));
        });

        // Print buttons on success.php
        $("#print-btn, #print-btn-bottom").on("click", function () {
            window.print();
        });

        const $form = $("#passport-form");
        if (!$form.length) return;

        const $fullName = $("#full_name");
        const $dob = $("#dob");
        const $ageBadge = $("#age-badge");
        const $email = $("#email");
        const $mobile = $("#mobile");
        const $address = $("#address");
        const $addressCounter = $("#address-counter");
        const $city = $("#city");
        const $state = $("#state");
        const $appTypeNote = $("#app-type-note");
        const $passportTypeNote = $("#passport-type-note");
        const $progressFill = $("#progress-fill");
        const $progressPercent = $("#progress-percent");
        const $progressTrack = $("#progress-track");
        const $errorBanner = $("#form-error-banner");
        const $errorList = $("#form-error-list");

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

        function validateField(key) {
            switch (key) {
                case "full_name":
                    return setFieldState(key, PassportValidator.validateFullName($fullName.val()));
                case "dob":
                    return setFieldState(key, PassportValidator.validateDob($dob.val()));
                case "gender":
                    return setFieldState(key, PassportValidator.validateGender($("input[name='gender']:checked").val() || ""));
                case "email":
                    return setFieldState(key, PassportValidator.validateEmail($email.val()));
                case "mobile":
                    return setFieldState(key, PassportValidator.validateMobile($mobile.val()));
                case "address":
                    return setFieldState(key, PassportValidator.validateAddress($address.val()));
                case "city":
                    return setFieldState(key, PassportValidator.validateCity($city.val()));
                case "state":
                    return setFieldState(key, PassportValidator.validateState($state.val()));
                case "application_type":
                    return setFieldState(key, PassportValidator.validateApplicationType($("input[name='application_type']:checked").val() || ""));
                case "passport_type":
                    return setFieldState(key, PassportValidator.validatePassportType($("input[name='passport_type']:checked").val() || ""));
                default:
                    return true;
            }
        }

        function updateProgress() {
            const completedList = [
                PassportValidator.validateFullName($fullName.val()) === "",
                PassportValidator.validateDob($dob.val()) === "",
                $("input[name='gender']:checked").length > 0,
                PassportValidator.validateEmail($email.val()) === "",
                PassportValidator.validateMobile($mobile.val()) === "",
                PassportValidator.validateAddress($address.val()) === "",
                PassportValidator.validateCity($city.val()) === "",
                PassportValidator.validateState($state.val()) === "",
                $("input[name='application_type']:checked").length > 0,
                $("input[name='passport_type']:checked").length > 0
            ];
            const done = completedList.filter(Boolean).length;
            const percent = Math.round((done / completedList.length) * 100);
            $progressFill.css("width", `${percent}%`);
            $progressPercent.text(`${percent}%`);
            $progressTrack.attr("aria-valuenow", percent);
        }

        function updateAgeDisplay() {
            const age = PassportValidator.calculateAge($dob.val());
            if (age !== null && age >= 0 && age <= 120) {
                $ageBadge.text(`Age: ${age} yrs`).removeClass("hidden");
            } else {
                $ageBadge.text("").addClass("hidden");
            }
        }

        function updateAddressCounter() {
            $addressCounter.text(`${$address.val().length} / 250`);
        }

        // Bind input & blur validation
        $fullName.on("blur input", function () {
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("full_name");
            }
            updateProgress();
        });

        $dob.on("change blur", function () {
            updateAgeDisplay();
            validateField("dob");
            updateProgress();
        });

        $("input[name='gender']").on("change", function () {
            validateField("gender");
            updateProgress();
        });

        $email.on("blur input", function () {
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("email");
            }
            updateProgress();
        });

        $mobile.on("blur input", function () {
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("mobile");
            }
            updateProgress();
        });

        $address.on("input blur", function () {
            updateAddressCounter();
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("address");
            }
            updateProgress();
        });

        $city.on("blur input", function () {
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("city");
            }
            updateProgress();
        });

        $state.on("blur input", function () {
            if ($(this).val().trim() !== "" || $(this).closest(".form-field").hasClass("has-error")) {
                validateField("state");
            }
            updateProgress();
        });

        // Contextual jQuery guidance notes on passport preferences
        $("input[name='application_type']").on("change", function () {
            const val = $(this).val();
            const msg = val === "Fresh"
                ? "Selected Fresh Passport: For applicants applying for their first passport."
                : "Selected Re-issue: For renewal, damaged, or exhausted page booklets.";
            $appTypeNote.text(msg).removeClass("hidden").hide().fadeIn(160);
            validateField("application_type");
            updateProgress();
        });

        $("input[name='passport_type']").on("change", function () {
            const val = $(this).val();
            const msg = val === "36 Pages"
                ? "Standard 36-page booklet suitable for regular international travel."
                : "Jumbo 60-page booklet recommended for frequent travelers.";
            $passportTypeNote.text(msg).removeClass("hidden").hide().fadeIn(160);
            validateField("passport_type");
            updateProgress();
        });

        // Submit handler
        $form.on("submit", function (e) {
            const fields = [
                "full_name",
                "dob",
                "gender",
                "email",
                "mobile",
                "address",
                "city",
                "state",
                "application_type",
                "passport_type"
            ];

            const errors = [];
            let firstErrorEl = null;

            fields.forEach(function (key) {
                if (!validateField(key)) {
                    const text = $(`#error-${key}`).text();
                    if (text) errors.push(text);
                    if (!firstErrorEl) {
                        firstErrorEl = $(`#error-${key}`).closest(".form-field");
                    }
                }
            });

            if (errors.length > 0) {
                e.preventDefault();
                $errorList.empty();
                errors.forEach(function (msg) {
                    $errorList.append($("<li>").text(msg));
                });
                $errorBanner.removeClass("hidden").hide().slideDown(180);
                if (firstErrorEl) {
                    $("html, body").animate({ scrollTop: firstErrorEl.offset().top - 95 }, 320);
                }
                return false;
            }

            $errorBanner.addClass("hidden");
            return true;
        });

        // Reset handler
        $form.on("reset", function () {
            setTimeout(function () {
                $(".form-field").removeClass("has-error is-valid");
                $(".error-text").text("");
                $errorBanner.addClass("hidden");
                $errorList.empty();
                $ageBadge.addClass("hidden").text("");
                $appTypeNote.addClass("hidden").text("");
                $passportTypeNote.addClass("hidden").text("");
                updateAddressCounter();
                updateProgress();
            }, 0);
        });

        updateAddressCounter();
        updateProgress();
    });
})(window.jQuery);
