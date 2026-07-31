    {{-- Popup --}}

    <div class="custom-modal" id="registerModal">
        <div class="modal-box">

            <!-- CLOSE BUTTON -->
            <div class="close-btn-main" onclick="closeModal()">
                <i class="bi bi-x close-btn"></i>
            </div>

            <!-- LEFT SIDE -->
            {{-- <div class="modal-left">

                <h2>Build the Future 🚀</h2>

                <p class="main-text">
                    Join 500+ developers and innovators. Turn your ideas into reality.
                </p>

                <!-- FEATURES -->
                <div class="features">

                    <div class="feature-item">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>24 Hour Hackathon</span>
                    </div>

                    <div class="feature-item">
                        <i class="bi bi-people-fill"></i>
                        <span>Team Collaboration</span>
                    </div>

                    <div class="feature-item">
                        <i class="bi bi-trophy-fill"></i>
                        <span>Exciting Prizes</span>
                    </div>

                    <div class="feature-item">
                        <i class="bi bi-cpu-fill"></i>
                        <span>Latest Tech & AI</span>
                    </div>

                </div>

            </div> --}}

            <div class="modal-left">

                <img src="{{ asset('Assets/Images/popup.png') }}" alt="Hackathon Banner"
                    class="modal-side-image">

            </div>

            <!-- RIGHT SIDE -->
            <div class="modal-right">
                <h3>Register Now</h3>

                <form id="Registration_Form" method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <div class="form-group">
                        <input type="text" name="full_name" placeholder="Full Name">
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address">
                    </div>

                    <div class="form-group">
                        <input type="text" name="phone" placeholder="Phone Number">
                    </div>

                    <div class="form-group">
                        <select name="category" class="register-select">
                            <option value="" disabled selected>Select your option</option>
                            <option value="hackathon">Hackathon</option>
                            <option value="agentic_ai">Agentic AI</option>
                        </select>
                    </div>

                    <button class="btn btn-gradiant" type="submit">Submit</button>
                </form>
            </div>

        </div>
    </div>

    {{-- Popup --}}
