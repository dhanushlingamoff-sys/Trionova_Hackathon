@extends('layouts.app')


@section('meta')
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Hackathon 2026 | Team Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter&family=Space+Grotesk:wght@600;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('Assets/css/form.css') }}?v=1.4.0" />
@endsection


@section('content')
    <main class="container" style="max-width: 1000px; padding: 150px 20px;">
        <section class="title">
            <h1>Hackathon Team <span class="gradient-text">Registration</span></h1>
            <p>Register your team for HackFest 2026</p>
        </section>

        <form id="registerForm">
            <div class="card">
                <h3>Team Details</h3>

                <div class="grid">
                    <div class="field">
                        <input id="teamName" name="teamName" placeholder="Team Name" />
                    </div>

                    <div class="field">
                        <input id="collegeName" name="collegeName" placeholder="College Name" />
                    </div>
                </div>


                <select id="teamSize" class="mt-3" name="teamSize">
                    <option value="">Select Team Size</option>
                    <option value="1">1 Members</option>
                    <option value="4">4 Members</option>
                    <option value="5">5 Members</option>
                    <option value="6">6 Members</option>
                </select>
            </div>

            <div id="membersContainer"></div>

            <button type="submit" id="submitBtn" class="btn btn-primary btn-lg glow-box">
                Register Team
            </button>
        </form>

    </main>

    <!-- Upcoming Hackathons Popup -->
    <div class="hackathon-popup" id="hackathonPopup">

        <div class="popup-overlay"></div>

        <div class="popup-box">

            <button class="popup-close" id="popupClose">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="popup-content">

                <span class="popup-tag">
                    Upcoming Events
                </span>

                <h2>
                    Upcoming Hackathons
                </h2>

                <p>
                    Join the next generation of innovators, developers & creators.
                </p>

                <div class="hackathon-list">

                    <div class="hackathon-item">
                        <div>
                            <h4>AI Innovation Sprint</h4>
                            <span>June 12, 2026</span>
                        </div>

                        <div class="coming-soon-btn">
                            Coming Soon
                        </div>
                    </div>

                    <div class="hackathon-item">
                        <div>
                            <h4>Cyber Security Challenge</h4>
                            <span>July 03, 2026</span>
                        </div>

                        <div class="coming-soon-btn">
                            Coming Soon
                        </div>
                    </div>

                    <div class="hackathon-item">
                        <div>
                            <h4>FutureTech Buildathon</h4>
                            <span>August 18, 2026</span>
                        </div>

                        <div class="coming-soon-btn">
                            Coming Soon
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


@section('scripts')
    <!-- Cashfree SDK -->
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>

    <script>
        window.addEventListener('DOMContentLoaded', () => {

            const popup = document.getElementById('hackathonPopup');
            const closeBtn = document.getElementById('popupClose');

            // Open popup after 6 seconds
            setTimeout(() => {
                popup.style.display = 'flex';
            }, 6000);

            // Close popup
            closeBtn.addEventListener('click', () => {
                popup.style.display = 'none';
            });

        });
    </script>

@endsection
