@extends('layouts.app')

  @section('meta')
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Policy • Trinova</title>
  <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">

  <!-- Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{asset('Assets/css/terms.css')}}?v=1.4.0">
  @endsection


  @section('content')

  <!-- HERO -->
  <section class="banner" style="background: url('{{url('Assets/Images/terms.png')}}'); background-size: contain;
    background-position: center; background-repeat: no-repeat;">
    <div class="hackathon-overlay"></div>
    <div class="hackathon-content">
      <h1>Terms and <span>Conditions</span></h1>
      <p>We value your privacy and are committed to protecting the personal information you share with Trinova
        Hackathon.</p>
    </div>
  </section>

  <!-- PRIVACY CONTENT -->
  <main class="container">

    <div class="card">
      <p>Last Updated: 30-01-2026 | 15:25:30</p>
      <p>
        These Terms and Conditions, along with our Privacy Policy and any other applicable policies, constitute a legally binding agreement between Trionova Technologies Private Limited (“Trionova”, “we”, “our”, or “us”) and the learner (“you” or “learner”). These Terms govern your enrollment, access, and participation in any course offered by Trionova Technologies. By enrolling in or accessing a course, you confirm that you have read, understood, and agreed to comply with these Terms. If you do not agree, you should not enroll or access the course. Trionova reserves the right to update or modify these Terms at any time without prior notice. Learners are responsible for reviewing the Terms periodically. 
      </p>

      <h2>1. Eligibility and Learner Responsibilities  </h2>
      
      <ul>
        <li>Learners must provide accurate, complete, and current information at the time of enrollment.</li>
        <li>Learners are responsible for all activities conducted under their enrolled account or learner profile.</li>
        <li>You agree to follow all course guidelines, schedules, and instructions communicated by Trionova.</li>
        <li>Any unlawful, unethical, disruptive, or fraudulent behavior may result in immediate termination of access without a refund. </li>
      </ul>

      <h2>2. Course Access and Conduct</h2>

      <ul>
        <li>Courses are intended for individual learning and skill development. Learners must maintain respectful and professional conduct throughout the duration of the course.</li>
        <li>Trionova reserves the right to modify the course format, schedule, curriculum, instructors, or delivery method at any time without prior notice.</li>
        <li>Course access credentials are strictly personal and must not be shared with or transferred to any other individual.</li>
        <li>Failure to comply with course instructions or submission deadlines may result in loss of access or certification eligibility at Trionova’s discretion.</li>
      </ul>

      <h2>3.  Intellectual Property</h2>

      <ul>
        <li>All course materials, content, videos, assessments, and resources provided by Trionova are the exclusive intellectual property of Trionova Technologies Pvt Ltd.</li>
        <li>Learners are strictly prohibited from copying, reproducing, distributing, or reselling any course material in any form without prior written consent from Trionova. </li>
        <li>By enrolling, you agree that any feedback, reviews, or submissions provided during the course may be used by Trionova for internal improvement or promotional purposes.</li>
      </ul>

      <h2>4. Use of Third-Party Tools and Platforms </h2>

      <p>
        Certain courses may recommend or require the use of third-party tools, platforms, or software. Learners must comply with the respective providers’ terms and conditions. Trionova is not responsible for any restrictions, failures, charges, or issues arising from the use of such third-party services. 
      </p>

      <h2>5. Fees, Payments, and Refunds </h2>

      <ul>
        <li>Learners agree to pay all applicable course fees at the time of enrollment. Fees are non-transferable and non-adjustable toward other courses unless explicitly communicated by Trionova.</li>
        <li>Refunds, if applicable, will be handled strictly in accordance with the Course Cancellation & Refund Policy published by Trionova Technologies. </li>
        <li>Failure to submit refund requests within the stated timelines will result in automatic forfeiture of the claim. </li>
        <li>Trionova reserves the right to revise course pricing at any time. Price changes will not affect already confirmed enrollments. </li>
      </ul>

      <h2>6.  Termination of Course Access </h2>

      <p>Trionova reserves the right to suspend or permanently revoke a learner’s course access for any of the following: </p>
        <ul>
          <li>Violation of these Terms or Trionova’s course guidelines</li>
          <li>Sharing of course credentials or content with unauthorized individuals </li>
          <li>Misconduct, harassment, or disruptive behavior toward instructors or fellow learners</li>
          <li> Providing false enrollment information</li>
          <li>Non-payment or payment disputes raised in bad faith </li>
        </ul>
        <p>No refund will be issued in the event of access termination due to any of the above reasons. </p>

      <h2>7. Disclaimer and Limitation of Liability  </h2>

      <ul>
        <li>Courses and related materials are provided on an “as-is” basis. Trionova does not guarantee specific outcomes, job placements, or results from course completion. </li>
        <li>Trionova is not liable for technical issues, internet failures, device incompatibility, or any learner-side problems that affect course access or progress. </li>
        <li>In no event shall Trionova be liable for any indirect, incidental, or consequential damages arising from enrollment or participation in any course.</li>
        <li>Trionova is not responsible for delays, interruptions, or cancellations due to circumstances beyond its reasonable control, including force majeure events. </li>
      </ul>

      <h2>8. Certification and Completion </h2>

      <ul>
        <li>Certificates of completion will be issued solely at Trionova’s discretion, subject to the learner fulfilling all course requirements including attendance, assessments, and any other criteria specified by Trionova.</li>
        <li>Trionova reserves the right to withhold, revoke, or invalidate any certificate in cases of policy violation, misconduct, or fraudulent activity.</li>
        <li>Certificates issued by Trionova are for educational recognition purposes and do not constitute a guarantee of employment or professional certification.</li>
      </ul>

      <h2>9. Governing Law and Jurisdiction  </h2>

      <p>
        These Terms shall be governed by and construed in accordance with the laws of India. Any disputes or claims arising from or in connection with these Terms or a learner’s enrollment shall fall under the exclusive jurisdiction of the courts in Chennai, Tamil Nadu. 
      </p>

      <h2>10.  Contact Information </h2>

      <p>
        For any questions, clarifications, or concerns regarding your course enrollment or these Terms, please contact us using the contact details provided on our official website or write to us at info@trionova.co.  
      </p>
    </div>


  </main>
@endsection
