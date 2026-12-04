<script setup>
import { useSeo } from '@/composables/useSeo.js'
import LegalPageLayout from '@/components/LegalPageLayout.vue'

useSeo({
  title:       'Privacy Policy',
  description: 'Read the WHMCSMod privacy policy to understand how we collect, use and protect your personal data.',
  path:        '/privacy',
  noindex:     true
})
</script>

<template>
  <LegalPageLayout
    title="Privacy Policy"
    subtitle="WHMCSMod respects and values your privacy. This policy explains what we collect, how we use it, and your rights."
    last-updated="5 June 2018"
  >

    <div class="lpl-toc">
      <p>Contents</p>
      <ul>
        <li><RouterLink :to="{ hash: '#how' }">How does WHMCSMod collect information from you?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#info' }">What information does WHMCSMod collect?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#under13' }">What information is collected from users under 13?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#store' }">How does WHMCSMod use and store the information it collects?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#where' }">Where is your Personal Information stored?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#disclose' }">How does WHMCSMod disclose the Personal Information it collects?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#cookies' }">Does WHMCSMod use cookies and web beacons?</RouterLink></li>
        <li><RouterLink :to="{ hash: '#access' }">Information and access to your Personal Information</RouterLink></li>
        <li><RouterLink :to="{ hash: '#questions' }">Questions, comments or complaints</RouterLink></li>
      </ul>
    </div>

    <h2>What This Policy Covers</h2>
    <p>WHMCSMod respects and values your privacy. That's why WHMCSMod has established this Privacy Policy — so that WHMCSMod can disclose what information it collects about you and how it is used, stored and disclosed. WHMCSMod wants to help you make an informed decision about whether or not to share your information.</p>
    <p>WHMCSMod reserves the right to revise, modify, add or remove provisions to this Privacy Policy at any time. By continuing to use www.whmcsmod.com after receiving notice of an updated Privacy Policy, you acknowledge that you have read and understood the revised policy.</p>

    <h2 id="how">How Does WHMCSMod Collect Information From You?</h2>
    <p>WHMCSMod collects information from you when you send it directly by filling out forms on our website (including any application for services or software), corresponding with us by e-mail, writing by post, or speaking by telephone. We also collect information when you browse the website and use the software. Some collection methods are automated and take effect automatically as you navigate the website and/or use the software.</p>

    <h2 id="info">What Information Does WHMCSMod Collect?</h2>
    <h3>Personal Information</h3>
    <p>Personal information means any information relating to an identified or identifiable natural person. WHMCSMod may collect: name, address, telephone number, postal address, e-mail address, IP address, browser type, operating system, screen resolution, ISP, pages viewed, time and duration of visits, credit card number (for direct customers) and, if applicable, company name, tax ID number, and similar information concerning technical, marketing, and executive contacts within your company or organisation.</p>
    <h3>User Communications</h3>
    <p>If you communicate with WHMCSMod, we may collect information relating to that communication whether it takes the form of e-mail, letter, forum posting, testimonials or any other form of communication.</p>
    <h3>Server Information</h3>
    <p>If you use one of WHMCSMod's software products, we may collect certain information concerning such software and the server upon which it operates. This includes the licensed or unlicensed status of the software, the source from which the license was obtained, information about the server including public IP address, operating system and virtualisation technologies, and if you request technical support, IP addresses, usernames and passwords necessary to provide that support.</p>
    <h3>Non-Personal Information</h3>
    <p>WHMCSMod also collects data in a form that does not, on its own, permit direct association with any specific individual. This non-personal information may be collected, used, transferred, and disclosed for any purpose.</p>

    <h2 id="under13">What Information Does WHMCSMod Collect if You Are Under 13?</h2>
    <p>WHMCSMod does not knowingly collect Personal Information about children under the age of 13. If we become aware that we have inadvertently collected such information, we will take steps to delete it as soon as possible, except where required by law. Where we know a child is above the age of 13 but considered a minor under applicable law, we will obtain parental or guardian consent prior to using that child's Personal Information.</p>

    <h2 id="store">How Does WHMCSMod Use and Store the Information It Collects?</h2>
    <p>WHMCSMod may use the Personal Information you disclose to improve and provide the website, services and other products. Specifically, WHMCSMod may use your information to:</p>
    <ul>
      <li>Create and authenticate your account and process transactions</li>
      <li>Provide customer and technical support and communicate about your account</li>
      <li>Send newsletters and mailing lists you have opted into (you may opt out at any time via My Details in the client area)</li>
      <li>Offer, market or advertise WHMCSMod products and services (with your consent for third-party offers)</li>
      <li>Send important notices about product updates and changes to terms and policies</li>
    </ul>
    <p>WHMCSMod limits use of Personal Information to the purposes identified in this Privacy Policy and will periodically destroy or erase any Personal Information that is no longer needed.</p>

    <h2 id="where">Where Is Your Personal Information Stored?</h2>
    <p>WHMCSMod is a global company and your Personal Information will not necessarily be held within the European Economic Area (EEA). Your personal data may be transferred to and stored at our US office and associated data centres. By accepting our Terms of Service and/or a Software EULA, you are explicitly consenting to this transfer and storage. We will take all steps reasonably necessary to ensure that your Personal Information is treated securely and in accordance with this Privacy Policy.</p>

    <h2 id="disclose">How Does WHMCSMod Disclose the Personal Information It Collects?</h2>
    <p>Except as disclosed in this Privacy Policy, WHMCSMod does not share your Personal Information with unaffiliated third parties. WHMCSMod will never disclose your Personal Information to an unaffiliated third party for e-mail or other marketing purposes unless we first obtain your consent.</p>
    <p>WHMCSMod cannot be responsible for protecting your Personal Information if you share it in publicly available sections of the website such as user forums or testimonials.</p>
    <p>In the event that WHMCSMod is purchased by or merges with another company, or has a substantial portion of its assets purchased, we may share your Personal Information with that company and will notify you in accordance with the notice provisions of the Terms of Use.</p>
    <p>WHMCSMod may share your Personal Information with affiliated third parties that assist in providing, maintaining, evaluating and improving the website and services, and may disclose it as permitted or required by applicable law, court order or governmental request.</p>

    <h2 id="cookies">Does WHMCSMod Use Cookies and Web Beacons?</h2>
    <h3>Cookies</h3>
    <p>Yes. WHMCSMod uses cookies to distinguish you from other users and to improve your overall experience. WHMCSMod uses the following types of cookies:</p>
    <ul>
      <li><strong>Strictly necessary:</strong> These cookies enable the website to function correctly and deliver the services and products you have requested.</li>
      <li><strong>Performance &amp; Functionality:</strong> These cookies enhance performance and functionality but are non-essential. Without them, certain functionality may become unavailable.</li>
      <li><strong>Analytical:</strong> These cookies collect aggregate information to help understand how the website is used. WHMCSMod uses Google Analytics cookies. You can opt out via <a href="http://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Google's opt-out plug-in</a>.</li>
    </ul>
    <p>By using the Service you accept the use of cookies in accordance with this Privacy Policy.</p>
    <h3>Web Beacons</h3>
    <p>WHMCSMod does not use web beacons.</p>

    <h2>How Does WHMCSMod Protect Personal Information?</h2>
    <p>WHMCSMod takes reasonable steps to protect any Personal Information collected about you. No security measures are foolproof, and WHMCSMod cannot guarantee the security of your information beyond taking reasonable steps to protect it. You are responsible for maintaining your account security as explained in the Terms of Service.</p>

    <h2 id="access">Information and Access to Your Personal Information</h2>
    <p>You have the right to request access to and rectification or erasure of Personal Information, or restriction of processing, or to object to processing, as well as the right to data portability. Access, correction, or deletion requests can be made by emailing <a href="mailto:support@whmcsmod.com">support@whmcsmod.com</a>.</p>
    <h3>Your Rights</h3>
    <p>As a Data Subject you have the following rights in relation to your Personal Information:</p>
    <ul>
      <li>Ask WHMCSMod to confirm what Personal Information it holds relating to you and how that data is processed</li>
      <li>Have WHMCSMod rectify Personal Information that is inaccurate</li>
      <li>Have WHMCSMod erase Personal Information that is no longer necessary to process (subject to certain exceptions)</li>
      <li>Object to WHMCSMod processing your Personal Information</li>
      <li>Be informed about any automated decision making and profiling of your Personal Information</li>
      <li>Have WHMCSMod provide a copy of your Personal Information for transfer to an alternative provider</li>
    </ul>
    <p>To exercise any of these rights contact WHMCSMod at <a href="mailto:support@whmcsmod.com">support@whmcsmod.com</a>.</p>
    <h3>Third-Party Websites</h3>
    <p>The website may contain links to third-party websites. These websites have their own privacy policies and WHMCSMod does not accept any responsibility or liability for them. Please check those policies before submitting any Personal Information to those websites.</p>

    <h2 id="questions">Questions, Comments or Complaints</h2>
    <p>Please direct any questions, comments or complaints regarding this Privacy Policy to <a href="mailto:support@whmcsmod.com">support@whmcsmod.com</a>. It is WHMCSMod's policy to investigate and attempt to resolve all formal written complaints.</p>
    <p>With effect from 25 May 2018, the General Data Protection Regulation (GDPR) entered into force. Your rights under that regulation are explained at <a href="https://ico.org.uk/for-organisations/data-protection-reform/overview-of-the-gdpr/" target="_blank" rel="noopener">ico.org.uk</a>. If you think WHMCSMod has failed to comply with GDPR in any way, please notify us at <a href="mailto:support@whmcsmod.com">support@whmcsmod.com</a>.</p>

  </LegalPageLayout>
</template>
