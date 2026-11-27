<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #16202e; line-height: 1.6;">
  <h2 style="color: #002048;">Your MBBS application at Jilin University</h2>
  <p>Dear {{ $name }},</p>
  @if ($registered)
    <p>You created an account on our applicant portal, but your application has not been submitted yet. Your details are saved, and you can continue from where you stopped.</p>
  @else
    <p>Thank you for your interest in studying at Jilin University. We wanted to check whether you still need help with your application.</p>
  @endif
  <p><strong>To complete your application you need</strong></p>
  <ul>
    <li>your passport copy and a recent photograph</li>
    <li>your high-school certificate and transcripts</li>
    <li>the Foreigner Physical Examination Form</li>
    <li>your English proficiency certificate</li>
    <li>your CSCA transcript</li>
    <li>the university may ask for more</li>
  </ul>
  <p><a href="{{ $portalUrl }}" style="display: inline-block; background: #0830b8; color: #ffffff; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold;">{{ $registered ? 'Continue my application' : 'Start my application' }}</a></p>
  <p>If you have a question about fees, intakes or documents, write to admissions@jlu.cas.moe or reply to this email and our admissions team will help you.</p>
  <p>If you are no longer interested, reply and tell us, and we will not write again.</p>
  <p>Kind regards,<br>International Students Admissions<br>Jilin University admissions guidance<br>info@jlu.cas.moe</p>
</div>
