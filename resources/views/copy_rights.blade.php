@extends('layouts.app')


@section('meta')
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Copy Rights • Trinova</title>
    <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/terms.css') }}?v=1.4.0">
@endsection



@section('content')
    <!-- HERO -->
    <section class="banner"
        style="background: url('{{ url('Assets/Images/copy.png') }}'); background-size: contain;
    background-position: center; background-repeat: no-repeat;">
        <div class="hackathon-overlay"></div>
        <div class="hackathon-content">
            <h1>Copyright <span>Policy</span></h1>
            <p>At Trionova Tech School, we are committed to safeguarding the privacy and intellectual property of all
                participants. This policy outlines how we protect and manage the information and creations shared during our
                programs, events, and hackathons.
                Intellectual Property & Copyright Policy</p>
        </div>
    </section>

    <!-- PRIVACY CONTENT -->
    <main class="container">

        <div class="card">
            <h1>Intellectual Property & Copyright Policy</h1>

            <h2>Trionova Tech School</h2>

            <p>
                At Trionova Tech School, we value innovation and respect intellectual property (IP) rights across all our
                academic and hackathon initiatives. This policy defines the ownership, usage rights, and responsibilities
                related to the content, projects, and materials created or shared within our ecosystem.
            </p>


            <h2>1. Ownership of Participant Work </h2>

            <ul>
                <li>All code, designs, prototypes, documents, and solutions developed by participants during programs or
                    hackathons remain the exclusive intellectual property of the respective individuals or teams.</li>
                <li>Trionova Tech School does not claim ownership of any participant-created work.
                    However, participants grant Trionova Tech School a non-exclusive, royalty-free license to feature
                    project titles, summaries, screenshots, demo videos, and team details for educational, promotional, or
                    reporting purposes.</li>
            </ul>


            <h2>2. Use of Participant-Owned Materials</h2>

            <ul>
                <li>Any assets such as logos, datasets, images, or written content brought by participants remain their sole
                    property.</li>
                <li>Participants are responsible for ensuring they have proper authorization to use any third-party
                    materials included in their submissions.</li>
            </ul>


            <h2>3. Open-Source & Third-Party Tools Usage</h2>

            <ul>
                <li>Participants are allowed to use open-source libraries, APIs, and third-party tools, provided they adhere
                    to the respective licensing terms.</li>
                <li>Compliance with all licensing conditions and usage restrictions is entirely the responsibility of the
                    participants.</li>
            </ul>


            <h2>4. Protection of Trionova Tech School Content</h2>

            <ul>
                <li>All materials provided by Trionova Tech School—including branding, course content, training resources,
                    event materials, and documentation—are protected under applicable copyright laws.</li>
                <li>Any unauthorized reproduction, modification, or distribution of these materials is strictly prohibited
                    without prior written consent.</li>
            </ul>


            <h2>5. Respect for Third-Party Intellectual Property</h2>

            <ul>
                <li>Participants must ensure that their submissions do not violate any copyrights, trademarks, patents, or
                    other intellectual property rights.</li>
                <li>Trionova Tech School reserves the right to disqualify or remove any submissions found to be in violation
                    of applicable IP laws or ethical standards.</li>
            </ul>


            <h2>6. Reporting Copyright Concerns</h2>

            <p>If you believe that any content associated with Trionova Tech School infringes your intellectual property
                rights, please contact us at info@trionova.in with the following details:</p>

            <ul>
                <li>Description of the original copyrighted work
                    Proof of ownership</li>
                <li>Specific information regarding the suspected infringement</li>
                <li>We will review all concerns promptly and take appropriate action where necessary.</li>
            </ul>


            <h2>7. Policy Updates </h2>

            <p>This policy may be revised periodically to reflect changes in legal requirements, technology, or
                institutional practices. Any updates will be communicated through official Trionova Tech School channels.
            </p>
        </div>


    </main>
@endsection
