
@extends('layouts.master')

@section('title', $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)
@section('meta_author', $page->meta_author)

@section('og_title', $page->title)
@section('og_description', $page->meta_description)

@section('styles')
    <!-- Custom CSS for this view -->
     <link href="{{ asset('css/contact-us.css') }}?v={{ filemtime(public_path('css/contact-us.css')) }}" rel="stylesheet">
     <style>
        body.modal-open,
        html.modal-open {
            overflow: hidden !important;
            height: 100%;
        }

        #contactStatusModal {
            overflow: hidden !important;
        }

        #contactStatusModal .modal-dialog {
            margin: 1rem auto;
            max-width: 500px;
            min-height: calc(100vh - 2rem);
        }

        #contactStatusModal .modal-content {
            max-height: calc(100vh - 2rem);
            overflow: hidden;
        }

        #contactStatusModal .modal-body {
            overflow: hidden;
            word-break: break-word;
        }
     </style>
@endsection

@section('content')
     <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3">Contact Us</h1>
                        <h3>Reach out and we’ll get back to you soon.</h3>

                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->
<!-- Contact Us Section -->
<div class="contact-us">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8">
                <div class="contact-form-box">
                    <!-- Contact Form Start -->
                    <div class="contact-form">
                        <form id="contactForm" action="{{ route('contact-us.store') }}" method="POST" data-toggle="validator">
                            @csrf
                            <div class="row">
                                <!-- Name -->
                                <div class="form-group col-md-6 mb-4">
                                    <label for="name">Name</label>
                                    <div class="input-group">
                                        <div class="icon-wrapper">
                                            <img src="{{ asset('images/name.svg') }}" alt="">
                                        </div>
                                        <input type="text" name="name" class="form-control input-with-icon" id="name" data-required-error="Please enter your name." placeholder="Your Name" autocomplete="name" maxlength="255" required>
                                    </div>
                                    <div class="help-block with-errors" aria-live="polite"></div>
                                </div>

                                <!-- Email -->
                                <div class="form-group col-md-6 mb-4">
                                    <label for="email">Email</label>
                                    <div class="input-group">
                                        <div class="icon-wrapper">
                                            <img src="{{ asset('images/email.svg') }}" alt="">
                                        </div>
                                        <input type="email" name="email" class="form-control input-with-icon" id="email" data-required-error="Please enter your email address." data-type-error="Please enter a valid email, like name@example.com." placeholder="email@example.com" autocomplete="email" maxlength="255" required>
                                    </div>
                                    <div class="help-block with-errors" aria-live="polite"></div>
                                </div>

                                <!-- Subject -->
                                <div class="form-group col-md-12 mb-4">
                                    <label for="subject">Subject</label>
                                    <div class="input-group">
                                        <div class="icon-wrapper">
                                            <img src="{{ asset('images/subject.svg') }}" alt="">
                                        </div>
                                        <input type="text" name="subject" class="form-control input-with-icon" id="subject" data-required-error="Please add a subject." placeholder="How can we help?" maxlength="255" required>
                                    </div>
                                    <div class="help-block with-errors" aria-live="polite"></div>
                                </div>

                                <!-- Message -->
                                <div class="form-group col-md-12 mb-4">
                                    <label for="message">Message</label>
                                    <div class="input-group">
                                        <div class="icon-wrapper">
                                            <img src="{{ asset('images/message.svg') }}" alt="">
                                        </div>
                                        <textarea name="message" class="form-control input-with-icon" id="message" rows="6" data-required-error="Please write your message." placeholder="Write your message here..." required></textarea>
                                    </div>
                                    <div class="help-block with-errors" aria-live="polite"></div>
                                </div>

                                @include('partials.spam-protection')
                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn-default">Send a Message</button>
                                    <div id="msgSubmit" class="h3 text-left hidden"></div>
                                </div>
                            </div>
                        </form>

                    </div>
                    <!-- Contact Form End -->

                </div>
                 <div class="col-md-12 FAQ mt-4">
    <img src="{{asset('images/questionMark.svg')}}" alt=""> Have a question? Check our <a href="{{ route('faqs') }}">FAQ</a>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-12 mt-4 followUs">
    Follow us on our social media
</div>

<div class="col-md-12 mt-4 socialOne">

    <a href="https://www.instagram.com/dropshipping.scout?igsh=bWQ0cWgwOW4zYzl5"><img src="{{ asset('images/Instagram.svg') }}" class="socialIcon" alt=""></a>
    <a href="https://youtube.com/@dropshipping.scout.?feature=shared"><img src="{{ asset('images/YouTube.svg') }}" class="socialIcon" alt=""></a>
    {{-- <li><a href="#"><img src="{{ asset('images/X.svg') }}" alt=""></a></li> --}}
    <a href="https://www.facebook.com/dropshipping.scout?mibextid=ZbWKwL"><img src="{{ asset('images/facebook.svg') }}" class="socialIcon" alt=""></a>

</div>

<div class="modal fade" id="contactStatusModal" tabindex="-1" aria-labelledby="contactStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactStatusModalLabel">Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="contactStatusModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

    <!-- clients testimonials Section End -->
@endsection

@push('schema')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => url('/') . '#organization',
                'name' => 'TS Scout',
                'url' => url('/'),
                'logo' => url('/images/logo.svg'),
                'sameAs' => [
                    'https://www.facebook.com/tsscout',
                    'https://www.instagram.com/tsscoutofficial/',
                    'https://youtube.com/@tsscout',
                    'https://www.linkedin.com/company/tsscout/',
                    'https://www.tiktok.com/@tsscout',
                ],
            ],
            [
                '@type' => 'ContactPage',
                '@id' => url()->current() . '#contact-page',
                'url' => url()->current(),
                'name' => $page->title,
                'description' => $page->meta_description,
                'mainEntity' => [
                    '@id' => url('/') . '#organization',
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('script')
    <script>
        function bindContactFormHandler() {
            const form = document.getElementById('contactForm');
            if (!form || form.dataset.ajaxBound === '1') {
                return;
            }

            form.dataset.ajaxBound = '1';

            const submitButton = form.querySelector('button[type="submit"]');
            const modalElement = document.getElementById('contactStatusModal');
            const modalBody = document.getElementById('contactStatusModalBody');
            const modalTitle = document.getElementById('contactStatusModalLabel');
            const modalInstance = window.bootstrap && modalElement ? new bootstrap.Modal(modalElement) : null;
            const lockViewport = function () {
                document.documentElement.classList.add('modal-open');
                document.body.classList.add('modal-open');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
            };
            const unlockViewport = function () {
                document.documentElement.classList.remove('modal-open');
                document.body.classList.remove('modal-open');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            };

            if (modalElement) {
                modalElement.addEventListener('shown.bs.modal', lockViewport);
                modalElement.addEventListener('hidden.bs.modal', unlockViewport);
            }

            const notify = function (icon, message) {
                if (modalInstance && modalBody && modalTitle) {
                    modalTitle.textContent = icon === 'success' ? 'Success' : 'Error';
                    modalBody.textContent = message;
                    modalBody.className = icon === 'success'
                        ? 'modal-body text-success'
                        : 'modal-body text-danger';
                    modalInstance.show();
                    return;
                }

                window.alert(message);
            };

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                // Treat whitespace-only values as empty
                form.querySelectorAll('.form-control').forEach(function (field) {
                    field.value = field.value.trim();
                });

                // The validator plugin shows the messages; don't send an incomplete form
                if (!form.checkValidity()) {
                    form.querySelector('.form-control:invalid')?.focus();
                    return;
                }

                const formData = new FormData(form);
                const turnstileWidget = form.querySelector('.cf-turnstile');
                const turnstileToken = formData.get('cf-turnstile-response') || '';
                if (turnstileWidget && !turnstileToken) {
                    notify('error', 'Please wait for the security check to finish, then try again.');
                    return;
                }

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Sending...';
                }

                const payload = {
                    name: (document.getElementById('name')?.value || '').trim(),
                    subject: (document.getElementById('subject')?.value || '').trim(),
                    email: (document.getElementById('email')?.value || '').trim(),
                    message: (document.getElementById('message')?.value || '').trim(),
                    website_url: formData.get('website_url') || '',
                    'cf-turnstile-response': turnstileToken
                };

                try {
                    const response = await fetch('{{ route('api.contact-us.store') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await response.json();
                    if (!response.ok) {
                        if (response.status === 422 && data.errors) {
                            const firstError = Object.values(data.errors)[0];
                            const message = Array.isArray(firstError) ? firstError[0] : 'Validation failed.';
                            notify('error', message);
                        } else {
                            notify('error', data.message || 'Unable to submit the form right now.');
                        }

                        return;
                    }

                    notify('success', data.message || 'Contact form submitted successfully.');
                    form.reset();
                } catch (error) {
                    notify('error', 'Network error. Please try again.');
                } finally {
                    // Each token works once, so get a new one for the next message
                    if (turnstileWidget) {
                        window.turnstile?.reset(turnstileWidget);
                    }
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = 'Send a Message';
                    }
                }
            });
        }

        bindContactFormHandler();
        window.addEventListener('pageshow', bindContactFormHandler);
    </script>
@endsection
