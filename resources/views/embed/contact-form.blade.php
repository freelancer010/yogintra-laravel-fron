@extends('layouts.layout')

@section('meta_title', 'Enquire Now | Private Home Yoga Classes in India - YogIntra')
@section('meta_description', 'Transform your mind and body with YogIntra, the leading Yoga Institute in India. Contact us for online classes and personalized home visits.')
@section('meta_keywords', 'Contact Form, Enquiry, Online Yoga Classes India, Yoga Class in India, Best Yoga Institute In India, Best Yoga Center in India, Personal Yoga Trainer at Home, Best Yoga Classes in Mumbai, Yoga Teacher Training Courses.')
@section('meta_author', 'YogIntra')

@section('content')
<!-- Additional Styles for Embedded Form -->
<style>
    body { 
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .error-message {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        display: block;
    }
    .has-error input,
    .has-error select,
    .has-error textarea {
        border-color: #dc3545 !important;
    }
    .form-group {
        margin-bottom: 16px;
        position: relative;
    }
    .embedded-form {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    ::placeholder {
        color: #999;
        opacity: 1;
        font-size: 14px;
    }
    .form-control:focus {
        border-color: #ffce00;
        box-shadow: 0 0 0 2px rgba(255, 206, 0, 0.2);
    }
    .embedded-form .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        transition: all 0.2s ease-in-out;
        font-size: 14px;
        height: 40px;
    }
    .embedded-form .form-control:focus {
        border-color: #2563eb;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }
    .embedded-form label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        font-size: 14px;
        display: block;
    }
    .btn {
        padding: 8px 20px;
        font-weight: 600;
        border-radius: 4px;
        transition: all 0.2s ease-in-out;
        font-size: 14px;
        height: 40px;
        line-height: 24px;
    }
    .btn-primary {
        background: #d16100;
        border-color: #d16100;
        color: #ffffff;
    }
    .btn-primary:hover {
        background: #bf5600;
        border-color: #bf5600;
        color: #ffffff;
    }
    .btn-secondary {
        background: #6b7280;
        border-color: #6b7280;
        color: white;
    }
    .btn-success {
        background: #1a73e8;
        border-color: #1a73e8;
        color: #ffffff;
    }
    .btn-success:hover {
        background: #1557b0;
        border-color: #1557b0;
        color: #ffffff;
    }
    .form-heading {
        text-align: center;
        margin-bottom: 2rem;
        color: #111827;
        font-size: 1.5rem;
        font-weight: 600;
    }
    /* Step Indicators */
    .step-indicators {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    .step-indicators::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e5e7eb;
        z-index: 1;
    }
    .step {
        position: relative;
        z-index: 2;
        background: white;
        padding: 0 15px;
    }
    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e5e7eb;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .step.active .step-number {
        background: #2563eb;
        color: white;
    }
    .step.completed .step-number {
        background: #059669;
        color: white;
    }
    .step-label {
        font-size: 0.875rem;
        color: #6b7280;
        text-align: center;
    }
    .step.active .step-label {
        color: #2563eb;
        font-weight: 500;
    }
    .step.completed .step-label {
        color: #059669;
    }
    /* Progress Animation */
    .form-step {
        display: none;
        animation: fadeIn 0.3s ease-in-out;
    }
    .form-step.active {
        display: block;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* Success Message Styles */
    .success-message-container {
        display: none;
        position: relative;
        width: 100%;
        padding: 30px;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
    }

    .success-message-box {
        text-align: center;
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 500px;
    }

    .success-checkmark {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        position: relative;
    }

    .check-icon {
        width: 80px;
        height: 80px;
        position: relative;
        border-radius: 50%;
        box-sizing: content-box;
        border: 4px solid #4CAF50;
    }

    .check-icon::before {
        top: 3px;
        left: -2px;
        width: 30px;
        transform-origin: 100% 50%;
        border-radius: 100px 0 0 100px;
    }

    .check-icon::after {
        top: 0;
        left: 30px;
        width: 60px;
        transform-origin: 0 50%;
        border-radius: 0 100px 100px 0;
        animation: rotate-circle 4.25s ease-in;
    }

    .check-icon::before, .check-icon::after {
        content: '';
        height: 100px;
        position: absolute;
        background: #fff;
        transform: rotate(-45deg);
    }

    .icon-line {
        height: 5px;
        background-color: #4CAF50;
        display: block;
        border-radius: 2px;
        position: absolute;
        z-index: 10;
    }

    .icon-line.line-tip {
        top: 46px;
        left: 14px;
        width: 25px;
        transform: rotate(45deg);
        animation: icon-line-tip 0.75s;
    }

    .icon-line.line-long {
        top: 38px;
        right: 8px;
        width: 47px;
        transform: rotate(-45deg);
        animation: icon-line-long 0.75s;
    }

    .icon-circle {
        top: -4px;
        left: -4px;
        z-index: 10;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        position: absolute;
        box-sizing: content-box;
        border: 4px solid #50b268;
    }

    .icon-fix {
        top: 8px;
        width: 5px;
        left: 26px;
        z-index: 1;
        height: 85px;
        position: absolute;
        transform: rotate(-45deg);
        background-color: #fff;
    }

    @keyframes rotate-circle {
        0% { transform: rotate(-45deg); }
        5% { transform: rotate(-45deg); }
        12% { transform: rotate(-405deg); }
        100% { transform: rotate(-405deg); }
    }

    @keyframes icon-line-tip {
        0% { width: 0; left: 1px; top: 19px; }
        54% { width: 0; left: 1px; top: 19px; }
        70% { width: 50px; left: -8px; top: 37px; }
        84% { width: 17px; left: 21px; top: 48px; }
        100% { width: 25px; left: 14px; top: 46px; }
    }

    @keyframes icon-line-long {
        0% { width: 0; right: 46px; top: 54px; }
        65% { width: 0; right: 46px; top: 54px; }
        84% { width: 55px; right: 0px; top: 35px; }
        100% { width: 47px; right: 8px; top: 38px; }
    }

    .success-title {
        color: #333;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .success-text {
        color: #666;
        font-size: 16px;
        line-height: 1.5;
        margin: 0;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .embedded-form {
            padding: 20px;
            margin: 10px;
        }
        .step-label {
            font-size: 0.75rem;
        }
        .btn {
            width: 100%;
            margin: 5px 0;
        }
        .d-flex {
            flex-direction: column;
        }
        .success-message-container {
            padding: 15px;
        }
        .success-message-box {
            padding: 20px;
        }
        .success-checkmark {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }
        .success-title {
            font-size: 20px;
        }
        .success-text {
            font-size: 14px;
        }
    }
    .enquiry-hero{position:relative;overflow:hidden;background:linear-gradient(110deg,rgba(9,53,61,.9),rgba(8,75,77,.64)),url('{{ asset('assets/front/images/bg/bg6.jpg') }}') center 40%/cover no-repeat;color:#fff;text-align:center}
    /* The site's floating navigation overlays the first section. */
    .enquiry-hero .container{position:relative;padding-top:160px;padding-bottom:70px}
    .enquiry-hero h1{margin:0 0 14px;color:#fff;font-size:clamp(42px,5vw,62px);font-weight:700;line-height:1.1;text-transform:none}
    .enquiry-hero p{max-width:640px;margin:0 auto;color:#fff;font-size:18px;line-height:1.6}
    .enquiry-section{position:relative;padding:55px 0 65px;background:radial-gradient(circle at 10% 15%,rgba(17,129,127,.12),transparent 35%),radial-gradient(circle at 90% 80%,rgba(222,167,94,.12),transparent 34%),linear-gradient(135deg,#edf7f5,#f9fbf9)}
    .enquiry-layout{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr);gap:36px;align-items:start;max-width:1100px;margin:0 auto}
    .enquiry-form-column,.enquiry-info{min-width:0}
    .enquiry-heading{max-width:650px;margin:0 0 26px;text-align:left}
    .enquiry-heading span{color:#0b7478;font-size:12px;font-weight:800;letter-spacing:.16em}
    .enquiry-heading h2{margin:12px 0;color:#143f48;font-size:36px;font-weight:700;line-height:1.25;text-transform:none}
    .enquiry-heading p{margin:0;color:#557078;font-size:17px;line-height:1.7}
    .enquiry-section .embedded-form{max-width:none;margin:0;padding:40px 44px;border:1px solid #d8e8e5;border-radius:20px;box-shadow:0 18px 48px rgba(17,64,70,.09)}
    .enquiry-info{position:relative;overflow:hidden;margin-top:4px;padding:42px;border-radius:22px;background:linear-gradient(145deg,#0c666b,#123d46);color:#fff;box-shadow:0 18px 48px rgba(17,64,70,.14)}
    .enquiry-info::after{position:absolute;right:-95px;top:-100px;width:230px;height:230px;border:1px solid rgba(255,255,255,.12);border-radius:50%;box-shadow:0 0 0 35px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025);content:'';pointer-events:none}
    .enquiry-info>*{position:relative;z-index:1}
    .enquiry-info-kicker{display:inline-block;margin-bottom:12px;color:#a8e1d8;font-size:11px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
    .enquiry-info h2{margin:0 0 16px;color:#fff;font-size:30px;font-weight:700;line-height:1.25;text-transform:none}
    .enquiry-info-intro{margin:0;color:#e2f1ef;font-size:16px;line-height:1.7}
    .enquiry-info-list{display:grid;gap:20px;margin:30px 0;padding:0;list-style:none}
    .enquiry-info-list li{display:grid;grid-template-columns:38px minmax(0,1fr);gap:14px;align-items:start}
    .enquiry-info-icon{display:flex;width:38px;height:38px;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.18);border-radius:12px;background:rgba(255,255,255,.1);color:#b5e6de;font-size:16px}
    .enquiry-info-list strong{display:block;margin-bottom:3px;color:#fff;font-size:15px}
    .enquiry-info-list p{margin:0;color:#d4eae7;font-size:13px;line-height:1.6}
    .enquiry-info-note{margin:0;padding:17px 18px;border:1px solid rgba(255,255,255,.16);border-radius:12px;background:rgba(255,255,255,.08);color:#e2f1ef;font-size:13px;line-height:1.6}
    @media(max-width:991px){.enquiry-layout{grid-template-columns:1fr;max-width:680px;gap:26px}.enquiry-info{margin-top:0}}
    .enquiry-section .embedded-form label{color:#294f56;font-size:13px;font-weight:800}
    .enquiry-section .embedded-form .form-control{height:50px;padding:10px 15px;border:1px solid #cbdedb;border-radius:9px;background:#fbfdfd;color:#173f47;font-size:15px}
    .enquiry-section .embedded-form textarea.form-control{height:auto;min-height:125px}
    .enquiry-section .embedded-form .form-control:focus{border-color:#16848a;box-shadow:0 0 0 3px rgba(22,132,138,.12)}
    .enquiry-section .embedded-form .btn{height:48px;min-width:118px;border-radius:8px;font-weight:800}
    .enquiry-section .embedded-form .btn-primary{background:#0b777b!important;border-color:#0b777b!important;color:#fff}
    .enquiry-section .embedded-form .btn-primary:hover,.enquiry-section .embedded-form .btn-primary:focus{background:#075c60!important;border-color:#075c60!important}
    .enquiry-section .embedded-form .btn-light{background:#e8efee!important;border:1px solid #cadbd8!important;color:#244c53!important}
    @media(max-width:767px){.enquiry-hero .container{padding:132px 20px 62px}.enquiry-hero h1{font-size:42px!important}.enquiry-hero p{font-size:16px}.enquiry-section{padding:40px 0 45px}.enquiry-heading{margin-bottom:24px}.enquiry-heading h2{font-size:29px}.enquiry-heading p{font-size:15px}.enquiry-section .embedded-form{width:100%;margin:0;padding:28px 20px;border-radius:17px}.enquiry-section .embedded-form .form-control{font-size:16px}.enquiry-info{padding:30px 24px;border-radius:17px}.enquiry-info h2{font-size:26px}.enquiry-info-list{margin:24px 0}}
</style>

<!-- Section: inner-header -->
<section class="enquiry-hero" aria-labelledby="enquiry-page-title">
  <div class="container">
    <h1 id="enquiry-page-title">Enquire Now</h1>
    <p>Discover private home yoga classes and personal guidance tailored to you.</p>
  </div>
</section>

<!-- Section: Contact Form -->
<section class="enquiry-section">
  <div class="container">
    <div class="enquiry-layout">
      <div class="enquiry-form-column">
            <div class="enquiry-heading"><span>WE ARE HERE TO HELP</span><h2>Find the right yoga for you</h2><p>Tell us a little about your needs and our team will help you explore the right classes and services.</p></div>
            @php
                // Ensure source is set properly for embedded form
                $formSource = $source ?? request('source', 'Embedded Form');
            @endphp
            <x-multi-step-form :source="$formSource" />
      </div>
      <aside class="enquiry-info" aria-labelledby="enquiry-info-title">
        <span class="enquiry-info-kicker">Your practice, your pace</span>
        <h2 id="enquiry-info-title">A little guidance goes a long way</h2>
        <p class="enquiry-info-intro">Whether you are starting fresh or looking to build on your practice, we are here to help you find an option that feels right.</p>
        <ul class="enquiry-info-list">
          <li><span class="enquiry-info-icon" aria-hidden="true"><i class="fa fa-home"></i></span><div><strong>Choose your setting</strong><p>Explore personal sessions at home or live online classes.</p></div></li>
          <li><span class="enquiry-info-icon" aria-hidden="true"><i class="fa fa-heart-o"></i></span><div><strong>Share your goals</strong><p>Tell us about your experience, preferences and what you hope to work on.</p></div></li>
          <li><span class="enquiry-info-icon" aria-hidden="true"><i class="fa fa-comments-o"></i></span><div><strong>Find your next step</strong><p>Our team will help you explore suitable services and answer your questions.</p></div></li>
        </ul>
        <p class="enquiry-info-note">Not sure where to begin? That is perfectly fine. Share what you are looking for and we will help you take it from there.</p>
      </aside>
    </div>
  </div>
</section>

<script>
    $(document).ready(function() {
        // Initialize form validation flags
        let stepValidation = {
            1: false,
            2: false,
            3: false
        };

        // Handle live validation on input
        $('.form-control').on('input blur', function() {
            const $field = $(this);
            const step = $field.closest('.form-step').data('step');
            validateField($field);
            updateStepValidation(step);
        });

        // Field validation function
        function validateField($field) {
            const fieldId = $field.attr('id');
            const value = $field.val();
            let isValid = true;
            let errorMessage = '';

            const $formGroup = $field.closest('.form-group');
            $formGroup.removeClass('has-error');
            $formGroup.find('.error-message').remove();

            switch(fieldId) {
                case 'name':
                    if (!value.trim()) {
                        isValid = false;
                        errorMessage = 'Please enter your name';
                    }
                    break;
                case 'phone':
                    if (!value || !/^\d{8,15}$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Enter a valid phone number (8-15 digits)';
                    }
                    break;
                case 'email':
                    if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Enter a valid email address';
                    }
                    break;
                case 'country':
                case 'state':
                case 'city':
                    if (!value.trim()) {
                        isValid = false;
                        errorMessage = 'This field is required';
                    }
                    break;
                case 'message':
                    if (!value.trim()) {
                        isValid = false;
                        errorMessage = 'Please enter your message';
                    }
                    break;
            }

            if (!isValid) {
                $formGroup.addClass('has-error')
                    .append(`<span class="error-message">${errorMessage}</span>`);
            }

            return isValid;
        }

        // Update step validation status
        function updateStepValidation(step) {
            const $step = $(`.form-step[data-step="${step}"]`);
            const $fields = $step.find('.form-control');
            stepValidation[step] = Array.from($fields).every(field => validateField($(field)));
        }

        // Handle step navigation
        function goToStep(step) {
            // Debug log
            console.log('Going to step:', step);
            
            // Hide all steps and show the current one
            $('.form-step').removeClass('active').hide();
            $(`.form-step[data-step="${step}"]`).addClass('active').fadeIn(300);
            
            // Update step indicators if they exist
            $('.step').each(function(index) {
                const stepNum = index + 1;
                $(this).removeClass('active completed');
                if (stepNum < step) {
                    $(this).addClass('completed');
                } else if (stepNum === step) {
                    $(this).addClass('active');
                }
            });

            // Update progress bar if it exists
            const progress = ((step - 1) / 2) * 100;
            $('.progress-bar').css('width', `${progress}%`);

            // Scroll to top of form
            $('.embedded-form').animate({
                scrollTop: 0
            }, 300);
        }

        // Next button click handler
        $(document).on('click', '.next-step', function() {
            const currentStep = $(this).closest('.form-step').data('step');
            console.log('Current step:', currentStep); // Debug log
            
            if (validateCurrentStep(currentStep)) {
                goToStep(currentStep + 1);
            }
        });

        // Previous button click handler
        $(document).on('click', '.prev-step', function() {
            const currentStep = $(this).closest('.form-step').data('step');
            console.log('Going back from step:', currentStep); // Debug log
            
            goToStep(currentStep - 1);
        });

        // Validate current step
        function validateCurrentStep(step) {
            const $step = $(`.form-step[data-step="${step}"]`);
            const $fields = $step.find('.form-control');
            let isValid = true;

            $fields.each(function() {
                if (!validateField($(this))) {
                    isValid = false;
                }
            });

            return isValid;
        }

        // Form submission handler
        $('#multi-step-form').on('submit', function(e) {
            e.preventDefault();
            
            if (!validateCurrentStep(3)) {
                return false;
            }

            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...');

            // Get form data and ensure form_type is set to 'embed'
            const formData = new FormData($form[0]);
            formData.set('form_type', 'embed'); // Force form_type to be 'embed'
            
            const formDataObj = {};
            formData.forEach((value, key) => {
                formDataObj[key] = value;
            });
            
            // Log the data for debugging
            console.log('Form Data:', formDataObj);
            
            $.ajax({
                url: "{{ route('form.submit') }}",
                method: 'POST',
                data: $form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Hide form and show success message
                    const $form = $('.embedded-form');
                    $form.fadeOut(300, function() {
                        // Reset form
                        $('#multi-step-form')[0].reset();
                        goToStep(1);
                        // Show success message with animation
                        $('.success-message-container').fadeIn(300).css('display', 'flex');
                        // After 3 seconds, hide success message and show form
                        setTimeout(function() {
                            $('.success-message-container').fadeOut(300, function() {
                                $form.fadeIn(300);
                                $submitBtn.prop('disabled', false).text('Submit Enquiry');
                            });
                        }, 3000);
                    });
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('An error occurred. Please try again.');
                    $submitBtn.prop('disabled', false).text('Submit Enquiry');
                }
            });
        });

        // Only allow numbers in phone field
        $('#phone').on('keypress', function(e) {
            return e.charCode >= 48 && e.charCode <= 57;
        });

        // Auto-uppercase for inputs except email
        $('input:not(#email)').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>
@endsection
